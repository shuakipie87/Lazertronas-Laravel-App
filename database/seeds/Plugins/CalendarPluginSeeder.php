<?php

use Illuminate\Database\Seeder;

class CalendarPluginSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('categories')->insert([
            'id' => 12,
            'name' => 'Kalendoriai',
            'slug' => 'kalendoriai',
        ]);
    }
}
