<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $services = [
            'Oil Change',
            'Tyre Rotation',
            'Engine Check',
            'Battery Replacement',
            'General Service',
        ];

        foreach ($services as $service) {
            Category::firstOrCreate([
                'name' => $service,
                'type' => 'service'
            ]);
        }

        // Expense categories
        $expenses = [
            'Fuel',
            'Insurance',
            'Parking Fees',
            'Toll Charges',
            'Repair Cost',
        ];

        foreach ($expenses as $expense) {
            Category::firstOrCreate([
                'name' => $expense,
                'type' => 'expense'
            ]);
        }
    }
}
