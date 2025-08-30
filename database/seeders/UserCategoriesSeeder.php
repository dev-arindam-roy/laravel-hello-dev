<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\UserCategory;
use DB;

class UserCategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('user_categories')->delete();

        $now = now();

        $UserCategories = array(
            [
                'key_name' => 'vendor', 
                'name' => 'Vendors', 
                'status' => 1, 
                'description' => 'Purchase products / materials from vendors  and add/update your stock',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key_name' => 'supplier', 
                'name' => 'Suppliers', 
                'status' => 1, 
                'description' => 'Purchase products / materials from suppliers and add/update your stock',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        );

        UserCategory::insert($UserCategories);
    }
}
