<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Service;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceCategoryMigrationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //map old service_type column values to categories type 
        $services = Service::all();
        foreach($services as $service){
            $category = Category::where('name',$service->service_type)
                                ->where('type','service')
                                ->first();
                                
            //save if service_type match with categories->type column
            if($category){
                $service->category_id = $category->id;
                $service->save();
            }
        }
    }
}
