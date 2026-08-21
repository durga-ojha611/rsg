<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShopifyImport;
use App\Services\ShopifyImportService;
use Illuminate\Http\Request;

class ImportController extends Controller
{
    public function index()
    {
        return view('admin.imports.index', ['imports' => ShopifyImport::latest()->paginate(20)]);
    }

    public function store(Request $request, ShopifyImportService $service)
    {
        $request->validate(['csv' => ['required', 'file', 'mimes:csv,txt', 'max:51200']]);
        $import = $service->import($request->file('csv')->getRealPath());

        return back()->with('success', "Import completed: {$import->successful_rows} successful, {$import->failed_rows} failed.");
    }
}
