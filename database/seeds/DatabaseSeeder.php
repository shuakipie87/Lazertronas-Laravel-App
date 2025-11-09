<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->call(BlankCmsSeeder::class);

        $files = File::allFiles(database_path().'\seeds\Plugins');
        foreach ($files as $file)
        {
            $fileName = str_replace('.php', '', $file->getFilename());
            $this->call((string)$fileName);
        }
        $priority = new App\Priority(App\Category::where('parent_id', NULL)->where('admin', NULL));
        $priority->fixPriorities();
    }
}
