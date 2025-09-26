<?php

namespace Database\Seeders;

use App\Models\AppSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AppSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {

        $arr[] = [
            'app_label' => 'IOS App',
            'app_type' => 'ios',
            'app_version' => 0.0,
            'force_updates' => 0,
            'maintenance_mode' => 0,
        ];

        $arr[] = [
            'app_label' => 'Android App',
            'app_type' => 'android',
            'app_version' => 0.0,
            'force_updates' => 0,
            'maintenance_mode' => 0,
        ];

        foreach ($arr as $item) {
            AppSetting::create($item);
        }
    }
}
