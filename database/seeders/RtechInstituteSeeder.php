<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Company;
use App\Models\Customer;
use App\Models\CustomField;
use App\Models\Item;
use App\Models\ItemCustomField;
use App\Models\Module;
use App\Models\QuotationTemplate;
use App\Models\TaxRate;
use App\Models\TermsCondition;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Populates a full, private catalog for the real "Rtech" company (a computer
 * institute in Bihar Sharif) now that catalog data is scoped per company.
 * Idempotent (firstOrCreate throughout) so it's safe to re-run.
 */
class RtechInstituteSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::where('name', 'Rtech')->first();

        if (! $company) {
            $this->command?->warn('Rtech company not found — skipping.');

            return;
        }

        $taxRates = $this->seedTaxRates($company);
        $categories = $this->seedCategories($company);
        $modules = $this->seedModules($company, $categories);
        $customFields = $this->seedCustomFields($company);

        $this->attachCustomField($categories['courses'], $customFields['batch_timing']);
        $this->attachCustomField($categories['hardware'], $customFields['configuration']);

        $items = $this->seedItems($company, $categories, $modules, $taxRates);

        $this->attachCustomField($items['amc'], $customFields['num_systems']);

        $this->seedTermsAndConditions($company);
        $this->seedQuotationTemplate($company);
        $this->seedCustomers($company);

        $this->command?->info('Rtech catalog seeded: '.count($categories).' categories, '.count($items).' items, '.count($taxRates).' tax rates.');
    }

    private function seedTaxRates(Company $company): array
    {
        $rates = [
            'gst18' => ['name' => 'GST 18%', 'code' => 'GST18', 'rate' => 18.000, 'type' => 'gst'],
            'gst5' => ['name' => 'GST 5%', 'code' => 'GST5', 'rate' => 5.000, 'type' => 'gst'],
            'nil' => ['name' => 'No Tax', 'code' => 'NIL', 'rate' => 0.000, 'type' => 'other'],
        ];

        $models = [];
        foreach ($rates as $key => $data) {
            $models[$key] = TaxRate::withoutGlobalScopes()->firstOrCreate(
                ['company_id' => $company->id, 'code' => $data['code']],
                $data + ['company_id' => $company->id, 'status' => true]
            );
        }

        return $models;
    }

    private function seedCategories(Company $company): array
    {
        $categories = [
            'courses' => ['name' => 'Computer Courses', 'icon' => 'mortarboard', 'sort_order' => 1],
            'hardware' => ['name' => 'Computer Hardware & Sales', 'icon' => 'cpu', 'sort_order' => 2],
            'services' => ['name' => 'Repair & AMC Services', 'icon' => 'tools', 'sort_order' => 3],
        ];

        $models = [];
        foreach ($categories as $key => $data) {
            $models[$key] = Category::withoutGlobalScopes()->firstOrCreate(
                ['company_id' => $company->id, 'slug' => Str::slug($data['name'])],
                $data + ['company_id' => $company->id, 'slug' => Str::slug($data['name']), 'status' => true]
            );
        }

        return $models;
    }

    private function seedModules(Company $company, array $categories): array
    {
        $modules = [
            'beginner' => 'Beginner Level',
            'advanced' => 'Advanced Level',
            'diploma' => 'Diploma / Certification',
        ];

        $models = [];
        foreach ($modules as $key => $name) {
            $models[$key] = Module::withoutGlobalScopes()->firstOrCreate(
                ['company_id' => $company->id, 'slug' => Str::slug('courses-'.$name)],
                [
                    'category_id' => $categories['courses']->id,
                    'company_id' => $company->id,
                    'name' => $name,
                    'slug' => Str::slug('courses-'.$name),
                    'status' => true,
                ]
            );
        }

        return $models;
    }

    private function seedCustomFields(Company $company): array
    {
        $fields = [
            'batch_timing' => [
                'label' => 'Batch Timing', 'name' => 'batch_timing', 'field_type' => 'select',
                'is_required' => false, 'sort_order' => 1,
                'options' => ['Morning', 'Afternoon', 'Evening'],
            ],
            'num_systems' => [
                'label' => 'Number of Systems', 'name' => 'number_of_systems', 'field_type' => 'number',
                'is_required' => true, 'sort_order' => 2,
            ],
            'configuration' => [
                'label' => 'Configuration Details', 'name' => 'configuration_details', 'field_type' => 'textarea',
                'is_required' => false, 'sort_order' => 3,
            ],
        ];

        $models = [];
        foreach ($fields as $key => $data) {
            $options = $data['options'] ?? [];
            unset($data['options']);

            $field = CustomField::withoutGlobalScopes()->firstOrCreate(
                ['company_id' => $company->id, 'name' => $data['name']],
                $data + ['company_id' => $company->id, 'status' => true]
            );

            foreach ($options as $index => $label) {
                $field->options()->firstOrCreate(['label' => $label], ['value' => $label, 'sort_order' => $index]);
            }

            $models[$key] = $field;
        }

        return $models;
    }

    private function attachCustomField($fieldable, CustomField $customField): void
    {
        ItemCustomField::firstOrCreate([
            'fieldable_type' => $fieldable::class,
            'fieldable_id' => $fieldable->id,
            'custom_field_id' => $customField->id,
        ]);
    }

    private function seedItems(Company $company, array $categories, array $modules, array $taxRates): array
    {
        $items = [
            // Courses — coaching fees, no GST charged.
            'basic_computer' => ['category' => 'courses', 'module' => 'beginner', 'tax' => 'nil', 'type' => 'service', 'name' => 'Basic Computer Course (3 Months)', 'unit' => 'course', 'price' => 2500],
            'excel' => ['category' => 'courses', 'module' => 'beginner', 'tax' => 'nil', 'type' => 'service', 'name' => 'Advanced Excel & MS Office', 'unit' => 'course', 'price' => 1800],
            'typing' => ['category' => 'courses', 'module' => 'beginner', 'tax' => 'nil', 'type' => 'service', 'name' => 'Typing (English & Hindi)', 'unit' => 'course', 'price' => 1200],
            'tally' => ['category' => 'courses', 'module' => 'advanced', 'tax' => 'nil', 'type' => 'service', 'name' => 'Tally Prime with GST', 'unit' => 'course', 'price' => 3500],
            'web_design' => ['category' => 'courses', 'module' => 'advanced', 'tax' => 'nil', 'type' => 'service', 'name' => 'Web Designing (HTML, CSS, JavaScript)', 'unit' => 'course', 'price' => 5000],
            'python' => ['category' => 'courses', 'module' => 'advanced', 'tax' => 'nil', 'type' => 'service', 'name' => 'Python Programming', 'unit' => 'course', 'price' => 4500],
            'hardware_networking' => ['category' => 'courses', 'module' => 'advanced', 'tax' => 'nil', 'type' => 'service', 'name' => 'Computer Hardware & Networking Course', 'unit' => 'course', 'price' => 5500],
            'dca' => ['category' => 'courses', 'module' => 'diploma', 'tax' => 'nil', 'type' => 'service', 'name' => 'DCA - Diploma in Computer Applications (6 Months)', 'unit' => 'course', 'price' => 6000],
            'o_level' => ['category' => 'courses', 'module' => 'diploma', 'tax' => 'nil', 'type' => 'service', 'name' => 'O Level (NIELIT)', 'unit' => 'course', 'price' => 12000],

            // Hardware sales — taxable.
            'pc_basic' => ['category' => 'hardware', 'tax' => 'gst18', 'type' => 'product', 'name' => 'Desktop PC Assembling - Basic Config', 'unit' => 'piece', 'price' => 22000],
            'pc_i5' => ['category' => 'hardware', 'tax' => 'gst18', 'type' => 'product', 'name' => 'Desktop PC Assembling - i5 Config', 'unit' => 'piece', 'price' => 38000],
            'laptop' => ['category' => 'hardware', 'tax' => 'gst18', 'type' => 'product', 'name' => 'Laptop - Entry Level', 'unit' => 'piece', 'price' => 32000],
            'printer' => ['category' => 'hardware', 'tax' => 'gst18', 'type' => 'product', 'name' => 'Inkjet Printer', 'unit' => 'piece', 'price' => 4500],

            // Repair & AMC — taxable services.
            'repair_visit' => ['category' => 'services', 'tax' => 'gst18', 'type' => 'service', 'name' => 'PC/Laptop Repair & Service (Per Visit)', 'unit' => 'visit', 'price' => 500],
            'amc' => ['category' => 'services', 'tax' => 'gst18', 'type' => 'service', 'name' => 'Annual Maintenance Contract (AMC)', 'unit' => 'system/year', 'price' => 2000],
            'networking' => ['category' => 'services', 'tax' => 'gst18', 'type' => 'service', 'name' => 'Networking & LAN Setup (Per Point)', 'unit' => 'point', 'price' => 800],
            'os_install' => ['category' => 'services', 'tax' => 'gst18', 'type' => 'service', 'name' => 'Software Installation / OS Reinstall', 'unit' => 'visit', 'price' => 600],
        ];

        $models = [];
        foreach ($items as $key => $data) {
            $models[$key] = Item::withoutGlobalScopes()->firstOrCreate(
                ['company_id' => $company->id, 'slug' => Str::slug($data['name'])],
                [
                    'category_id' => $categories[$data['category']]->id,
                    'module_id' => isset($data['module']) ? $modules[$data['module']]->id : null,
                    'company_id' => $company->id,
                    'item_type' => $data['type'],
                    'name' => $data['name'],
                    'slug' => Str::slug($data['name']),
                    'unit' => $data['unit'],
                    'base_price' => $data['price'],
                    'tax_rate_id' => $taxRates[$data['tax']]->id,
                    'status' => true,
                ]
            );
        }

        return $models;
    }

    private function seedTermsAndConditions(Company $company): void
    {
        $terms = [
            [
                'title' => 'General Terms',
                'type' => 'general',
                'content' => "This quotation is valid until the date mentioned above.\nFees/prices are subject to change without prior notice after expiry.\nAll disputes are subject to Bihar Sharif jurisdiction.",
            ],
            [
                'title' => 'Payment Terms',
                'type' => 'payment',
                'content' => "50% advance is required at the time of admission/booking.\nRemaining balance must be cleared before the certificate is issued or before delivery.\nPayments accepted via cash, UPI, or bank transfer.",
            ],
            [
                'title' => 'Course Terms',
                'type' => 'custom',
                'content' => "Course fee once paid is non-refundable and non-transferable.\nBatch timing is subject to change with prior notice.\nMinimum 80% attendance is required for certificate issuance.",
            ],
            [
                'title' => 'Hardware Terms',
                'type' => 'hardware',
                'content' => "Hardware pricing excludes installation unless explicitly mentioned.\nManufacturer warranty applies as per product terms.\nDelivery timelines depend on stock availability.",
            ],
            [
                'title' => 'Warranty Terms',
                'type' => 'warranty',
                'content' => "Assembled systems carry a 1-year onsite warranty on workmanship.\nIndividual parts are covered as per their manufacturer warranty.\nWarranty does not cover physical or liquid damage.",
            ],
            [
                'title' => 'AMC Terms',
                'type' => 'amc',
                'content' => "AMC covers software issues, virus removal, and general maintenance visits as per the agreed schedule.\nHardware part replacement is billed separately unless included in the plan.",
            ],
        ];

        foreach ($terms as $term) {
            TermsCondition::withoutGlobalScopes()->firstOrCreate(
                ['company_id' => $company->id, 'title' => $term['title']],
                $term + ['company_id' => $company->id, 'status' => true]
            );
        }
    }

    private function seedQuotationTemplate(Company $company): void
    {
        QuotationTemplate::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $company->id, 'name' => 'Rtech Standard'],
            [
                'company_id' => $company->id,
                'layout' => 'modern',
                'config' => [
                    'primary_color' => '#4f46e5',
                    'font' => 'Inter, sans-serif',
                    'show_bank_details' => true,
                    'show_signature' => true,
                    'show_notes' => true,
                ],
                'is_default' => true,
                'status' => true,
            ]
        );
    }

    private function seedCustomers(Company $company): void
    {
        $customers = [
            ['name' => 'Amit Kumar', 'customer_type' => 'individual', 'phone' => '9430011221', 'city' => 'Bihar Sharif', 'state' => 'Bihar'],
            ['name' => 'Priya Singh', 'customer_type' => 'individual', 'phone' => '9430011222', 'city' => 'Bihar Sharif', 'state' => 'Bihar'],
            ['name' => 'Rahul Verma', 'customer_type' => 'individual', 'phone' => '9430011223', 'city' => 'Nalanda', 'state' => 'Bihar'],
            ['name' => 'Sunrise Public School', 'company_name' => 'Sunrise Public School', 'customer_type' => 'business', 'phone' => '9430011224', 'city' => 'Bihar Sharif', 'state' => 'Bihar'],
            ['name' => 'Om Traders', 'company_name' => 'Om Traders', 'customer_type' => 'business', 'phone' => '9430011225', 'city' => 'Bihar Sharif', 'state' => 'Bihar', 'gstin' => '10AACFO1234B1Z5'],
        ];

        foreach ($customers as $data) {
            Customer::withoutGlobalScopes()->firstOrCreate(
                ['company_id' => $company->id, 'name' => $data['name'], 'phone' => $data['phone']],
                $data + ['company_id' => $company->id, 'country' => 'India', 'status' => true]
            );
        }
    }
}
