<?php

namespace App\Console\Commands;

use App\Services\ShopifyImportService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('shopify:import {file : Absolute or project-relative CSV path}')]
#[Description('Import or update products from a Shopify products CSV export')]
class ImportShopifyProducts extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(ShopifyImportService $service): int
    {
        $path = $this->argument('file');
        if (! str_starts_with($path, DIRECTORY_SEPARATOR)) {
            $path = base_path($path);
        }
        $this->info('Importing '.basename($path));
        $import = $service->import($path, fn ($state) => $this->line("Processed {$state->processed_rows}/{$state->total_rows}"));
        $this->newLine();
        $this->table(['Total', 'Processed', 'Successful', 'Failed', 'Skipped'], [[$import->total_rows, $import->processed_rows, $import->successful_rows, $import->failed_rows, $import->skipped_rows]]);

        return $import->failed_rows > 0 ? self::FAILURE : self::SUCCESS;
    }
}
