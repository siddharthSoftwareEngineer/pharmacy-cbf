<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MedicineImport;
use App\Services\ImportExportService;
use App\Services\MediaStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ImportExportController extends Controller
{
    public function uploadForm(string $type = 'medicines'): View
    {
        abort_unless(in_array($type, ['medicines', 'inventory', 'prices'], true), 404);

        return view('admin.imports.upload', [
            'importType' => $type,
            'expectedFields' => $this->expectedFieldsFor($type),
        ]);
    }

    public function uploadAndPreview(
        Request $request,
        MediaStorageService $media,
        ImportExportService $importExport
    ): RedirectResponse|View {
        $data = $request->validate([
            'import_type' => ['required', 'in:medicines,inventory,prices'],
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv,txt', 'max:10240'],
        ]);

        $file = $request->file('file');
        $privatePath = $media->storePrivate($file, 'imports');

        $import = MedicineImport::create([
            'import_type' => $data['import_type'],
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $privatePath,
            'status' => 'pending',
            'imported_by' => Auth::id(),
        ]);

        $inspection = $importExport->inspectSpreadsheet($privatePath);

        return view('admin.imports.preview', [
            'import' => $import,
            'headers' => $inspection['headers'],
            'previewRows' => $inspection['preview_rows'],
            'totalEstimatedRows' => $inspection['total_estimated_rows'],
            'expectedFields' => $this->expectedFieldsFor($data['import_type']),
        ]);
    }

    public function executeImport(
        Request $request,
        MedicineImport $import,
        ImportExportService $importExport
    ): RedirectResponse {
        $mapping = $request->validate([
            'mapping' => ['required', 'array'],
        ])['mapping'];

        $result = $importExport->processImport($import, $mapping);

        return redirect()->route('admin.imports.show', $result)
            ->with($result->status === 'completed' ? 'success' : 'error', $result->summary);
    }

    public function show(MedicineImport $import): View
    {
        $import->load(['importer', 'errors' => fn ($q) => $q->orderBy('row_number')->limit(200)]);

        return view('admin.imports.show', compact('import'));
    }

    public function history(): View
    {
        $imports = MedicineImport::query()->with('importer')->latest()->paginate(20);

        return view('admin.imports.history', compact('imports'));
    }

    public function downloadErrors(MedicineImport $import): StreamedResponse
    {
        $errors = $import->errors()->orderBy('row_number')->get();

        return response()->streamDownload(function () use ($errors): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Row Number', 'Product Code', 'Error Message', 'Raw Data']);
            foreach ($errors as $error) {
                fputcsv($handle, [
                    $error->row_number,
                    $error->product_code,
                    $error->error_message,
                    json_encode($error->raw_data),
                ]);
            }
            fclose($handle);
        }, "import-errors-{$import->id}.csv", ['Content-Type' => 'text/csv']);
    }

    public function downloadTemplate(string $type, string $format, ImportExportService $importExport): BinaryFileResponse
    {
        abort_unless(in_array($type, ['medicines', 'inventory', 'prices'], true), 404);
        abort_unless(in_array($format, ['xlsx', 'csv'], true), 404);

        $template = $importExport->sampleTemplateData($type);
        $path = $importExport->buildSpreadsheetFile($template['headers'], $template['sample'], $format);

        return response()->download($path, "sample-{$type}-template.{$format}")->deleteFileAfterSend(true);
    }

    public function exportPage(): View
    {
        return view('admin.imports.export');
    }

    public function downloadExport(Request $request, ImportExportService $importExport): BinaryFileResponse
    {
        $data = $request->validate([
            'dataset' => ['required', 'in:all_medicines,available,out_of_stock,inventory,prices,manufacturers,stock_history'],
            'format' => ['required', 'in:xlsx,csv'],
        ]);

        $export = $importExport->exportDataset($data['dataset']);
        $path = $importExport->buildSpreadsheetFile($export['headers'], $export['rows'], $data['format']);

        return response()->download($path, "{$data['dataset']}-".now()->format('Ymd_His').".{$data['format']}")->deleteFileAfterSend(true);
    }

    /**
     * @return array<string, array{label: string, required: bool}>
     */
    protected function expectedFieldsFor(string $type): array
    {
        return match ($type) {
            'inventory' => [
                'product_code' => ['label' => 'Product Code (Unique Key)', 'required' => true],
                'available_quantity' => ['label' => 'Available Quantity', 'required' => true],
                'low_stock_threshold' => ['label' => 'Low Stock Threshold', 'required' => false],
                'batch_number' => ['label' => 'Batch Number', 'required' => false],
            ],
            'prices' => [
                'product_code' => ['label' => 'Product Code (Unique Key)', 'required' => true],
                'mrp' => ['label' => 'MRP', 'required' => true],
                'ptr' => ['label' => 'PTR', 'required' => false],
                'ptc' => ['label' => 'PTC', 'required' => false],
                'selling_price' => ['label' => 'Selling Price', 'required' => false],
            ],
            default => [
                'product_code' => ['label' => 'Product Code (Unique Key)', 'required' => true],
                'name' => ['label' => 'Medicine Name', 'required' => true],
                'generic_name' => ['label' => 'Generic Name', 'required' => true],
                'category' => ['label' => 'Category', 'required' => true],
                'manufacturer' => ['label' => 'Manufacturer', 'required' => true],
                'packaging_unit' => ['label' => 'Packaging Unit', 'required' => true],
                'brand' => ['label' => 'Brand', 'required' => false],
                'subcategory' => ['label' => 'Subcategory', 'required' => false],
                'strength' => ['label' => 'Strength', 'required' => false],
                'dosage_form' => ['label' => 'Dosage Form', 'required' => false],
                'available_quantity' => ['label' => 'Available Quantity', 'required' => false],
                'low_stock_threshold' => ['label' => 'Low Stock Threshold', 'required' => false],
                'mrp' => ['label' => 'MRP', 'required' => false],
                'ptr' => ['label' => 'PTR', 'required' => false],
                'ptc' => ['label' => 'PTC', 'required' => false],
                'selling_price' => ['label' => 'Selling Price', 'required' => false],
                'prescription_required' => ['label' => 'Prescription Required', 'required' => false],
                'barcode' => ['label' => 'Barcode', 'required' => false],
            ],
        };
    }
}
