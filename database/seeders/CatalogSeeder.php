<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\CustomField;
use App\Models\Item;
use App\Models\ItemCustomField;
use App\Models\ItemPrice;
use App\Models\Module;
use App\Models\TaxRate;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $gst18 = TaxRate::withoutGlobalScopes()->where('code', 'GST18')->first();

        // ---- Categories -------------------------------------------------
        $categories = [
            'Website Development' => 'globe',
            'Mobile App Development' => 'smartphone',
            'Software' => 'code',
            'GPS & Tracking' => 'map-pin',
            'Hardware' => 'cpu',
            'Hosting' => 'server',
            'AMC' => 'shield-check',
        ];

        $categoryModels = [];

        foreach ($categories as $name => $icon) {
            $categoryModels[$name] = Category::withoutGlobalScopes()->firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'icon' => $icon, 'status' => true, 'sort_order' => 0]
            );
        }

        // ---- Modules (Mobile App Development) ----------------------------
        $mobileModules = [];
        foreach (['Android', 'iOS', 'Flutter', 'React Native'] as $name) {
            $mobileModules[$name] = Module::withoutGlobalScopes()->firstOrCreate(
                ['slug' => Str::slug('mobile-app-'.$name)],
                ['category_id' => $categoryModels['Mobile App Development']->id, 'name' => $name, 'status' => true]
            );
        }

        // ---- Custom fields for Android App Development -------------------
        $numberOfScreens = CustomField::withoutGlobalScopes()->firstOrCreate(
            ['name' => 'number_of_screens'],
            ['label' => 'Number of Screens', 'field_type' => 'number', 'is_required' => true, 'sort_order' => 1, 'status' => true]
        );
        $adminPanel = CustomField::withoutGlobalScopes()->firstOrCreate(
            ['name' => 'admin_panel'],
            ['label' => 'Admin Panel', 'field_type' => 'boolean', 'default_value' => '0', 'sort_order' => 2, 'status' => true]
        );
        $paymentGateway = CustomField::withoutGlobalScopes()->firstOrCreate(
            ['name' => 'payment_gateway'],
            ['label' => 'Payment Gateway', 'field_type' => 'boolean', 'default_value' => '0', 'sort_order' => 3, 'status' => true]
        );
        $firebase = CustomField::withoutGlobalScopes()->firstOrCreate(
            ['name' => 'firebase'],
            ['label' => 'Firebase', 'field_type' => 'boolean', 'default_value' => '0', 'sort_order' => 4, 'status' => true]
        );
        $apiIntegration = CustomField::withoutGlobalScopes()->firstOrCreate(
            ['name' => 'api_integration'],
            ['label' => 'API Integration', 'field_type' => 'boolean', 'default_value' => '0', 'sort_order' => 5, 'status' => true]
        );
        $pushNotification = CustomField::withoutGlobalScopes()->firstOrCreate(
            ['name' => 'push_notification'],
            ['label' => 'Push Notification', 'field_type' => 'boolean', 'default_value' => '0', 'sort_order' => 6, 'status' => true]
        );

        // ---- Items ---------------------------------------------------------
        $items = [
            [
                'category' => 'Website Development', 'module' => null,
                'name' => 'Business Website Development', 'type' => 'service', 'unit' => 'project', 'price' => 25000,
            ],
            [
                'category' => 'Website Development', 'module' => null,
                'name' => 'E-Commerce Website Development', 'type' => 'service', 'unit' => 'project', 'price' => 60000,
            ],
            [
                'category' => 'Mobile App Development', 'module' => 'Android',
                'name' => 'Android App Development', 'type' => 'service', 'unit' => 'project', 'price' => 75000,
                'custom_fields' => [$numberOfScreens, $adminPanel, $paymentGateway, $firebase, $apiIntegration, $pushNotification],
            ],
            [
                'category' => 'Mobile App Development', 'module' => 'iOS',
                'name' => 'iOS App Development', 'type' => 'service', 'unit' => 'project', 'price' => 85000,
                'custom_fields' => [$numberOfScreens, $adminPanel, $paymentGateway, $firebase, $apiIntegration, $pushNotification],
            ],
            [
                'category' => 'Mobile App Development', 'module' => 'Flutter',
                'name' => 'Flutter Cross-Platform App Development', 'type' => 'service', 'unit' => 'project', 'price' => 95000,
                'custom_fields' => [$numberOfScreens, $adminPanel, $paymentGateway, $firebase, $apiIntegration, $pushNotification],
            ],
            [
                'category' => 'Software', 'module' => null,
                'name' => 'Custom CRM Software', 'type' => 'service', 'unit' => 'project', 'price' => 120000,
            ],
            [
                'category' => 'Software', 'module' => null,
                'name' => 'Inventory Management Software', 'type' => 'service', 'unit' => 'project', 'price' => 90000,
            ],
            [
                'category' => 'GPS & Tracking', 'module' => null,
                'name' => 'GPS Tracking Device', 'type' => 'product', 'unit' => 'piece', 'price' => 2500,
                'tiers' => [[1, 10, 2500], [11, 50, 2300], [51, 100, 2100], [101, null, 1900]],
            ],
            [
                'category' => 'GPS & Tracking', 'module' => null,
                'name' => 'GPS Tracking Software (Annual)', 'type' => 'service', 'unit' => 'device/year', 'price' => 1200,
            ],
            [
                'category' => 'Hardware', 'module' => null,
                'name' => 'CCTV Camera (2MP Dome)', 'type' => 'product', 'unit' => 'piece', 'price' => 1800,
                'tiers' => [[1, 4, 1800], [5, 16, 1650], [17, null, 1500]],
            ],
            [
                'category' => 'Hardware', 'module' => null,
                'name' => 'Biometric Attendance Device', 'type' => 'product', 'unit' => 'piece', 'price' => 5500,
            ],
            [
                'category' => 'Hardware', 'module' => null,
                'name' => 'Networking Setup (Switch + Cabling)', 'type' => 'service', 'unit' => 'point', 'price' => 850,
            ],
            [
                'category' => 'Hosting', 'module' => null,
                'name' => 'Shared Web Hosting (Annual)', 'type' => 'package', 'unit' => 'year', 'price' => 3500,
            ],
            [
                'category' => 'Hosting', 'module' => null,
                'name' => 'Domain Registration (.com, Annual)', 'type' => 'product', 'unit' => 'year', 'price' => 999,
            ],
            [
                'category' => 'Hosting', 'module' => null,
                'name' => 'Cloud VPS Hosting (Annual)', 'type' => 'package', 'unit' => 'year', 'price' => 12000,
            ],
            [
                'category' => 'AMC', 'module' => null,
                'name' => 'IT Infrastructure AMC (Annual)', 'type' => 'package', 'unit' => 'year', 'price' => 24000,
            ],
        ];

        foreach ($items as $data) {
            $item = Item::withoutGlobalScopes()->firstOrCreate(
                ['slug' => Str::slug($data['name'])],
                [
                    'category_id' => $categoryModels[$data['category']]->id,
                    'module_id' => $data['module'] ? $mobileModules[$data['module']]->id : null,
                    'item_type' => $data['type'],
                    'name' => $data['name'],
                    'unit' => $data['unit'],
                    'base_price' => $data['price'],
                    'tax_rate_id' => $gst18?->id,
                    'status' => true,
                ]
            );

            foreach ($data['tiers'] ?? [] as [$min, $max, $price]) {
                ItemPrice::firstOrCreate(
                    ['item_id' => $item->id, 'min_qty' => $min],
                    ['max_qty' => $max, 'price' => $price]
                );
            }

            foreach ($data['custom_fields'] ?? [] as $i => $customField) {
                ItemCustomField::firstOrCreate([
                    'fieldable_type' => Item::class,
                    'fieldable_id' => $item->id,
                    'custom_field_id' => $customField->id,
                ], ['sort_order' => $i]);
            }
        }
    }
}
