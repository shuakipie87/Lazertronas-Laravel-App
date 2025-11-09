<?php

use Illuminate\Database\Seeder;

class BlankCmsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('admins')->insert([
            'id' => 1,
            'name' => 'admin',
            'email' => 'info@beenet.lt',
            'password' => '$2y$10$C5rcFmowvqHy8uS74sBGwe6Hq0.V0qZWLFo7r2NVOzo5APKh5XB4q',
            'remember_token' => ''
        ]);
        DB::table('categories')->insert([
            'id' => 1,
            'name' => 'Pradinis',
            'slug' => 'lt',
            'priority' => 1
        ]);
        DB::table('categories')->insert([
            'id' => 2,
            'name' => 'Paieska',
            'slug' => 'paieska',
            'admin' => 1
        ]);
        DB::table('categories')->insert([
            'id' => 3,
            'name' => 'Kontaktai',
            'slug' => 'kontaktai',
            'priority' => 3
        ]);
        DB::table('categories')->insert([
            'id' => 4,
            'name' => 'Puslapis nerastas',
            'slug' => '404',
            'admin' => 1
        ]);
        DB::table('categories')->insert([
            'id' => 100,
            'name' => 'Apie mane',
            'slug' => 'apie-mane',
            'body' => '<p><span>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris neque diam, dignissim vel scelerisque at, egestas at mi. Phasellus feugiat, sem iaculis congue scelerisque, velit risus feugiat sapien, ut lobortis sapien dui eu lorem. Nam luctus libero purus, non malesuada leo interdum a. Maecenas nec maximus lacus. Donec aliquet orci sed quam vehicula fermentum. Donec varius vestibulum arcu aliquam bibendum. Duis rutrum bibendum dui. Pellentesque non nulla nec massa pulvinar finibus. Sed id velit euismod, rhoncus eros nec, gravida ante.</span></p>',
            'priority' => 2
        ]);

        DB::table('settings')->insert([
            'id' => 1,
            'key' => 'pageTitle',
            'name' => 'Puslapio pavadinimas',
            'body' => '<p>SILE</p>'
        ]);
        DB::table('settings')->insert([
            'id' => 2,
            'key' => 'footerContacts',
            'name' => 'Kontaktai apcioje',
            'body' => '<p>Simona Vileikiene</p><p>El. pastas:<span>&nbsp;</span><a href="mailto:info@beenet.lt">info@beenet.lt</a><br><br>Telefonas: 8-621-47322</p>'
        ]);
    }
}
