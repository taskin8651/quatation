<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class GuestQuotationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);
        (require database_path('migrations/2026_12_19_000001_create_guest_quotation_contacts_table.php'))->up();
    }

    public function test_only_super_admin_can_view_and_search_guest_contacts(): void
    {
        $url = route('admin.guest-contacts.index');
        (require database_path('migrations/2026_08_19_150034_create_permission_tables.php'))->up();
        $this->get($url)->assertRedirect(route('login'));
        $user = new User(['name' => 'Admin', 'company_id' => 1]);
        $this->actingAs($user)->get($url)->assertForbidden();

        DB::table('guest_quotation_contacts')->insert([
            ['name' => 'Guest One', 'email' => 'one@example.org', 'phone' => '9876543210'],
            ['name' => 'Guest Two', 'email' => 'two@example.org', 'phone' => '9123456789'],
        ]);
        $admin = new User(['name' => 'Site Admin']);
        $admin->is_super_admin = true;
        $this->actingAs($admin)->get($url)->assertOk()->assertSee('Guest Contacts')
            ->assertSee('Guest One')->assertSee('two@example.org')->assertSee('9876543210');
        $this->get($url.'?search=91234')->assertOk()->assertSee('Guest Two')->assertDontSee('Guest One');
    }

    public function test_guest_can_build_and_download_without_saving_the_quote(): void
    {
        $this->get('/')->assertOk()
            ->assertSeeInOrder(['<form id="quote"', 'Download PDF', '<dialog', 'id="home-title"'], false)
            ->assertSee(route('guest.quotation.download'));
        $this->get(route('guest.quotation'))->assertOk()->assertSee('Download PDF')
            ->assertSee('Clear sample')->assertSee('Full quotation preview')->assertSee('Live preview');
        $this->assertDatabaseCount('guest_quotation_contacts', 0);

        $contact = ['name' => 'Test User', 'email' => 'user@example.org', 'phone' => '+919876543210'];
        $quote = [
            'business' => 'Test Supplier', 'client' => 'Client',
            'number' => 'Q-01', 'date' => '2026-12-19',
            'items' => [
                ['name' => 'Setup', 'quantity' => '1.5', 'price' => '100', 'tax' => '18'],
                ['name' => 'Support', 'quantity' => '2', 'price' => '75', 'tax' => '0'],
            ],
        ];
        $url = route('guest.quotation.download');
        $this->postJson($url, $quote)->assertUnprocessable()->assertJsonValidationErrors(['name', 'email', 'phone']);
        $this->postJson($url, ['phone' => 'bad', 'email' => 'bad'] + $contact + $quote)
            ->assertUnprocessable()->assertJsonValidationErrors(['phone', 'email']);
        $this->postJson($url, $contact)->assertUnprocessable()->assertJsonValidationErrors(['items']);
        $this->assertDatabaseCount('guest_quotation_contacts', 0);

        foreach ([1, 2] as $attempt) {
            $response = $this->postJson($url, $contact + $quote)->assertOk()->assertDownload('quotation.pdf');
            $this->assertStringStartsWith('%PDF-', $response->getContent());
        }
        $this->assertDatabaseCount('guest_quotation_contacts', 1);
        $this->assertDatabaseHas('guest_quotation_contacts', $contact);
        $this->assertGuest();
    }

    public function test_guest_artwork_and_payment_details_are_optional_and_validated(): void
    {
        $url = route('guest.quotation.download');
        $this->postJson($url, ['theme' => 'unknown', 'logo' => 'not-an-image', 'upi' => 'bad'])
            ->assertUnprocessable()->assertJsonValidationErrors(['theme', 'logo', 'upi', 'qr']);

        $image = fn () => \Illuminate\Http\UploadedFile::fake()->image('sample.png', 120, 120);
        $this->post($url, [
            'name' => 'Private Name', 'email' => 'private@example.org', 'phone' => '9876543210',
            'business' => 'Studio', 'client' => 'Buyer', 'number' => 'Q-21', 'date' => '2026-12-19',
            'logo' => $image(), 'watermark' => '1', 'signature' => $image(), 'stamp' => $image(),
            'signatory' => 'Public Name', 'public_email' => 'public@example.org',
            'bank' => 'Demo account', 'theme' => 'green', 'upi' => 'demo@example', 'qr' => $image(),
            'items' => [['name' => 'Service', 'quantity' => '10000', 'price' => '10000000', 'tax' => '18']],
        ])->assertOk()->assertDownload('quotation.pdf');
        $this->assertDatabaseCount('guest_quotation_contacts', 1);
        $this->assertDatabaseHas('guest_quotation_contacts', ['name' => 'Private Name', 'email' => 'private@example.org']);
        $this->assertGuest();
    }
}
