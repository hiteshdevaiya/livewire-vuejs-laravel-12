<?php

namespace Database\Seeders;

use App\Models\AppMenuLink;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AppMenuLinkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $arr[] = [
                'key' => 'about_us',
                'title' => ['en' => 'About Us', 'ar' => 'من نحن'],
                'for' => 'user',
                'type' => 'ckeditor',
                'value' => ['en' => 'About Us', 'ar' => 'من نحن'],
        ];

        $arr[] = [
                'key' => 'terms_and_conditions',
                'title' => ['en' => 'Terms And Conditions', 'ar' => 'الشروط والاحكام'],
                'for' => 'user',
                'type' => 'ckeditor',
                'value' => ['en' => 'Terms And Conditions', 'ar' => 'الشروط والاحكام'],
        ];

        $arr[] = [
                'key' => 'privacy_policy',
                'title' => ['en' => 'Privacy Policy', 'ar' => 'سياسة الخصوصية'],
                'for' => 'user',
                'type' => 'ckeditor',
                'value' => ['en' => 'Privacy Policy', 'ar' => 'سياسة الخصوصية'],
        ];

        foreach ($arr as $item) {
            AppMenuLink::create($item);
        }
    }
}
