<?php

namespace Database\Factories;

use App\Models\Manufacturer;
use App\Models\Medicine;
use App\Models\MedicineCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Medicine>
 */
class MedicineFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true).' '.fake()->randomElement(['500mg', '650mg', '100ml', '10mg']);
        $code = 'MED-'.fake()->unique()->numerify('#####');

        return [
            'category_id' => MedicineCategory::query()->first()?->id ?? MedicineCategory::create(['name' => 'Tablets', 'slug' => 'tablets'])->id,
            'manufacturer_id' => Manufacturer::query()->first()?->id ?? Manufacturer::create(['name' => 'Sample Pharma', 'slug' => 'sample-pharma'])->id,
            'product_code' => $code,
            'name' => ucwords($name),
            'slug' => Str::slug($name.'-'.$code),
            'generic_name' => ucfirst(fake()->word()),
            'strength' => fake()->randomElement(['500 mg', '650 mg', '250 mg', '100 ml']),
            'dosage_form' => fake()->randomElement(['Tablet', 'Capsule', 'Syrup', 'Ointment']),
            'packaging_unit' => 'Strip of 10 Tablets',
            'prescription_required' => fake()->boolean(40),
            'is_publicly_visible' => true,
            'is_published' => true,
            'show_quantity_publicly' => true,
            'show_mrp_publicly' => true,
            'show_selling_price_publicly' => true,
            'show_ptc_publicly' => true,
        ];
    }
}
