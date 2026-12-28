<?php

namespace Database\Factories;

use App\Models\PharmacyProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PharmacyProfile>
 */
class PharmacyProfileFactory extends Factory
{
    public function definition(): array
    {
        return [
            'pharmacy_name' => fake()->company().' Pharmacy',
            'registered_business_name' => fake()->company().' Medical Store',
            'pharmacy_type' => 'retail',
            'licence_holder_name' => fake()->name(),
            'establishment_year' => 2018,
            'short_intro' => 'Sample pharmacy profile for demonstration.',
            'address_line_1' => fake()->streetAddress(),
            'city' => 'Lucknow',
            'district' => 'Lucknow',
            'state' => 'Uttar Pradesh',
            'pin_code' => '226010',
            'country' => 'India',
            'contact_number' => '+91 9876543210',
            'email' => fake()->companyEmail(),
            'whatsapp_number' => '+91 9876543210',
            'review_frequency_days' => 7,
        ];
    }
}
