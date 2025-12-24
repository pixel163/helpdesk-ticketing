<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TicketCategory;

class TicketCategorySeeder extends Seeder
{
    public function run()
    {
        $categories = ['IT Support', 'Hardware Issue', 'Software Issue', 'Network Problem', 'General Inquiry'];

        foreach ($categories as $name) {
            TicketCategory::create(['name_categories' => $name]);
        }
    }
}
