<?php
namespace Database\Seeders;


use Illuminate\Database\Seeder;
use App\Models\Package;
use App\Models\Feature;

class PackageSeeder extends Seeder
{
    public function run()
    {
        // إنشاء المميزات أولاً
        $features = [
            [
                'description' => [
                    'ar' => 'إعلان مميز',
                    'en' => 'Featured Ad',
                ]
            ],
            [
                'description' => [
                    'ar' => 'دعم فني 24/7',
                    'en' => '24/7 Support',
                ]
            ],
            [
                'description' => [
                    'ar' => 'ظهور أعلى في نتائج البحث',
                    'en' => 'Top search appearance',
                ]
            ],
        ];

        foreach ($features as $featureData) {
            Feature::create($featureData);
        }

        // جلب جميع المميزات
        $allFeatures = Feature::all();

        // إنشاء الباقات
        $packages = [
            [
                'name' => [
                    'ar' => 'الباقة المجانية',
                    'en' => 'Free Package',
                ],
                'ad_limit' => 3,
                'expiry_date' => now()->addDays(7),
                'features' => [1], // إعلان مميز
            ],
            [
                'name' => [
                    'ar' => 'الباقة الذهبية',
                    'en' => 'Golden Package',
                ],
                'ad_limit' => 20,
                'expiry_date' => now()->addDays(30),
                'features' => [1, 2, 3], // كل المميزات
            ],
        ];

        foreach ($packages as $packageData) {
            $features = $packageData['features'];
            unset($packageData['features']);

            $package = Package::create($packageData);
            $package->features()->sync($features);
        }
    }
}
