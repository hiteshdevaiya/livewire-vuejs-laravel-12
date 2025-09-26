<?php

namespace Database\Seeders;

use App\Models\AppVariable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AppVariableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $variables = [
            [
                'key' => 'platform_fees',
                'title' => 'Platform Fees',
                'value' => '5',
                'description' => 'Value Added fee applied on transactions',
            ],
        ];

        foreach ($variables as $variable) {
            AppVariable::create($variable);
        }
    }
}
