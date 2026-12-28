<?php

namespace Database\Factories;

use App\Models\Enquiry;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Enquiry>
 */
class EnquiryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'reference_number' => 'ENQ-'.fake()->unique()->numerify('######'),
            'full_name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'mobile_number' => '98'.fake()->numerify('########'),
            'subject' => fake()->sentence(4),
            'message' => fake()->paragraph(),
            'status' => 'new',
            'source_page' => 'contact',
        ];
    }
}
