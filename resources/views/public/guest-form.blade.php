<script src="{{ versioned_asset('js/qrcode.js') }}"></script>
<div id="create-quotation">
    <div class="maker-heading">
        <div>
            <h1>Create quotation</h1>
            <p>Edit the example or start fresh. No sign-in required.</p>
        </div>
        <div class="maker-actions">
            <button type="button" class="btn btn-light" id="clear"><i class="bi bi-eraser"></i> Clear sample</button>
            <button type="button" class="btn btn-light" id="expand"><i class="bi bi-arrows-fullscreen"></i> Preview</button>
            <button form="quote" class="btn btn-primary"><i class="bi bi-download"></i> Download PDF</button>
        </div>
    </div>
    <noscript>Enable JavaScript to edit your quotation.</noscript>
    <div class="workspace">
        <form id="quote" enctype="multipart/form-data" method="post" action="{{ route('guest.quotation.download') }}">
            @csrf
            <section>
                <h2><i class="bi bi-palette"></i> PDF theme</h2>
                <div class="theme-options" role="radiogroup" aria-label="PDF theme">
                    @foreach (['gold' => 'Luxury Gold', 'blue' => 'Royal Blue', 'green' => 'Emerald Green', 'white' => 'Minimal White'] as $id => $name)
                        <label>
                            <input type="radio" name="theme" value="{{ $id }}" @checked($id === 'gold')>
                            <span class="theme-{{ $id }}">{{ $name }}</span>
                        </label>
                    @endforeach
                </div>
                <details>
                    <summary>Logo, signature &amp; stamp</summary>
                    <p>Optional PNG or JPG, up to 2 MB each. Only use images you’re authorized to use.</p>
                    @foreach (['logo'=>'Business logo', 'signature'=>'Signature', 'stamp'=>'Business stamp'] as $key => $title)
                        <div class="upload">
                            <label>{{ $title }}<input class="form-control" type="file" name="{{ $key }}" accept="image/png,image/jpeg"></label>
                            <button type="button" data-clear="{{ $key }}" hidden>Remove</button>
                        </div>
                    @endforeach
                    <label class="mt-3"><input type="checkbox" name="watermark" value="1" disabled> Use logo as a watermark</label>
                    <label class="mt-3">Authorized signatory<input class="form-control" name="signatory" maxlength="60" placeholder="Name and role"></label>
                </details>
            </section>
            <section>
                <h2><i class="bi bi-file-earmark-text"></i> Quotation details</h2>
                <div class="fields">
                    <label>Quote no.<input class="form-control" name="number" value="QT-001" maxlength="30" required></label>
                    <label>Issue date<input class="form-control" type="date" name="date" value="{{ now('Asia/Kolkata')->toDateString() }}" required></label>
                    <label>Valid until<input class="form-control" type="date" name="valid_until" value="{{ now('Asia/Kolkata')->addDays(30)->toDateString() }}"></label>
                </div>
                <div class="parties">
                    @foreach (['business' => 'From', 'client' => 'Prepared for'] as $key => $label)
                        <div>
                            <label>{{ $label }}<input class="form-control" name="{{ $key }}" placeholder="{{ $key === 'business' ? 'Your business name' : 'Client name' }}" maxlength="100" required></label>
                            <textarea aria-label="{{ $label }} address and GSTIN" class="form-control" name="{{ $key }}_address" placeholder="Address, GSTIN or contact details (optional)" maxlength="180" rows="2"></textarea>
                        </div>
                    @endforeach
                </div>
            </section>
            <section>
                <h2><i class="bi bi-list-ul"></i> Items &amp; services</h2>
            <div id="items"></div>
            <template id="item">
                <div class="line">
                    <label>Product or service<input class="form-control" name="name" maxlength="120" required></label>
                    <label>Qty<input class="form-control" type="number" name="quantity" min="0.01" max="10000" step="0.01" value="1" required></label>
                    <label>Rate (₹)<input class="form-control" type="number" name="price" min="0" max="10000000" step="0.01" required></label>
                    <label>Tax %<input class="form-control" type="number" name="tax" min="0" max="100" step="0.01" value="0" required></label>
                    <button class="btn remove" type="button" aria-label="Remove item">×</button>
                </div>
            </template>
            <button class="btn add-item mt-3" type="button" id="add">+ Add item</button>
            </section>
            <section>
                <details class="extras">
                    <summary>Bank details &amp; UPI QR</summary>
                    <p>Optional. The QR includes the UPI ID and business name. The payer enters the amount.</p>
                    <label>Bank details<textarea class="form-control" name="bank" maxlength="240" rows="3" placeholder="Account holder, bank, account number and IFSC"></textarea></label>
                    <label class="mt-3">UPI ID<input class="form-control" name="upi" maxlength="80" placeholder="business@bank" pattern="[a-zA-Z0-9._\-]+@[a-zA-Z0-9.\-]+" title="Enter a UPI ID such as business@bank"></label>
                    <p>Check the payment details and scan the QR before sharing.</p>
                </details>
                <details class="extras">
                    <summary>PDF footer contacts</summary>
                    <p>Only enter details you want your client to see.</p>
                    <label>Website<input class="form-control" name="website" maxlength="64" placeholder="example.com"></label>
                    <div class="parties">
                        <label>Business email<input class="form-control" type="email" name="public_email" maxlength="64"></label>
                        <label>Business phone<input class="form-control" type="tel" name="public_phone" maxlength="24"></label>
                    </div>
                </details>
                <label class="w-100">Notes &amp; payment terms<textarea class="form-control" name="notes" placeholder="Optional payment or delivery terms" rows="2" maxlength="500"></textarea></label>
                <div class="summary-row">Subtotal <output id="subtotal"></output></div>
                <div class="summary-row">Tax <output id="tax"></output></div>
                <div class="summary-row grand">Total <output id="total"></output></div>
                <button class="btn btn-primary w-100 mt-3"><i class="bi bi-download"></i> Download PDF</button>
            </section>
        </form>
        <aside id="proof" aria-label="Live quotation preview">
            <div class="proof-bar">
                <strong><span></span> Live preview</strong>
                <button type="button" class="btn" id="zoom"><i class="bi bi-zoom-in"></i> Full size</button>
            </div>
            <div class="paper-scroll">
                <div id="paper">
                    <iframe title="Full quotation preview" id="live-page" srcdoc="{{ view('pdf.guest')->render() }}"></iframe>
                </div>
            </div>
        </aside>
    </div>
    <dialog id="viewer" aria-label="Full size quotation">
        <div class="proof-bar"><strong>Quotation preview</strong><button class="btn btn-light" type="button">Close ×</button></div>
        <div class="viewer-content"></div>
    </dialog>
    <dialog id="details" aria-labelledby="contact-title">
        <form id="contact" method="post">
            <h2 class="h4 fw-bold" id="contact-title">Download quotation</h2>
            <p class="text-secondary">Softlix saves your name, phone number and email when you download. These details won’t appear on the PDF.</p>
            <label class="d-block mb-3">Your name<input class="form-control" name="name" autocomplete="name" maxlength="100" autofocus required></label>
            <label class="d-block mb-3">Phone number<input class="form-control" type="tel" name="phone" autocomplete="tel" pattern="[+]?[0-9]{7,15}" title="Enter 7 to 15 digits, optionally starting with +" required></label>
            <label class="d-block mb-3">Email<input class="form-control" type="email" name="email" autocomplete="email" maxlength="254" required></label>
            <p role="alert" class="text-danger"></p>
            <div class="d-flex justify-content-end gap-2">
                <button class="btn btn-light" type="button">Back</button>
                <button class="btn btn-primary" type="submit">Save &amp; download PDF</button>
            </div>
        </form>
    </dialog>
</div>
