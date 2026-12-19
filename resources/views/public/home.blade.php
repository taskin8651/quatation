<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>IT Quotation Software for IT Companies | Softlix</title>
    <meta name="description" content="Create branded quotations for IT services, hardware and packages. Send quotes to clients and track their status with Softlix IT Quotation Manager.">
    <link rel="canonical" href="https://quotation.softlix.in/">
    <link rel="stylesheet" href="{{ versioned_asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ versioned_asset('css/landing.css') }}">
    <script src="{{ versioned_asset('js/quotation-preview.js') }}" defer></script>
    <link rel="stylesheet" href="{{ versioned_asset('css/guest-quotation.css') }}">
    <script defer src="{{ versioned_asset('js/guest-quotation.js') }}"></script>
</head>
<body class="landing">
    @php
        $accountUrl = auth()->check() ? route('admin.dashboard') : route('login');
        $accountLabel = auth()->check() ? 'Dashboard' : 'Sign in';
        $canRegister = auth()->guest() && Route::has('register');
        $startUrl = $canRegister ? route('register') : $accountUrl;
        $startLabel = $canRegister ? 'Create an account' : $accountLabel;

        $features = [
            ['collection', 'Customer and item catalog', 'Save customer details, hardware, services and packages. Reuse them when you create the next quote.'],
            ['file-earmark-text', 'Branded quotations', 'Use your logo and quotation templates. Add item prices, applicable taxes, discounts and payment terms.'],
            ['envelope', 'Email and PDF sharing', 'Send the quotation from your workspace with a custom email message and a PDF attachment. Download or print a copy when needed.'],
            ['clock-history', 'Status and follow-ups', 'See which quotes are drafts, sent, viewed, accepted or rejected. Schedule follow-ups for quotes that need attention.'],
            ['receipt', 'Orders, invoices and receipts', 'Convert a quotation into a sales order or invoice. Record payments and generate receipts from the same workspace.'],
            ['bar-chart', 'Reports and team access', 'Review quotation and sales reports. Use roles and permissions to control what each team member can access.'],
        ];

    @endphp

    <a class="visually-hidden-focusable landing-skip" href="#main-content">Skip to content</a>

    <header class="landing-header">
        <div class="container landing-header-inner">
            <a class="landing-brand" href="{{ route('home') }}">
                <span class="landing-brand-mark" aria-hidden="true">Q</span>
                <span>Softlix<small>IT Quotation Manager</small></span>
            </a>

            <nav class="landing-nav" aria-label="Main navigation">
                <a href="#features">Features</a>
                <a href="#workflow">How it works</a>
                <a href="#sample-quotation">Sample quote</a>
            </nav>

            <a href="{{ $accountUrl }}" class="landing-button landing-button-nav">
                {{ $accountLabel }} <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
            </a>
        </div>
    </header>

    <main id="main-content" tabindex="-1">
        <div class="guest-editor">
            @include('public.guest-form')
        </div>

        <section class="landing-hero" aria-labelledby="home-title">
            <div class="container landing-hero-inner">
                <div>
                    <h2 id="home-title">IT Quotation Software for Services and Hardware</h2>
                    <p class="landing-hero-copy">Build a price quote for your client, put your company logo on it and send it as a PDF. See which quotes are still open and turn accepted work into an invoice.</p>
                    <div class="landing-actions">
                        <a href="{{ $startUrl }}" class="landing-button landing-button-primary">
                            {{ $startLabel }} <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </a>
                        <a href="#sample-quotation" class="landing-button landing-button-ghost">
                            <i class="bi bi-file-earmark-text" aria-hidden="true"></i> View sample quotation
                        </a>
                    </div>
                </div>

                <div class="landing-preview">
                    <div class="landing-preview-top">
                        <span class="landing-icon" aria-hidden="true"><i class="bi bi-file-earmark-text"></i></span>
                        <div>
                            <p class="landing-preview-title">{{ $sampleQuotation->subject }}</p>
                            <p class="landing-preview-meta">Quotation summary · {{ $sampleQuotation->quotation_number }}</p>
                        </div>
                        <span class="landing-status"><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Accepted</span>
                    </div>
                    <ul class="landing-preview-items">
                        @foreach ($sampleQuotation->items as $item)
                            <li><span>{{ $item->name }}<small>{{ $item->description }}</small></span><strong>₹{{ number_format($item->total, 2) }}</strong></li>
                        @endforeach
                    </ul>
                    <div class="landing-preview-total">
                        <span>Total including GST</span>
                        <strong>₹{{ number_format($sampleQuotation->grand_total, 2) }}</strong>
                    </div>
                </div>
            </div>
        </section>

        <section id="workflow" class="landing-section" aria-labelledby="workflow-title">
            <div class="container">
                <div class="landing-section-heading">
                    <h2 id="workflow-title">Create <span>→</span> Send <span>→</span> Track</h2>
                    <p>Follow a quote from the first draft to the client’s decision.</p>
                </div>
                <ol class="landing-workflow">
                    <li>
                        <span class="landing-icon" aria-hidden="true"><i class="bi bi-pencil-square"></i></span>
                        <h3>Create the quotation</h3>
                        <p>Choose a customer, add hardware and services, and review prices, taxes and discounts before saving your draft.</p>
                    </li>
                    <li>
                        <span class="landing-icon" aria-hidden="true"><i class="bi bi-send"></i></span>
                        <h3>Send it to your client</h3>
                        <p>Email a branded PDF with your message or download it to share through your usual channel.</p>
                    </li>
                    <li>
                        <span class="landing-icon" aria-hidden="true"><i class="bi bi-check2-square"></i></span>
                        <h3>Track the response</h3>
                        <p>Check the quote’s status, log the client’s decision and schedule a follow-up if they need more time.</p>
                    </li>
                </ol>
            </div>
        </section>

        <section id="features" class="landing-section landing-section-tinted" aria-labelledby="features-title">
            <div class="container">
                <div class="landing-section-heading">
                    <h2 id="features-title">Quoting and billing in one workspace</h2>
                    <p>Manage what you sell, keep track of client conversations and carry accepted quotes through to payment.</p>
                </div>
                <div class="landing-feature-grid">
                    @foreach ($features as [$icon, $title, $description])
                        <div class="landing-feature">
                            <span class="landing-icon" aria-hidden="true"><i class="bi bi-{{ $icon }}"></i></span>
                            <h3>{{ $title }}</h3>
                            <p>{{ $description }}</p>
                        </div>
                    @endforeach
                </div>
                <div class="landing-use-cases">
                    <h3>What can you quote?</h3>
                    <ul>
                        <li><strong>IT services</strong><span>Setup visits, migrations and technical support</span></li>
                        <li><strong>Hardware</strong><span>Laptops, network equipment and accessories</span></li>
                        <li><strong>Packages</strong><span>Annual maintenance, hosting and support plans</span></li>
                    </ul>
                </div>
            </div>
        </section>

        <section id="sample-quotation" tabindex="-1" class="landing-section" aria-labelledby="sample-title">
            <div class="container landing-sample-layout">
                <div class="landing-section-heading">
                    <h2 id="sample-title">Sample quotation</h2>
                    <p>Preview the same quotation layout Softlix exports as a PDF. This example uses fictional companies and prices.</p>
                    <ul class="landing-checks">
                        <li><i class="bi bi-check2" aria-hidden="true"></i> Company details, customer and validity</li>
                        <li><i class="bi bi-check2" aria-hidden="true"></i> Quantities, unit prices and taxes</li>
                        <li><i class="bi bi-check2" aria-hidden="true"></i> Payment terms and grand total</li>
                    </ul>
                    <a class="landing-button landing-sample-button" href="{{ route('home.sample-pdf') }}">
                        <i class="bi bi-file-earmark-pdf" aria-hidden="true"></i> Open sample PDF
                    </a>
                </div>
                <div>
                    <p class="landing-preview-help" id="sample-preview-help">Scroll sideways to see all columns at PDF width.</p>
                    <div class="landing-document-scroll" role="region" aria-label="Sample quotation preview" aria-describedby="sample-preview-help" tabindex="0">
                        <iframe class="landing-document-preview" id="quotation-preview" title="Sample quotation {{ $sampleQuotation->quotation_number }}"
                                loading="lazy" srcdoc="{{ view('pdf.quotation', ['quotation' => $sampleQuotation])->render() }}"></iframe>
                    </div>
                </div>
            </div>
        </section>

        <section id="faq" class="landing-section landing-section-tinted" aria-labelledby="faq-title">
            <div class="container landing-faq-layout">
                <div class="landing-section-heading">
                    <h2 id="faq-title">Common questions</h2>
                </div>
                <div class="landing-faq">
                    <details>
                        <summary>Who is Softlix IT Quotation Manager for? <i class="bi bi-chevron-down" aria-hidden="true"></i></summary>
                        <p>It’s for IT service providers, hardware resellers and teams that sell support or maintenance packages. You can put all three on the same quotation.</p>
                    </details>
                    <details>
                        <summary>Can I use my own company branding? <i class="bi bi-chevron-down" aria-hidden="true"></i></summary>
                        <p>Yes. PDFs can display your company name and logo. Quotation templates and saved terms help you keep documents consistent.</p>
                    </details>
                    <details>
                        <summary>Can my clients open the PDF without an account? <i class="bi bi-chevron-down" aria-hidden="true"></i></summary>
                        <p>Yes. Clients can open the PDF attachment from their email. The link to view and respond inside Softlix requires sign-in and access to that company’s quotation.</p>
                    </details>
                    <details>
                        <summary>What happens after a quote is accepted? <i class="bi bi-chevron-down" aria-hidden="true"></i></summary>
                        <p>You can create a sales order or an invoice from the quotation. After the client pays, record the payment and generate a receipt.</p>
                    </details>
                </div>
            </div>
        </section>

        <section class="landing-section landing-final" aria-labelledby="start-title">
            <div class="container landing-final-inner">
                <div>
                    <h2 id="start-title">Ready to create your first quote?</h2>
                    <p>Add a customer and the items they need. Softlix builds the quotation ready for you to review and send.</p>
                </div>
                <a href="#create-quotation" class="landing-button landing-button-primary">
                    Create quotation <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </section>
    </main>

    <footer class="landing-footer">
        <div class="container landing-footer-inner">
            <a class="landing-brand" href="{{ route('home') }}">
                <span class="landing-brand-mark" aria-hidden="true">Q</span>
                <span>Softlix<small>IT Quotation Manager</small></span>
            </a>
            <nav aria-label="Footer navigation">
                <a href="#faq">Common questions</a>
                <a href="{{ $accountUrl }}">{{ $accountLabel }}</a>
            </nav>
        </div>
    </footer>
</body>
</html>
