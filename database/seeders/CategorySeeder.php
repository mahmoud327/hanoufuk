<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category; // تأكد من وجود الموديل في هذا المسار

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            [
                'title' => [
                    'ar' => 'بيع',
                    'en' => 'Sale',
                ],
            ],
            [
                'title' => [
                    'ar' => 'ايجار شهري',
                    'en' => 'Monthly Rent',
                ],
            ],
            [
                'title' => [
                    'ar' => 'شراء',
                    'en' => 'Buy',
                ],
            ],
            [
                'title' => [
                    'ar' => 'أخرى',
                    'en' => 'Other',
                ],
            ],
            [
                'title' => [
                    'ar' => 'استثمار',
                    'en' => 'Investment',
                ],
            ],
            [
                'title' => [
                    'ar' => 'ايجار سنوي',
                    'en' => 'Yearly Rent',
                ],
            ],
            [
                'title' => [
                    'ar' => 'ايجار شهرى',
                    'en' => 'Monthly Rent', // نفس الترجمة
                ],
            ],
        ];

        foreach ($categories as $categoryData) {
            Category::create($categoryData);
        }
    }
}
