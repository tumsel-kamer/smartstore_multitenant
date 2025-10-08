<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class CheckMissingSeeders extends Seeder
{
    public function run()
    {
        $seedersPath = database_path('seeders');
        $files = File::files($seedersPath);
        
        $existingSeeders = [];
        foreach ($files as $file) {
            $existingSeeders[] = $file->getFilenameWithoutExtension();
        }
        
        $this->command->info('Seeders existants: ' . implode(', ', $existingSeeders));
    }
}