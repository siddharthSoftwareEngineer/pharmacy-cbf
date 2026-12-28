<?php

namespace Database\Factories;

use App\Models\Pharmacist;
use App\Models\PharmacyProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pharmacist>
 */
class PharmacistFactory extends Factory
{
    public function definition(): array
    {
        return [
            'pharmacy_profile_id' => PharmacyProfile::factory(),
            'full_name' => fake()->name(),
            'registration_number' => 'UPPC-'.fake()->unique()->numerify('######'),
            'pharmacy_council_name' => 'Uttar Pradesh Pharmacy Council',
            'qualification' => fake()->randomElement(['B.Pharm', 'D.Pharm', 'M.Pharm']),
            'designation' => 'Registered Pharmacist',
            'experience_years' => fake()->numberBetween(2, 18),
            'availability_schedule' => 'Mon - Sat, 9:00 AM - 9:00 PM',
            'registration_valid_until' => now()->addYears(4),
            'is_active' => true,
            'is_publicly_visible' => true,
            'display_order' => 1,
        ];
    }
}
