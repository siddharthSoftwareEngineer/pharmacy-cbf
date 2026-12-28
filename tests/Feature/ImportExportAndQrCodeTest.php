<?php

namespace Tests\Feature;

use App\Models\Medicine;
use App\Models\MedicineImport;
use App\Models\QrCode;
use App\Models\User;
use App\Services\ImportExportService;
use Database\Seeders\PharmacyDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImportExportAndQrCodeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PharmacyDemoSeeder::class);
    }

    public function test_csv_import_inserts_and_updates_without_duplicates(): void
    {
        $admin = User::where('email', 'admin@pharmacy.local')->firstOrFail();
        $this->actingAs($admin);

        $csv = implode("\n", [
            'product_code,name,generic_name,brand,manufacturer,category,packaging_unit,available_quantity,mrp',
            'MED-9001,Test Paracetamol 500,Paracetamol,TestBrand,Cipla Ltd,Tablets,Strip of 10,50,25.00',
            'MED-9002,,MissingName,TestBrand,Cipla Ltd,Tablets,Strip of 10,10,15.00',
        ]);

        Storage::disk('local')->put('imports/test-import.csv', $csv);

        $import = MedicineImport::create([
            'import_type' => 'medicines',
            'file_name' => 'test-import.csv',
            'file_path' => 'imports/test-import.csv',
            'status' => 'pending',
            'imported_by' => $admin->id,
        ]);

        $mapping = [
            'product_code' => 'product_code',
            'name' => 'name',
            'generic_name' => 'generic_name',
            'brand' => 'brand',
            'manufacturer' => 'manufacturer',
            'category' => 'category',
            'packaging_unit' => 'packaging_unit',
            'available_quantity' => 'available_quantity',
            'mrp' => 'mrp',
        ];

        $service = app(ImportExportService::class);
        $result = $service->processImport($import, $mapping);

        $this->assertSame('completed', $result->status);
        $this->assertSame(1, $result->inserted_rows);
        $this->assertSame(1, $result->failed_rows);
        $this->assertDatabaseHas('medicines', ['product_code' => 'MED-9001']);
        $this->assertDatabaseHas('medicine_import_errors', ['medicine_import_id' => $import->id, 'row_number' => 3]);

        // Re-import same product_code updates instead of duplicating
        $import2 = MedicineImport::create([
            'import_type' => 'medicines',
            'file_name' => 'test-import.csv',
            'file_path' => 'imports/test-import.csv',
            'status' => 'pending',
            'imported_by' => $admin->id,
        ]);
        $result2 = $service->processImport($import2, $mapping);
        $this->assertSame(1, $result2->updated_rows);
        $this->assertSame(1, Medicine::where('product_code', 'MED-9001')->count());
    }

    public function test_qr_codes_can_be_regenerated_and_downloaded(): void
    {
        $admin = User::where('email', 'admin@pharmacy.local')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.qr-codes.regenerate'), [
            'base_url' => 'https://example-pharmacy.in',
        ])->assertRedirect();

        $qr = QrCode::where('code_key', 'homepage')->firstOrFail();
        $this->assertSame('https://example-pharmacy.in/', $qr->target_url);

        $this->actingAs($admin)->get(route('admin.qr-codes.download', [$qr, 'svg']))->assertOk();
        $this->actingAs($admin)->get(route('admin.qr-codes.poster', $qr))->assertOk();
    }
}
