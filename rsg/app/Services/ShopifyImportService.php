<?php

namespace App\Services;

use App\Models\AttributeValue;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ShopifyImport;
use App\Models\Tag;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

final class ShopifyImportService
{
    public function import(string $path, ?callable $progress = null): ShopifyImport
    {
        if (! is_readable($path)) {
            throw new RuntimeException("CSV is not readable: {$path}");
        }
        $import = ShopifyImport::create(['filename' => basename($path), 'checksum' => hash_file('sha256', $path), 'status' => 'processing', 'total_rows' => $this->countRows($path), 'started_at' => now()]);
        $handle = fopen($path, 'rb');
        $headers = fgetcsv($handle);
        $group = [];
        $current = null;
        $rowNumber = 1;
        try {
            while (($values = fgetcsv($handle)) !== false) {
                $rowNumber++;
                $row = array_combine($headers, array_pad($values, count($headers), null));
                $rowHandle = trim((string) ($row['Handle'] ?? ''));
                if ($rowHandle === '') {
                    $import->increment('skipped_rows');
                    $import->increment('processed_rows');

                    continue;
                }
                if ($current !== null && $rowHandle !== $current) {
                    $this->importGroup($import, $group);
                    if ($progress !== null) {
                        $progress($import->fresh());
                    } $group = [];
                }
                $current = $rowHandle;
                $group[] = ['number' => $rowNumber, 'data' => $row];
            }
            if ($group !== []) {
                $this->importGroup($import, $group);
            }
            $import->update(['status' => 'completed', 'completed_at' => now()]);
        } finally {
            fclose($handle);
        }

        return $import->fresh();
    }

    private function importGroup(ShopifyImport $import, array $rows): void
    {
        try {
            DB::transaction(function () use ($rows) {
                $first = collect($rows)->first(fn ($r) => filled($r['data']['Title'] ?? null)) ?? $rows[0];
                $data = $first['data'];
                if (blank($data['Title'] ?? null)) {
                    throw new RuntimeException('Product title is missing.');
                }
                $category = filled($data['Type'] ?? null) ? Category::firstOrCreate(['slug' => Str::slug($data['Type'])], ['name' => $data['Type']]) : null;
                $brand = filled($data['Vendor'] ?? null) ? Brand::firstOrCreate(['slug' => Str::slug($data['Vendor'])], ['name' => $data['Vendor']]) : null;
                $variantRows = collect($rows)->filter(fn ($r) => filled($r['data']['Variant Price'] ?? null));
                $base = $variantRows->first()['data'] ?? $data;
                $product = Product::updateOrCreate(['shopify_handle' => $data['Handle']], ['category_id' => $category?->id, 'brand_id' => $brand?->id, 'name' => $data['Title'], 'slug' => $data['Handle'], 'description' => $data['Body (HTML)'] ?: null, 'price' => (float) ($base['Variant Price'] ?: 0), 'compare_price' => filled($base['Variant Compare At Price']) ? (float) $base['Variant Compare At Price'] : null, 'sku' => filled($base['Variant SKU']) ? (string) $base['Variant SKU'] : null, 'barcode' => filled($base['Variant Barcode']) ? (string) $base['Variant Barcode'] : null, 'status' => ($data['Status'] ?? 'draft') === 'active' ? 'active' : 'draft', 'inventory_tracking' => ($base['Variant Inventory Tracker'] ?? '') !== '', 'stock_quantity' => max(0, (int) ($base['Variant Inventory Qty'] ?: 0)), 'stock_status' => (int) ($base['Variant Inventory Qty'] ?: 0) > 0 ? 'in_stock' : 'out_of_stock', 'shopify_product_category' => $data['Product Category'] ?: null, 'seo_title' => $data['SEO Title'] ?: null, 'seo_description' => $data['SEO Description'] ?: null, 'canonical_url' => '/products/'.$data['Handle'], 'published_at' => filter_var($data['Published'] ?? false, FILTER_VALIDATE_BOOL) ? now() : null, 'metadata' => ['shopify_tags' => $data['Tags'] ?: null, 'gift_card' => $data['Gift Card'] ?? null]]);
                $tags = collect(explode(',', (string) ($data['Tags'] ?? '')))->map(fn ($v) => trim($v))->filter()->map(fn ($name) => Tag::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name])->id);
                $product->tags()->sync($tags);
                $product->images()->delete();
                collect($rows)->filter(fn ($r) => filled($r['data']['Image Src'] ?? null))->unique(fn ($r) => $r['data']['Image Src'])->values()->each(fn ($r, $i) => $product->images()->create(['path' => $r['data']['Image Src'], 'source_url' => $r['data']['Image Src'], 'alt_text' => $r['data']['Image Alt Text'] ?: $product->name, 'sort_order' => (int) ($r['data']['Image Position'] ?: $i + 1), 'is_primary' => $i === 0]));
                $product->variants()->delete();
                $product->attributeValues()->detach();
                foreach ($variantRows as $record) {
                    $v = $record['data'];
                    $options = [];
                    foreach ([1, 2, 3] as $i) {
                        $name = trim((string) ($v["Option{$i} Name"] ?? ''));
                        $value = trim((string) ($v["Option{$i} Value"] ?? ''));
                        if ($name === '' || $value === '' || strtolower($name) === 'title') {
                            continue;
                        } $attribute = ProductAttribute::firstOrCreate(['slug' => Str::slug($name)], ['name' => Str::title($name), 'display_type' => strtolower($name) === 'color' ? 'color_swatch' : 'button']);
                        $option = AttributeValue::firstOrCreate(['product_attribute_id' => $attribute->id, 'slug' => Str::slug($value)], ['value' => $value]);
                        $product->attributeValues()->syncWithoutDetaching([$option->id]);
                        $options[] = $option;
                    }
                    if ($options === [] && $variantRows->count() === 1) {
                        continue;
                    }
                    $key = collect($options)->sortBy('product_attribute_id')->pluck('id')->implode('-');
                    $variant = $product->variants()->create(['sku' => filled($v['Variant SKU']) ? $v['Variant SKU'] : null, 'combination_key' => $key, 'price' => (float) $v['Variant Price'], 'compare_price' => filled($v['Variant Compare At Price']) ? (float) $v['Variant Compare At Price'] : null, 'cost_price' => filled($v['Cost per item']) ? (float) $v['Cost per item'] : null, 'stock_quantity' => max(0, (int) ($v['Variant Inventory Qty'] ?: 0)), 'stock_status' => (int) ($v['Variant Inventory Qty'] ?: 0) > 0 ? 'in_stock' : 'out_of_stock', 'barcode' => $v['Variant Barcode'] ?: null, 'weight' => filled($v['Variant Grams']) ? (float) $v['Variant Grams'] : null, 'weight_unit' => $v['Variant Weight Unit'] ?: 'g', 'image' => $v['Variant Image'] ?: null]);
                    $variant->attributeValues()->sync(collect($options)->pluck('id'));
                }
            });
            $import->increment('successful_rows', count($rows));
            $import->increment('processed_rows', count($rows));
        } catch (\Throwable $e) {
            $import->increment('failed_rows', count($rows));
            $import->increment('processed_rows', count($rows));
            $import->errors()->create(['row_number' => $rows[0]['number'], 'handle' => $rows[0]['data']['Handle'] ?? null, 'message' => $e->getMessage(), 'row_data' => $rows[0]['data']]);
        }
    }

    private function countRows(string $path): int
    {
        $handle = fopen($path, 'rb');
        fgetcsv($handle);
        $count = 0;
        while (fgetcsv($handle) !== false) {
            $count++;
        }
        fclose($handle);

        return $count;
    }
}
