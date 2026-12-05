<?php

namespace Tests\Feature;

use Tests\TestCase;

class LandingPageTest extends TestCase
{
    public function test_guests_can_open_the_landing_page_and_sample(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<title>IT Quotation Software for IT Companies | Softlix</title>', false)
            ->assertSee('IT Quotation Software for Services and Hardware')
            ->assertSee('Create branded quotations for IT services, hardware and packages. Send quotes to clients and track their status with Softlix IT Quotation Manager.')
            ->assertSee('<link rel="canonical" href="https://quotation.softlix.in/">', false)
            ->assertSee('href="'.route('register').'"', false)
            ->assertSee('href="#sample-quotation"', false)
            ->assertSee('id="sample-quotation"', false)
            ->assertSee('href="'.route('home.sample-pdf').'"', false)
            ->assertSee('class=&quot;grand-total-bar&quot;', false)
            ->assertSee('DEMO-QT-001');
    }

    public function test_guests_can_open_the_fictional_sample_pdf(): void
    {
        $response = $this->get(route('home.sample-pdf'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf')
            ->assertHeader('X-Robots-Tag', 'noindex');

        $this->assertStringStartsWith('%PDF-', $response->getContent());
        $this->assertStringContainsString('DEMO-QT-001.pdf', $response->headers->get('Content-Disposition'));
    }

    public function test_login_page_is_noindex(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex">', false);
    }

    public function test_guests_are_redirected_to_login_for_the_dashboard_and_customer_quotations(): void
    {
        $this->get('/admin/dashboard')->assertRedirect(route('login'));
        $this->get('/admin/quotations')->assertRedirect(route('login'));
        $this->get('/quotation/view/test-token')->assertRedirect(route('login'));
        $this->get('/quotation/view/test-token/pdf')->assertRedirect(route('login'));
        $this->post('/quotation/view/test-token/accept')->assertRedirect(route('login'));
        $this->post('/quotation/view/test-token/reject')->assertRedirect(route('login'));
    }
}
