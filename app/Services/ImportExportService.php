<?php

namespace App\Services;

use App\Models\Brand;
use App\Models\InventoryTransaction;
use App\Models\Manufacturer;
use App\Models\Medicine;
use App\Models\MedicineCategory;
use App\Models\MedicineImport;
use App\Models\MedicineImportError;
use App\Models\MedicineSubcategory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Reader\IReadFilter;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Csv;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ImportExportService
{
    public function __construct(
        protected InventoryService $inventoryService,
        protected PricingService $pricingService,
        protected ActivityLogger $activityLogger,
    ) {}

    /**
     * @return array{headers: array<int, string>, preview_rows: array<int, array<int, mixed>>, total_estimated_rows: int}
     */
    public function inspectSpreadsheet(string $privatePath): array
    {
        $fullPath = Storage::disk('local')->path($privatePath);
        $reader = IOFactory::createReaderForFile($fullPath);
        $reader->setReadDataOnly(true);

        $info = $reader->listWorksheetInfo($fullPath);
        $totalRows = (int) ($info[0]['totalRows'] ?? 0);

        $filter = new class(1, 16) implements IReadFilter
        {
            public function __construct(private int $startRow, private int $endRow) {}

            public function readCell(string $columnAddress, int $row, string $worksheetName = ''): bool
            {
                return $row >= $this->startRow && $row <= $this->endRow;
            }
        };

        $reader->setReadFilter($filter);
        $spreadsheet = $reader->load($fullPath);
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray(null, true, true, false);

        $headers = array_map(fn ($v): string => trim((string) $v), $rows[0] ?? []);
        $previewRows = array_slice($rows, 1, 15);

        return [
            'headers' => $headers,
            'preview_rows' => $previewRows,
            'total_estimated_rows' => max(0, $totalRows - 1),
        ];
    }

    /**
     * @param  array<string, string|null>  $columnMapping
     */
    public function processImport(MedicineImport $import, array $columnMapping): MedicineImport
    {
        $fullPath = Storage::disk('local')->path($import->file_path);

        $import->update([
            'status' => 'processing',
            'column_mapping' => $columnMapping,
            'started_at' => now(),
        ]);

        try {
            $reader = IOFactory::createReaderForFile($fullPath);
            $reader->setReadDataOnly(true);
            $info = $reader->listWorksheetInfo($fullPath);
            $totalRows = (int) ($info[0]['totalRows'] ?? 0);

            if ($totalRows <= 1) {
                $import->update([
                    'status' => 'failed',
                    'summary' => 'The uploaded file contains no data rows.',
                    'completed_at' => now(),
                ]);

                return $import;
            }

            $headerReader = IOFactory::createReaderForFile($fullPath);
            $headerReader->setReadDataOnly(true);
            $headerReader->setReadFilter(new class implements IReadFilter
            {
                public function readCell(string $columnAddress, int $row, string $worksheetName = ''): bool
                {
                    return $row === 1;
                }
            });
            $headerSheet = $headerReader->load($fullPath)->getActiveSheet();
            $headerRow = $headerSheet->toArray(null, true, true, false)[0] ?? [];
            $headers = array_map(fn ($v): string => trim((string) $v), $headerRow);
            $headerIndexMap = array_flip($headers);

            $chunkSize = 200;
            $processed = 0;
            $inserted = 0;
            $updated = 0;
            $failed = 0;

            for ($startRow = 2; $startRow <= $totalRows; $startRow += $chunkSize) {
                $endRow = min($totalRows, $startRow + $chunkSize - 1);

                $chunkReader = IOFactory::createReaderForFile($fullPath);
                $chunkReader->setReadDataOnly(true);
                $chunkReader->setReadFilter(new class($startRow, $endRow) implements IReadFilter
                {
                    public function __construct(private int $start, private int $end) {}

                    public function readCell(string $columnAddress, int $row, string $worksheetName = ''): bool
                    {
                        return $row >= $this->start && $row <= $this->end;
                    }
                });

                $sheet = $chunkReader->load($fullPath)->getActiveSheet();

                for ($rowNum = $startRow; $rowNum <= $endRow; $rowNum++) {
                    $rawRow = $sheet->rangeToArray("A{$rowNum}:".$sheet->getHighestColumn().$rowNum, null, true, true, false)[0] ?? [];
                    $nonEmpty = array_filter($rawRow, fn ($v): bool => trim((string) $v) !== '');
                    if ($nonEmpty === []) {
                        continue;
                    }

                    $processed++;
                    $mapped = $this->extractMappedRow($rawRow, $headerIndexMap, $columnMapping);

                    try {
                        $result = $this->importSingleRow($import->import_type, $mapped);
                        if ($result === 'inserted') {
                            $inserted++;
                        } else {
                            $updated++;
                        }
                    } catch (\Throwable $e) {
                        $failed++;
                        MedicineImportError::create([
                            'medicine_import_id' => $import->id,
                            'row_number' => $rowNum,
                            'product_code' => $mapped['product_code'] ?? null,
                            'raw_data' => $mapped,
                            'error_message' => $e->getMessage(),
                        ]);
                    }
                }
            }

            $import->update([
                'total_rows' => $processed,
                'processed_rows' => $processed,
                'inserted_rows' => $inserted,
                'updated_rows' => $updated,
                'failed_rows' => $failed,
                'status' => 'completed',
                'summary' => "Processed {$processed} rows: {$inserted} inserted, {$updated} updated, {$failed} failed.",
                'completed_at' => now(),
            ]);

            $this->activityLogger->log(
                action: 'bulk_import_completed',
                module: 'imports',
                subject: $import,
                subjectLabel: $import->file_name.' ('.$import->import_type.')',
                updatedValues: [
                    'processed' => $processed,
                    'inserted' => $inserted,
                    'updated' => $updated,
                    'failed' => $failed,
                ],
            );
        } catch (\Throwable $e) {
            $import->update([
                'status' => 'failed',
                'summary' => 'Import failed: '.$e->getMessage(),
                'completed_at' => now(),
            ]);
        }

        return $import->fresh();
    }

    /**
     * @param  array<int, mixed>  $rawRow
     * @param  array<string, int>  $headerIndexMap
     * @param  array<string, string|null>  $columnMapping
     * @return array<string, mixed>
     */
    protected function extractMappedRow(array $rawRow, array $headerIndexMap, array $columnMapping): array
    {
        $data = [];
        foreach ($columnMapping as $field => $headerName) {
            if (blank($headerName) || ! array_key_exists($headerName, $headerIndexMap)) {
                $data[$field] = null;

                continue;
            }
            $idx = $headerIndexMap[$headerName];
            $val = $rawRow[$idx] ?? null;
            $data[$field] = is_string($val) ? trim($val) : $val;
        }

        return $data;
    }

    /**
     * @param  array<string, mixed>  $row
     */
    protected function importSingleRow(string $importType, array $row): string
    {
        $productCode = trim((string) ($row['product_code'] ?? ''));
        if ($productCode === '') {
            throw new \InvalidArgumentException('Product code is required for matching medicines.');
        }

        $existing = Medicine::withTrashed()->where('product_code', $productCode)->first();

        if ($importType === 'inventory') {
            if (! $existing) {
                throw new \InvalidArgumentException("Medicine with product code [{$productCode}] not found.");
            }
            if ($row['available_quantity'] === null || $row['available_quantity'] === '' || ! is_numeric($row['available_quantity']) || (int) $row['available_quantity'] < 0) {
                throw new \InvalidArgumentException('Available quantity must be a non-negative integer.');
            }
            $threshold = isset($row['low_stock_threshold']) && is_numeric($row['low_stock_threshold'])
                ? (int) $row['low_stock_threshold']
                : null;

            $this->inventoryService->updateStock(
                medicine: $existing,
                newQuantity: (int) $row['available_quantity'],
                reason: 'Bulk inventory spreadsheet import',
                transactionType: 'import',
                lowStockThreshold: $threshold,
                batchNumber: isset($row['batch_number']) ? (string) $row['batch_number'] : null,
            );

            return 'updated';
        }

        if ($importType === 'prices') {
            if (! $existing) {
                throw new \InvalidArgumentException("Medicine with product code [{$productCode}] not found.");
            }
            if (! isset($row['mrp']) || ! is_numeric($row['mrp']) || (float) $row['mrp'] < 0) {
                throw new \InvalidArgumentException('MRP must be a valid non-negative number.');
            }

            $this->pricingService->updatePrice(
                medicine: $existing,
                attributes: [
                    'mrp' => (float) $row['mrp'],
                    'ptr' => isset($row['ptr']) && is_numeric($row['ptr']) ? (float) $row['ptr'] : null,
                    'ptc' => isset($row['ptc']) && is_numeric($row['ptc']) ? (float) $row['ptc'] : null,
                    'selling_price' => isset($row['selling_price']) && is_numeric($row['selling_price']) ? (float) $row['selling_price'] : null,
                ],
                reason: 'Bulk price spreadsheet import',
            );

            return 'updated';
        }

        // Full medicines import (insert or update by product_code)
        $name = trim((string) ($row['name'] ?? ''));
        $genericName = trim((string) ($row['generic_name'] ?? ''));
        $categoryName = trim((string) ($row['category'] ?? ''));
        $manufacturerName = trim((string) ($row['manufacturer'] ?? ''));
        $packagingUnit = trim((string) ($row['packaging_unit'] ?? ''));

        if ($name === '' || $genericName === '' || $categoryName === '' || $manufacturerName === '' || $packagingUnit === '') {
            throw new \InvalidArgumentException('Required fields: product_code, name, generic_name, category, manufacturer, packaging_unit.');
        }

        $mrp = isset($row['mrp']) && is_numeric($row['mrp']) ? (float) $row['mrp'] : 0.0;
        if ($mrp < 0) {
            throw new \InvalidArgumentException('MRP cannot be negative.');
        }

        return DB::transaction(function () use ($row, $existing, $productCode, $name, $genericName, $categoryName, $manufacturerName, $packagingUnit, $mrp): string {
            $category = MedicineCategory::firstOrCreate(
                ['slug' => Str::slug($categoryName)],
                ['name' => $categoryName, 'is_active' => true]
            );

            $subcategory = null;
            if (filled($row['subcategory'] ?? null)) {
                $subName = trim((string) $row['subcategory']);
                $subcategory = MedicineSubcategory::firstOrCreate(
                    ['slug' => Str::slug($category->id.'-'.$subName)],
                    ['category_id' => $category->id, 'name' => $subName, 'is_active' => true]
                );
            }

            $manufacturer = Manufacturer::firstOrCreate(
                ['slug' => Str::slug($manufacturerName)],
                ['name' => $manufacturerName, 'is_active' => true]
            );

            $brand = null;
            if (filled($row['brand'] ?? null)) {
                $brandName = trim((string) $row['brand']);
                $brand = Brand::firstOrCreate(
                    ['slug' => Str::slug($brandName)],
                    ['manufacturer_id' => $manufacturer->id, 'name' => $brandName, 'is_active' => true]
                );
            }

            if ($existing && $existing->trashed()) {
                $existing->restore();
            }

            $payload = [
                'category_id' => $category->id,
                'subcategory_id' => $subcategory?->id,
                'manufacturer_id' => $manufacturer->id,
                'brand_id' => $brand?->id,
                'product_code' => $productCode,
                'barcode' => filled($row['barcode'] ?? null) ? (string) $row['barcode'] : $existing?->barcode,
                'name' => $name,
                'slug' => $existing ? $existing->slug : $this->uniqueMedicineSlug($name, $productCode),
                'generic_name' => $genericName,
                'strength' => filled($row['strength'] ?? null) ? (string) $row['strength'] : null,
                'dosage_form' => filled($row['dosage_form'] ?? null) ? (string) $row['dosage_form'] : null,
                'packaging_unit' => $packagingUnit,
                'prescription_required' => $this->toBoolean($row['prescription_required'] ?? false),
                'is_publicly_visible' => true,
                'is_published' => true,
                'updated_by' => Auth::id(),
            ];

            if ($existing) {
                $existing->update($payload);
                $medicine = $existing;
                $action = 'updated';
            } else {
                $medicine = Medicine::create($payload);
                $action = 'inserted';
            }

            $qty = isset($row['available_quantity']) && is_numeric($row['available_quantity'])
                ? max(0, (int) $row['available_quantity'])
                : ($medicine->stock?->available_quantity ?? 0);
            $threshold = isset($row['low_stock_threshold']) && is_numeric($row['low_stock_threshold'])
                ? max(0, (int) $row['low_stock_threshold'])
                : ($medicine->stock?->low_stock_threshold ?? 10);

            $this->inventoryService->updateStock(
                medicine: $medicine,
                newQuantity: $qty,
                reason: 'Medicine import '.$action,
                transactionType: 'import',
                lowStockThreshold: $threshold,
            );

            $this->pricingService->updatePrice(
                medicine: $medicine,
                attributes: [
                    'mrp' => $mrp,
                    'ptr' => isset($row['ptr']) && is_numeric($row['ptr']) ? (float) $row['ptr'] : null,
                    'ptc' => isset($row['ptc']) && is_numeric($row['ptc']) ? (float) $row['ptc'] : null,
                    'selling_price' => isset($row['selling_price']) && is_numeric($row['selling_price']) ? (float) $row['selling_price'] : $mrp,
                ],
                reason: 'Medicine import '.$action,
            );

            return $action;
        });
    }

    protected function uniqueMedicineSlug(string $name, string $productCode): string
    {
        $base = Str::slug($name.'-'.$productCode);

        return $base !== '' ? $base : Str::slug($productCode);
    }

    protected function toBoolean(mixed $value): bool
    {
        if (is_bool($value)) {
            return $value;
        }

        return in_array(strtolower(trim((string) $value)), ['1', 'true', 'yes', 'y', 'rx'], true);
    }

    /**
     * @param  array<int, string>  $headers
     * @param  array<int, array<int, mixed>>  $rows
     */
    public function buildSpreadsheetFile(array $headers, array $rows, string $format = 'xlsx'): string
    {
        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->fromArray($headers, null, 'A1');

        if ($rows !== []) {
            $sheet->fromArray($rows, null, 'A2');
        }

        $tmpDir = storage_path('app/private/tmp');
        if (! is_dir($tmpDir)) {
            mkdir($tmpDir, 0755, true);
        }

        $ext = $format === 'csv' ? 'csv' : 'xlsx';
        $filePath = $tmpDir.'/'.Str::uuid()->toString().'.'.$ext;

        if ($ext === 'csv') {
            $writer = new Csv($spreadsheet);
        } else {
            $writer = new Xlsx($spreadsheet);
        }

        $writer->save($filePath);

        return $filePath;
    }

    /**
     * @return array{headers: array<int, string>, sample: array<int, array<int, mixed>>}
     */
    public function sampleTemplateData(string $importType): array
    {
        return match ($importType) {
            'inventory' => [
                'headers' => ['product_code', 'available_quantity', 'low_stock_threshold', 'batch_number'],
                'sample' => [
                    ['MED-1001', 120, 15, 'BCH-2026-01'],
                    ['MED-1002', 8, 10, 'BCH-2026-02'],
                ],
            ],
            'prices' => [
                'headers' => ['product_code', 'mrp', 'ptr', 'ptc', 'selling_price'],
                'sample' => [
                    ['MED-1001', 34.50, 26.00, 32.00, 32.00],
                    ['MED-1002', 112.00, 84.00, 105.00, 105.00],
                ],
            ],
            default => [
                'headers' => [
                    'product_code', 'name', 'generic_name', 'brand', 'manufacturer',
                    'category', 'subcategory', 'strength', 'dosage_form', 'packaging_unit',
                    'available_quantity', 'low_stock_threshold', 'mrp', 'ptr', 'ptc',
                    'selling_price', 'prescription_required', 'barcode',
                ],
                'sample' => [
                    [
                        'MED-1001', 'Dolo 650 Tablet', 'Paracetamol', 'Dolo', 'Micro Labs Ltd',
                        'Tablets', 'Analgesics & Antipyretics', '650 mg', 'Tablet', 'Strip of 15 Tablets',
                        120, 20, 34.50, 25.00, 31.00, 31.00, 'No', '8901234567890',
                    ],
                ],
            ],
        };
    }

    /**
     * @return array{headers: array<int, string>, rows: array<int, array<int, mixed>>}
     */
    public function exportDataset(string $dataset): array
    {
        if ($dataset === 'manufacturers') {
            $items = Manufacturer::query()->withCount('medicines')->orderBy('name')->get();

            return [
                'headers' => ['ID', 'Name', 'Short Name', 'Country', 'Contact Email', 'Medicines Count', 'Status'],
                'rows' => $items->map(fn (Manufacturer $m): array => [
                    $m->id, $m->name, $m->short_name, $m->country, $m->contact_email, $m->medicines_count, $m->is_active ? 'Active' : 'Inactive',
                ])->all(),
            ];
        }

        if ($dataset === 'stock_history') {
            $items = InventoryTransaction::query()->with(['medicine', 'updater'])->latest('transacted_at')->limit(5000)->get();

            return [
                'headers' => ['Transaction ID', 'Product Code', 'Medicine Name', 'Previous Qty', 'Updated Qty', 'Difference', 'Type', 'Reason', 'Updated By', 'Date & Time'],
                'rows' => $items->map(fn (InventoryTransaction $t): array => [
                    $t->id,
                    $t->medicine?->product_code,
                    $t->medicine?->name,
                    $t->previous_quantity,
                    $t->updated_quantity,
                    $t->quantity_difference,
                    $t->transaction_type,
                    $t->adjustment_reason,
                    $t->updater?->name ?? 'System',
                    $t->transacted_at?->format('Y-m-d H:i:s'),
                ])->all(),
            ];
        }

        $query = Medicine::query()->with(['category', 'subcategory', 'manufacturer', 'brand', 'stock', 'price'])->orderBy('name');

        if ($dataset === 'available') {
            $query->whereHas('stock', fn ($q) => $q->where('available_quantity', '>', 0));
        } elseif ($dataset === 'out_of_stock') {
            $query->whereHas('stock', fn ($q) => $q->where('available_quantity', '<=', 0));
        }

        $medicines = $query->get();

        if ($dataset === 'prices') {
            return [
                'headers' => ['Product Code', 'Medicine Name', 'Generic Name', 'Manufacturer', 'Packaging Unit', 'MRP', 'PTR', 'PTC', 'Selling Price', 'Last Updated'],
                'rows' => $medicines->map(fn (Medicine $m): array => [
                    $m->product_code,
                    $m->name,
                    $m->generic_name,
                    $m->manufacturer?->name,
                    $m->packaging_unit,
                    $m->price?->mrp,
                    $m->price?->ptr,
                    $m->price?->ptc,
                    $m->price?->selling_price,
                    $m->price?->last_price_updated_at?->format('Y-m-d H:i:s'),
                ])->all(),
            ];
        }

        if ($dataset === 'inventory') {
            return [
                'headers' => ['Product Code', 'Medicine Name', 'Generic Name', 'Category', 'Available Qty', 'Low Stock Threshold', 'Stock Status', 'Batch Number', 'Last Updated'],
                'rows' => $medicines->map(fn (Medicine $m): array => [
                    $m->product_code,
                    $m->name,
                    $m->generic_name,
                    $m->category?->name,
                    $m->stock?->available_quantity ?? 0,
                    $m->stock?->low_stock_threshold ?? 10,
                    $m->stock?->stock_status ?? 'out_of_stock',
                    $m->stock?->batch_number,
                    $m->stock?->last_stock_updated_at?->format('Y-m-d H:i:s'),
                ])->all(),
            ];
        }

        return [
            'headers' => [
                'Product Code', 'Medicine Name', 'Generic Name', 'Brand', 'Manufacturer',
                'Category', 'Subcategory', 'Strength', 'Dosage Form', 'Packaging Unit',
                'Available Qty', 'Stock Status', 'MRP', 'PTR', 'PTC', 'Selling Price',
                'Prescription Required', 'Published', 'Last Updated',
            ],
            'rows' => $medicines->map(fn (Medicine $m): array => [
                $m->product_code,
                $m->name,
                $m->generic_name,
                $m->brand?->name,
                $m->manufacturer?->name,
                $m->category?->name,
                $m->subcategory?->name,
                $m->strength,
                $m->dosage_form,
                $m->packaging_unit,
                $m->stock?->available_quantity ?? 0,
                $m->stock?->stock_status ?? 'out_of_stock',
                $m->price?->mrp,
                $m->price?->ptr,
                $m->price?->ptc,
                $m->price?->selling_price,
                $m->prescription_required ? 'Yes' : 'No',
                $m->is_published ? 'Yes' : 'No',
                $m->updated_at?->format('Y-m-d H:i:s'),
            ])->all(),
        ];
    }
}
