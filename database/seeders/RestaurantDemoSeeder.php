<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Company;
use App\Models\Customer;
use App\Models\ExpenseCategory;
use App\Models\Item;
use App\Models\Module;
use App\Models\QuotationTemplate;
use App\Models\TaxRate;
use App\Models\TermsCondition;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\PermissionRegistrar;

class RestaurantDemoSeeder extends Seeder
{
    private const MENU = [
        'starters' => ['Starters', 'starters', [
            ['Veg Spring Rolls', 'product', 'plate', 180], ['Paneer Tikka', 'product', 'plate', 280],
            ['Chicken Tikka', 'product', 'plate', 340], ['Crispy Corn', 'product', 'plate', 220],
            ['Hara Bhara Kebab', 'product', 'plate', 240],
        ]],
        'soups' => ['Soups & Salads', 'soups-salads', [
            ['Tomato Soup', 'product', 'bowl', 140], ['Sweet Corn Soup', 'product', 'bowl', 160],
            ['Chicken Manchow Soup', 'product', 'bowl', 190], ['Garden Fresh Salad', 'product', 'bowl', 180],
        ]],
        'indian' => ['Indian Main Course', 'indian-main-course', [
            ['Paneer Butter Masala', 'product', 'portion', 320], ['Dal Makhani', 'product', 'portion', 280],
            ['Chicken Butter Masala', 'product', 'portion', 390], ['Mutton Rogan Josh', 'product', 'portion', 480],
            ['Veg Biryani', 'product', 'portion', 280], ['Chicken Biryani', 'product', 'portion', 360],
        ]],
        'breads' => ['Breads & Rice', 'breads-rice', [
            ['Butter Naan', 'product', 'piece', 65], ['Tandoori Roti', 'product', 'piece', 35],
            ['Garlic Naan', 'product', 'piece', 85], ['Steamed Basmati Rice', 'product', 'portion', 180],
        ]],
        'chinese' => ['Chinese & Indo-Chinese', 'chinese-indo-chinese', [
            ['Veg Hakka Noodles', 'product', 'portion', 260], ['Chicken Hakka Noodles', 'product', 'portion', 320],
            ['Veg Fried Rice', 'product', 'portion', 250], ['Chilli Paneer', 'product', 'portion', 300],
        ]],
        'beverages' => ['Beverages', 'beverages', [
            ['Masala Tea', 'product', 'cup', 50], ['Cappuccino', 'product', 'cup', 140],
            ['Fresh Lime Soda', 'product', 'glass', 100], ['Mango Lassi', 'product', 'glass', 130],
            ['Mineral Water', 'product', 'bottle', 40],
        ]],
        'desserts' => ['Desserts & Bakery', 'desserts-bakery', [
            ['Gulab Jamun', 'product', '2 pieces', 100], ['Chocolate Brownie', 'product', 'piece', 180],
            ['New York Cheesecake', 'product', 'slice', 220], ['Fresh Fruit Pastry', 'product', 'slice', 160],
        ]],
        'combos' => ['Meals & Combos', 'meals-combos', [
            ['Veg Lunch Thali', 'package', 'meal', 350], ['Non-Veg Lunch Thali', 'package', 'meal', 450],
            ['Family Dinner Combo', 'package', 'combo', 1299], ['Kids Meal Combo', 'package', 'combo', 299],
        ]],
        'catering' => ['Catering & Events', 'catering-events', [
            ['Vegetarian Catering Package', 'service', 'person', 650], ['Non-Veg Catering Package', 'service', 'person', 850],
            ['Live Counter Service', 'service', 'counter', 7500], ['Event Buffet Setup', 'service', 'event', 12000],
        ]],
        'services' => ['Restaurant Services', 'restaurant-services', [
            ['Private Dining Room Booking', 'service', 'hour', 2500], ['Birthday Party Package', 'package', 'event', 9999],
            ['Home Delivery', 'service', 'order', 50],
        ]],
    ];

    public function run(): void
    {
        $company = Company::withoutGlobalScopes()->firstOrCreate(
            ['name' => 'Spice Garden Restaurant'],
            [
                'email' => 'hello@spicegarden.example', 'phone' => '+91 98765 43210',
                'website' => 'https://spicegarden.example', 'address' => '12 Main Market Road',
                'city' => 'Bihar Sharif', 'state' => 'Bihar', 'country' => 'India', 'pincode' => '803101',
                'currency' => 'INR', 'quotation_prefix' => 'SGR',
                'quotation_number_format' => '{PREFIX}-{YEAR}-{NUMBER}', 'quotation_number_padding' => 4,
                'authorized_person' => 'Restaurant Manager', 'designation' => 'Manager', 'status' => true,
            ]
        );

        $admin = User::firstOrCreate(
            ['email' => 'admin@spicegarden.example'],
            ['company_id' => $company->id, 'name' => 'Spice Garden Admin', 'password' => Hash::make('Restaurant@2026'), 'status' => true, 'email_verified_at' => now()]
        );
        if (! $admin->company_id) {
            $admin->forceFill(['company_id' => $company->id])->save();
        }
        app(PermissionRegistrar::class)->setPermissionsTeamId($company->id);
        if (\Spatie\Permission\Models\Role::where('name', 'Admin')->where('guard_name', 'web')->exists()) {
            $admin->assignRole('Admin');
        }

        $taxes = [];
        foreach ([['gst5', 'GST 5%', 'GST5', 5], ['gst18', 'GST 18%', 'GST18', 18], ['nil', 'No Tax', 'NIL', 0]] as [$key, $name, $code, $rate]) {
            $taxes[$key] = TaxRate::withoutGlobalScopes()->firstOrCreate(
                ['company_id' => $company->id, 'code' => $code],
                ['name' => $name, 'rate' => $rate, 'type' => $rate === 0 ? 'other' : 'gst', 'status' => true]
            );
        }

        $category = Category::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $company->id, 'slug' => 'restaurant-menu'],
            ['name' => 'Restaurant Menu', 'description' => 'Food, drinks, meal packages, catering and restaurant services.', 'icon' => 'utensils', 'sort_order' => 1, 'status' => true]
        );

        $itemCount = 0;
        foreach (self::MENU as $key => [$moduleName, $slug, $entries]) {
            $module = Module::withoutGlobalScopes()->firstOrCreate(
                ['company_id' => $company->id, 'slug' => 'restaurant-'.$slug],
                ['category_id' => $category->id, 'name' => $moduleName, 'status' => true]
            );
            foreach ($entries as $index => [$name, $type, $unit, $price]) {
                Item::withoutGlobalScopes()->updateOrCreate(
                    ['company_id' => $company->id, 'slug' => \Illuminate\Support\Str::slug('restaurant-'.$name)],
                    [
                        'category_id' => $category->id, 'module_id' => $module->id, 'item_type' => $type,
                        'name' => $name, 'unit' => $unit, 'base_price' => $price,
                        'tax_rate_id' => $type === 'service' ? $taxes['gst18']->id : $taxes['gst5']->id,
                        'sort_order' => $index + 1, 'status' => true,
                    ]
                );
                $itemCount++;
            }
        }

        foreach ([
            ['title' => 'Restaurant General Terms', 'type' => 'general', 'content' => 'Menu prices and availability may change. Allergen information is available on request.'],
            ['title' => 'Catering & Event Terms', 'type' => 'delivery', 'content' => 'Catering bookings require 50% advance. Final guest count must be confirmed at least 48 hours before the event.'],
            ['title' => 'Payment Terms', 'type' => 'payment', 'content' => 'Payment is due on delivery of the order or completion of the event. Applicable taxes are charged as shown in the quotation.'],
        ] as $term) {
            TermsCondition::withoutGlobalScopes()->firstOrCreate(
                ['company_id' => $company->id, 'title' => $term['title']], $term + ['status' => true]
            );
        }

        QuotationTemplate::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $company->id, 'name' => 'Spice Garden Restaurant'],
            ['layout' => 'modern', 'config' => ['primary_color' => '#8b2f24', 'font' => 'Inter, sans-serif', 'show_bank_details' => true, 'show_signature' => true, 'show_notes' => true], 'is_default' => true, 'status' => true]
        );

        foreach ([
            'Fresh Produce & Ingredients', 'Kitchen Supplies', 'Staff Meals', 'Delivery & Transport',
            'Utilities', 'Rent', 'Staff Salary & Wages', 'Marketing & Advertising', 'Repairs & Maintenance', 'Licenses & Permits',
        ] as $name) {
            ExpenseCategory::withoutGlobalScopes()->firstOrCreate(['company_id' => $company->id, 'name' => $name], ['status' => true]);
        }

        foreach ([
            ['name' => 'Aarav Sharma', 'customer_type' => 'individual', 'phone' => '9876500101'],
            ['name' => 'Meera Verma', 'customer_type' => 'individual', 'phone' => '9876500102'],
            ['name' => 'Sunrise Corporate Events', 'company_name' => 'Sunrise Corporate Events', 'customer_type' => 'business', 'phone' => '9876500103', 'city' => 'Bihar Sharif', 'state' => 'Bihar'],
            ['name' => 'Celebrations Banquet Hall', 'company_name' => 'Celebrations Banquet Hall', 'customer_type' => 'business', 'phone' => '9876500104', 'city' => 'Bihar Sharif', 'state' => 'Bihar'],
        ] as $data) {
            Customer::withoutGlobalScopes()->firstOrCreate(
                ['company_id' => $company->id, 'phone' => $data['phone']],
                $data + ['country' => 'India', 'status' => true]
            );
        }

        $this->command?->info("Restaurant demo seeded: company #{$company->id}, 1 category, ".count(self::MENU)." modules, {$itemCount} menu items, 3 tax rates, 4 customers.");
    }
}
