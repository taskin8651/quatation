<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Customer;
use App\Models\Item;
use App\Models\QuotationTemplate;
use App\Models\User;
use App\Services\QuotationCalculationService;
use App\Services\QuotationNumberService;
use Illuminate\Database\Seeder;

class DemoQuotationSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::where('name', 'Demo IT Solutions')->first();
        $admin = User::where('email', 'admin@demoitsolutions.test')->first();
        $template = QuotationTemplate::withoutGlobalScopes()->where('is_default', true)->first();

        if (! $company || ! $admin) {
            return;
        }

        $customers = Customer::withoutGlobalScopes()->where('company_id', $company->id)->get();
        $websiteItem = Item::withoutGlobalScopes()->where('slug', 'business-website-development')->first();
        $androidItem = Item::withoutGlobalScopes()->where('slug', 'android-app-development')->first();
        $gpsItem = Item::withoutGlobalScopes()->where('slug', 'gps-tracking-device')->first();

        if ($customers->isEmpty() || ! $websiteItem) {
            return;
        }

        $numberService = app(QuotationNumberService::class);
        $calcService = app(QuotationCalculationService::class);

        $plans = [
            ['status' => 'draft', 'daysAgo' => 1, 'items' => [$websiteItem]],
            ['status' => 'sent', 'daysAgo' => 5, 'items' => [$androidItem]],
            ['status' => 'accepted', 'daysAgo' => 12, 'items' => [$websiteItem, $gpsItem]],
            ['status' => 'rejected', 'daysAgo' => 20, 'items' => [$gpsItem]],
        ];

        foreach ($plans as $index => $plan) {
            $customer = $customers[$index % $customers->count()];
            $lineItems = collect($plan['items'])->filter()->map(fn (Item $item) => [
                'item_id' => $item->id,
                'name' => $item->name,
                'description' => $item->short_description,
                'quantity' => 1,
                'unit' => $item->unit,
                'unit_price' => (float) $item->base_price,
                'discount_type' => 'fixed',
                'discount_value' => 0,
                'tax_rate_id' => $item->tax_rate_id,
            ])->values()->all();

            if (empty($lineItems)) {
                continue;
            }

            $calculated = $calcService->recalculate($lineItems, [
                'discount_type' => 'fixed',
                'discount_value' => 0,
                'shipping' => 0,
            ]);

            $quotationDate = now()->subDays($plan['daysAgo']);

            $quotation = $company->quotations()->create([
                'customer_id' => $customer->id,
                'quotation_template_id' => $template?->id,
                'quotation_number' => $numberService->generate($company),
                'quotation_date' => $quotationDate,
                'valid_until' => $quotationDate->copy()->addDays(15),
                'subject' => 'Quotation for '.($plan['items'][0]?->name ?? 'IT Services'),
                'currency' => $company->currency,
                'subtotal' => $calculated['subtotal'],
                'discount_type' => $calculated['discount_type'],
                'discount_value' => $calculated['discount_value'],
                'discount_amount' => $calculated['discount_amount'],
                'tax_total' => $calculated['tax_total'],
                'shipping' => $calculated['shipping'],
                'round_off' => $calculated['round_off'],
                'grand_total' => $calculated['grand_total'],
                'status' => $plan['status'],
                'created_by' => $admin->id,
                'updated_by' => $admin->id,
            ]);

            foreach ($calculated['items'] as $line) {
                $quotation->items()->create($line);
            }

            if ($plan['status'] !== 'draft') {
                $quotation->update(['sent_at' => $quotationDate->copy()->addHour()]);
            }
            if ($plan['status'] === 'accepted') {
                $quotation->update(['accepted_at' => $quotationDate->copy()->addDays(2)]);
            }
            if ($plan['status'] === 'rejected') {
                $quotation->update([
                    'rejected_at' => $quotationDate->copy()->addDays(3),
                    'rejection_reason' => 'Budget constraints for this quarter.',
                ]);
            }
        }
    }
}
