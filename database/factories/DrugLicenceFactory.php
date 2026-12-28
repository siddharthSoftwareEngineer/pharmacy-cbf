<?php

namespace Database\Factories;

use App\Models\DrugLicence;
use App\Models\PharmacyProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DrugLicence>
 */
class DrugLicenceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'pharmacy_profile_id' => PharmacyProfile::factory(),
            'licence_type' => fake()->randomElement(['Retail Drug Licence (Form 20)', 'Restricted / Schedule Drug Licence (Form 21)']),
            'form_code' => fake()->randomElement(['Form 20', 'Form 21']),
            'licence_number' => 'UP-LKO-20-'.fake()->unique()->numerify('######'),
            'licence_holder_name' => fake()->name(),
            'issuing_authority' => 'Assistant Commissioner (Drugs), Food Safety & Drug Administration, UP',
            'licensed_premises_address' => fake()->address().', Lucknow, Uttar Pradesh',
            'issue_date' => now()->subYears(2),
            'valid_from' => now()->subYears(2),
            'valid_until' => now()->addYears(3),
            'is_redacted_approved' => true,
            'is_mandatory_disclosure' => true,
            'is_publicly_visible' => true,
            'renewal_reminder_days' => 30,
            'status' => 'active',
        ];
    }
}
