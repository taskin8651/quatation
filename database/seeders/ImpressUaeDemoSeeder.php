<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Company;
use App\Models\Item;
use App\Models\Module;
use App\Models\TaxRate;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\PermissionRegistrar;

class ImpressUaeDemoSeeder extends Seeder
{
    private const CATALOG = [
        [
            'name' => 'Business Cards',
            'slug' => 'business-cards',
            'description' => 'Standard and premium business card printing',
            'modules' => [
                ['name' => 'Standard Business Cards', 'slug' => 'standard-business-cards', 'item' => ['name' => 'Standard Business Cards - 350gsm', 'slug' => 'standard-business-cards-350gsm', 'unit' => 'box of 100', 'price' => 45.00, 'type' => 'product']],
                ['name' => 'Premium / Embossed Cards', 'slug' => 'premium-embossed-cards', 'item' => ['name' => 'Premium Embossed Business Cards', 'slug' => 'premium-embossed-business-cards', 'unit' => 'box of 100', 'price' => 120.00, 'type' => 'product']],
            ],
        ],
        [
            'name' => 'Banners & Signage',
            'slug' => 'banners-signage',
            'description' => 'Roll-up banners, outdoor vinyl banners, shop boards',
            'modules' => [
                ['name' => 'Roll-up Banners', 'slug' => 'roll-up-banners', 'item' => ['name' => 'Roll-up Banner Stand (85x200cm)', 'slug' => 'roll-up-banner-stand-85x200cm', 'unit' => 'piece', 'price' => 250.00, 'type' => 'product']],
                ['name' => 'Outdoor Vinyl Banners', 'slug' => 'outdoor-vinyl-banners', 'item' => ['name' => 'Outdoor Vinyl Banner', 'slug' => 'outdoor-vinyl-banner', 'unit' => 'sq.ft', 'price' => 25.00, 'type' => 'product']],
                ['name' => 'Shop Signage Boards', 'slug' => 'shop-signage-boards', 'item' => ['name' => 'Acrylic Shop Signage Board', 'slug' => 'acrylic-shop-signage-board', 'unit' => 'sq.ft', 'price' => 90.00, 'type' => 'product']],
            ],
        ],
        [
            'name' => 'Brochures & Flyers',
            'slug' => 'brochures-flyers',
            'description' => 'Tri-fold brochures, flyers and leaflets',
            'modules' => [
                ['name' => 'Tri-fold Brochures', 'slug' => 'tri-fold-brochures', 'item' => ['name' => 'Tri-fold Brochure - A4', 'slug' => 'tri-fold-brochure-a4', 'unit' => 'per 100 pcs', 'price' => 150.00, 'type' => 'product']],
                ['name' => 'A5 Flyers', 'slug' => 'a5-flyers', 'item' => ['name' => 'A5 Flyer Printing', 'slug' => 'a5-flyer-printing', 'unit' => 'per 100 pcs', 'price' => 60.00, 'type' => 'product']],
            ],
        ],
        [
            'name' => 'Packaging & Boxes',
            'slug' => 'packaging-boxes',
            'description' => 'Custom printed boxes, labels and stickers',
            'modules' => [
                ['name' => 'Custom Printed Boxes', 'slug' => 'custom-printed-boxes', 'item' => ['name' => 'Custom Printed Box - Small', 'slug' => 'custom-printed-box-small', 'unit' => 'per 100 pcs', 'price' => 350.00, 'type' => 'product']],
                ['name' => 'Product Labels & Stickers', 'slug' => 'product-labels-stickers', 'item' => ['name' => 'Product Label Stickers', 'slug' => 'product-label-stickers', 'unit' => 'per 1000 pcs', 'price' => 180.00, 'type' => 'product']],
            ],
        ],
        [
            'name' => 'Promotional & Gift Items',
            'slug' => 'promotional-gift-items',
            'description' => 'Branded mugs, pens and corporate gift sets',
            'modules' => [
                ['name' => 'Printed Mugs', 'slug' => 'printed-mugs', 'item' => ['name' => 'Printed Ceramic Mug', 'slug' => 'printed-ceramic-mug', 'unit' => 'piece', 'price' => 15.00, 'type' => 'product']],
                ['name' => 'Printed Pens', 'slug' => 'printed-pens', 'item' => ['name' => 'Printed Ballpoint Pen', 'slug' => 'printed-ballpoint-pen', 'unit' => 'piece', 'price' => 3.00, 'type' => 'product']],
                ['name' => 'Corporate Gift Sets', 'slug' => 'corporate-gift-sets', 'item' => ['name' => 'Corporate Gift Set - Premium', 'slug' => 'corporate-gift-set-premium', 'unit' => 'piece', 'price' => 85.00, 'type' => 'product']],
            ],
        ],
        [
            'name' => 'Stationery Printing',
            'slug' => 'stationery-printing',
            'description' => 'Letterheads, envelopes and notebooks',
            'modules' => [
                ['name' => 'Letterheads', 'slug' => 'letterheads', 'item' => ['name' => 'Letterhead Printing - A4', 'slug' => 'letterhead-printing-a4', 'unit' => 'per 500 pcs', 'price' => 200.00, 'type' => 'product']],
                ['name' => 'Envelopes', 'slug' => 'envelopes', 'item' => ['name' => 'Custom Printed Envelope', 'slug' => 'custom-printed-envelope', 'unit' => 'per 500 pcs', 'price' => 180.00, 'type' => 'product']],
                ['name' => 'Notebooks', 'slug' => 'notebooks', 'item' => ['name' => 'Branded Notebook A5', 'slug' => 'branded-notebook-a5', 'unit' => 'piece', 'price' => 12.00, 'type' => 'product']],
            ],
        ],
        [
            'name' => 'Large Format Printing',
            'slug' => 'large-format-printing',
            'description' => 'Posters, billboards and vehicle wraps',
            'modules' => [
                ['name' => 'Posters', 'slug' => 'posters', 'item' => ['name' => 'Poster Printing A2', 'slug' => 'poster-printing-a2', 'unit' => 'piece', 'price' => 35.00, 'type' => 'product']],
                ['name' => 'Billboards', 'slug' => 'billboards', 'item' => ['name' => 'Billboard Printing & Installation', 'slug' => 'billboard-printing-installation', 'unit' => 'sq.ft', 'price' => 45.00, 'type' => 'service']],
                ['name' => 'Vehicle Wraps', 'slug' => 'vehicle-wraps', 'item' => ['name' => 'Full Vehicle Wrap', 'slug' => 'full-vehicle-wrap', 'unit' => 'vehicle', 'price' => 3500.00, 'type' => 'service']],
            ],
        ],
        [
            'name' => 'Apparel & T-Shirt Printing',
            'slug' => 'apparel-tshirt-printing',
            'description' => 'Custom t-shirts and uniform printing',
            'modules' => [
                ['name' => 'Custom T-Shirts', 'slug' => 'custom-t-shirts', 'item' => ['name' => 'Custom Printed T-Shirt', 'slug' => 'custom-printed-t-shirt', 'unit' => 'piece', 'price' => 35.00, 'type' => 'product']],
                ['name' => 'Uniform Printing', 'slug' => 'uniform-printing', 'item' => ['name' => 'Uniform Printing & Embroidery', 'slug' => 'uniform-printing-embroidery', 'unit' => 'piece', 'price' => 55.00, 'type' => 'service']],
            ],
        ],
    ];

    public function run(): void
    {
        $company = Company::create([
            'name' => 'Impress UAE',
            'email' => 'info@impressuae.ae',
            'website' => 'https://impressuae.ae',
            'country' => 'United Arab Emirates',
            'currency' => 'AED',
            'quotation_prefix' => 'IMP',
            'quotation_number_format' => '{PREFIX}-{YEAR}-{NUMBER}',
            'quotation_number_padding' => 4,
            'status' => true,
        ]);

        $admin = User::create([
            'company_id' => $company->id,
            'name' => 'Impress UAE Admin',
            'email' => 'admin@impressuae.ae',
            'password' => Hash::make('Impress@2026'),
            'status' => true,
            'email_verified_at' => now(),
        ]);
        app(PermissionRegistrar::class)->setPermissionsTeamId($company->id);
        $admin->assignRole('Admin');

        $vat5 = TaxRate::create([
            'company_id' => $company->id,
            'name' => 'VAT 5%',
            'code' => 'VAT5',
            'rate' => 5.000,
            'type' => 'other',
            'status' => true,
        ]);

        TaxRate::create([
            'company_id' => $company->id,
            'name' => 'Zero Rated (Export)',
            'code' => 'VAT0',
            'rate' => 0.000,
            'type' => 'other',
            'status' => true,
        ]);

        foreach (self::CATALOG as $catSort => $categoryData) {
            $category = Category::create([
                'company_id' => $company->id,
                'name' => $categoryData['name'],
                'slug' => $categoryData['slug'],
                'description' => $categoryData['description'],
                'sort_order' => $catSort + 1,
                'status' => true,
            ]);

            foreach ($categoryData['modules'] as $modSort => $moduleData) {
                $module = Module::create([
                    'category_id' => $category->id,
                    'company_id' => $company->id,
                    'name' => $moduleData['name'],
                    'slug' => $moduleData['slug'],
                    'sort_order' => $modSort + 1,
                    'status' => true,
                ]);

                $itemData = $moduleData['item'];

                Item::create([
                    'category_id' => $category->id,
                    'module_id' => $module->id,
                    'company_id' => $company->id,
                    'item_type' => $itemData['type'],
                    'name' => $itemData['name'],
                    'slug' => $itemData['slug'],
                    'unit' => $itemData['unit'],
                    'base_price' => $itemData['price'],
                    'tax_rate_id' => $vat5->id,
                    'status' => true,
                    'sort_order' => $modSort + 1,
                ]);
            }
        }
    }
}
