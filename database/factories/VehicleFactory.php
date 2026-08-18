<?php

namespace Database\Factories;

use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vehicle>
 */
class VehicleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => 1,
            'owner_name' => $this->faker->name(),

            'vehicle_type' => $this->faker->randomElement(['Car', 'Bike', 'Truck']),
            'brand' => $this->faker->company(),
            'model' => $this->faker->word(),

            'vehicle_purchase_date' => $this->faker->date(),
            'rc_proof' => null,

            'rc_issue_date' => $this->faker->date(),
            'rc_expiry_date' => $this->faker->date(),

            'registration_number' => strtoupper($this->faker->bothify('??-####')),
            'vehicle_identification_number' => strtoupper($this->faker->bothify('VIN#######')),
            'engine_number' => strtoupper($this->faker->bothify('ENG#######')),
            'chassis_number' => strtoupper($this->faker->bothify('CHS#######')),

            'odometer_reading' => $this->faker->numberBetween(1000, 200000),
            'fuel_type' => $this->faker->randomElement(['Petrol', 'Diesel', 'Electric']),
            'transmission' => $this->faker->randomElement(['Manual', 'Automatic']),

            'engine_capacity' => $this->faker->randomFloat(1, 800, 3000),
            'mileage' => $this->faker->randomFloat(2, 10, 35),

            'notes' => $this->faker->sentence(),

            'is_active' => 1,
        ];
    }
}
