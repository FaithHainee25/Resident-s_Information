<?php

namespace Database\Factories;

use App\Models\Resident;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Resident>
 */
class ResidentFactory extends Factory
{
    public function definition(): array
    {
        $sex = fake()->randomElement(Resident::SEXES);
        $birthdate = fake()->dateTimeBetween('-85 years', '-1 year');
        $adult = $birthdate <= now()->subYears(18);

        return [
            'first_name' => fake()->firstName(strtolower($sex)),
            'middle_name' => fake()->optional(0.8)->lastName(),
            'last_name' => fake()->lastName(),
            'sex' => $sex,
            'birthdate' => $birthdate,
            'civil_status' => $adult ? fake()->randomElement(Resident::CIVIL_STATUSES) : 'Single',
            'phone' => fake()->optional()->numerify('09#########'),
            'house_no' => fake()->buildingNumber(),
            'street' => fake()->streetName(),
            'purok' => 'Purok '.fake()->numberBetween(1, 7),
            'occupation' => $adult ? fake()->optional()->jobTitle() : null,
            'is_voter' => $adult && fake()->boolean(70),
            'is_pwd' => fake()->boolean(5),
            'is_4ps' => fake()->boolean(15),
            'is_indigent' => fake()->boolean(10),
        ];
    }
}
