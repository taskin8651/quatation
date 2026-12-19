const quote = document.querySelector('#quote');
const contact = document.querySelector('#contact');
const dialog = contact.closest('dialog');
const items = document.querySelector('#items');
const add = document.querySelector('#add');
const money = new Intl.NumberFormat('en-IN', { style: 'currency', currency: 'INR' });

const page = document.querySelector('#live-page');
const paper = document.querySelector('#paper');
const viewer = document.querySelector('#viewer');
const clearButton = document.querySelector('#clear');
const decimal = new Intl.NumberFormat('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
const dateFormat = new Intl.DateTimeFormat('en-GB', {day: '2-digit', month: 'short', year: 'numeric'});

const artwork = new Map();
let qrKey = '', qrImage = '';
const imageFields = ['logo', 'signature', 'stamp'];

function updateArtwork(field) {
    const key = field.name;
    const file = field.files[0];
    if (artwork.has(key)) URL.revokeObjectURL(artwork.get(key));
    artwork.delete(key);
    field.setCustomValidity('');
    if (file) {
        if (!['image/jpeg', 'image/png'].includes(file.type) || file.size > 2097152) {
            field.setCustomValidity('Choose a PNG or JPG up to 2 MB.');
            field.reportValidity();
        } else {
            const url = URL.createObjectURL(file);
            artwork.set(key, url);
            const probe = new Image();
            probe.onload = probe.onerror = () => {
                if (field.files[0] !== file) return;
                if (!probe.width || Math.max(probe.width, probe.height) > 3000) {
                    field.setCustomValidity('Choose a valid image up to 3000 × 3000 pixels.');
                    field.reportValidity();
                    artwork.delete(key);
                    URL.revokeObjectURL(url);
                }
                refresh();
            };
            probe.src = url;
        }
    }
    quote.querySelector('[data-clear="' + key + '"]').hidden = !file;
    quote.elements.watermark.disabled = !artwork.has('logo');
    if (quote.elements.watermark.disabled) quote.elements.watermark.checked = false;
}

for (const key of imageFields) {
    quote.querySelector('[data-clear="' + key + '"]').onclick = () => {
        quote.elements[key].value = '';
        updateArtwork(quote.elements[key]);
        edited = true;
        refresh();
    };
}
quote.addEventListener('invalid', event => {
    const group = event.target.closest('details');
    if (group) group.open = true;
}, true);

function paymentImage() {
    const id = quote.elements.upi;
    const business = quote.elements.business.value.trim();
    if (!id.value || !id.validity.valid || !business) return '';
    const uri = 'upi://pay?pa=' + encodeURIComponent(id.value) + '&pn=' + encodeURIComponent(business) + '&cu=INR';
    if (qrKey !== uri) {
        const qr = qrcode(0, 'M');
        qr.addData(uri);
        qr.make();
        const canvas = document.createElement('canvas');
        const size = qr.getModuleCount();
        canvas.width = canvas.height = (size + 8) * 6;
        const ctx = canvas.getContext('2d');
        ctx.fillStyle = 'white';
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        ctx.fillStyle = 'black';
        for (let y = 0; y < size; y++) {
            for (let x = 0; x < size; x++) {
                if (qr.isDark(y, x)) ctx.fillRect((x + 4) * 6, (y + 4) * 6, 6, 6);
            }
        }
        qrImage = canvas.toDataURL();
        qrKey = uri;
    }
    return qrImage;
}

function amountWords(value) {
    const small = 'Zero One Two Three Four Five Six Seven Eight Nine Ten Eleven Twelve Thirteen Fourteen Fifteen Sixteen Seventeen Eighteen Nineteen'.split(' ');
    const tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];
    function spell(n) {
        if (n < 20) return small[n];
        if (n < 100) return tens[Math.floor(n / 10)] + (n % 10 ? ' ' + small[n % 10] : '');
        for (const [unit, label] of [[1e7,'Crore'], [1e5,'Lakh'], [1000,'Thousand'], [100,'Hundred']]) {
            if (n >= unit) return spell(Math.floor(n / unit)) + ' ' + label + (n % unit ? ' ' + spell(n % unit) : '');
        }
    }
    if (!Number.isSafeInteger(value) || value < 0) return '';
    const rupees = Math.floor(value / 100);
    return spell(rupees) + (rupees === 1 ? ' Rupee' : ' Rupees') +
        (value % 100 ? ' and ' + spell(value % 100) + ' Paise' : '') + ' Only';
}

function personalize(doc, total) {
    const fields = quote.elements;
    doc.getElementById('reference').textContent = fields.number.value.trim();
    doc.body.className = fields.theme.value;
    doc.getElementById('words').textContent = amountWords(total);
    for (const key of ['bank', 'upi', 'signatory', 'website', 'public_email', 'public_phone']) {
        doc.getElementById(key).textContent = fields[key].value.trim();
    }
    const qr = paymentImage();
    for (const key of [...imageFields, 'qr', 'mark']) {
        const img = doc.getElementById(key);
        const src = key === 'qr' ? qr : key === 'mark' ? fields.watermark.checked && artwork.get('logo') : artwork.get(key);
        img.hidden = !src;
        if (src && img.src !== src) {
            img.onload = fitPage;
            img.src = src;
        } else if (!src) img.removeAttribute('src');
    }
    const signing = artwork.has('signature') || artwork.has('stamp') || fields.signatory.value.trim();
    const payment = fields.bank.value.trim() || fields.upi.value.trim();
    doc.getElementById('signing').hidden = !signing;
    doc.getElementById('payment').hidden = !payment;
    doc.getElementById('extras').hidden = !payment && !signing;
    doc.getElementById('qrbox').hidden = !qr;
}

function fitPage() {
    const height = Math.max(1123, page.contentDocument.body?.offsetHeight || 0);
    const scale = Math.min(1, paper.clientWidth / 794);
    page.style.height = height + 'px';
    page.style.transform = 'scale(' + scale + ')';
    paper.style.height = Math.ceil(height * scale) + 'px';
}

function preview(lines, totals) {
    const doc = page.contentDocument;
    const rows = doc.getElementById('rows');
    if (!rows) return;
    for (const key of ['business', 'business_address', 'client', 'client_address', 'notes', 'number']) {
        doc.getElementById(key).textContent = quote.elements[key].value.trim();
    }
    for (const key of ['date', 'valid_until']) {
        const date = quote.elements[key].value;
        doc.getElementById(key).textContent = date ? dateFormat.format(new Date(date + 'T00:00:00')) : '—';
    }
    doc.getElementById('terms').hidden = !quote.elements.notes.value.trim();
    rows.replaceChildren();
    for (const line of lines) {
        const row = rows.insertRow();
        for (const value of line) row.insertCell().textContent = value;
        row.cells[0].className = 'desc';
    }
    for (const [key, amount] of Object.entries(totals)) {
        doc.getElementById(key).textContent = '₹' + decimal.format(amount / 100);
    }
    personalize(doc, totals.total);
    fitPage();
}

function refresh() {
    let subtotal = 0, tax = 0;
    const lines = [];
    add.disabled = items.childElementCount >= 30;
    for (const line of items.children) {
        const [name, quantity, price, percent] = line.querySelectorAll('input');
        const base = Math.round(Math.round(quantity.value * 100) * Math.round(price.value * 100) / 100);
        const duty = Math.round(base * Math.round(percent.value * 100) / 10000);
        subtotal += base;
        tax += duty;
        lines.push([name.value.trim(), +quantity.value, decimal.format(price.value), +percent.value + '%', decimal.format((base + duty) / 100)]);
    }
    const totals = {subtotal, tax, total: subtotal + tax};
    for (const [key, amount] of Object.entries(totals)) {
        document.getElementById(key).value = money.format(amount / 100);
    }
    quote.elements.valid_until.min = quote.elements.date.value;
    preview(lines, totals);
}

function addItem(values = []) {
    const line = document.querySelector('#item').content.firstElementChild.cloneNode(true);
    const fields = line.querySelectorAll('input');
    values.forEach((value, index) => fields[index].value = value);
    line.querySelector('button').onclick = () => {
        line.remove();
        if (!items.childElementCount) addItem();
        refresh();
    };
    items.append(line);
}

function start(sample) {
    quote.reset();
    for (const key of imageFields) updateArtwork(quote.elements[key]);
    qrKey = qrImage = '';
    items.replaceChildren();
    if (sample) {
        quote.elements.business.value = 'Northstar Studio';
        quote.elements.business_address.value = '24 Lake Road, Indiranagar\nBengaluru, Karnataka';
        quote.elements.client.value = 'Maple & Co.';
        quote.elements.client_address.value = '18 Park Avenue, Bandra\nMumbai, Maharashtra';
        quote.elements.notes.value = '50% advance to begin work. Balance due on delivery.\nDelivery within 15 working days.';
        addItem(['Website design', 1, 25000, 18]);
        addItem(['Web development', 1, 35000, 18]);
        addItem(['Monthly support', 3, 2000, 18]);
    } else {
        quote.elements.number.value = '';
        quote.elements.valid_until.value = '';
        addItem();
    }
    clearButton.textContent = sample ? 'Clear sample' : 'Load sample';
    clearButton.dataset.sample = String(sample);
    refresh();
}

let edited = false;
clearButton.onclick = () => {
    if (edited && !confirm('Replace your current quotation? Your edits will be lost.')) return;
    start(clearButton.dataset.sample !== 'true');
    edited = false;
    quote.elements.number.focus();
};
add.onclick = () => {
    addItem();
    items.lastElementChild.querySelector('input').focus();
    edited = true;
    refresh();
};
items.addEventListener('click', event => {
    if (event.target.closest('button')) edited = true;
}, true);
quote.oninput = event => {
    if (event.target.type === 'file') updateArtwork(event.target);
    edited = true;
    refresh();
};
page.addEventListener('load', refresh);
new ResizeObserver(fitPage).observe(paper);
start(true);

function openPreview() {
    const copy = page.cloneNode(false);
    copy.removeAttribute('id');
    copy.srcdoc = page.contentDocument.documentElement.outerHTML;
    copy.style.transform = 'none';
    viewer.querySelector('.viewer-content').replaceChildren(copy);
    viewer.showModal();
}
document.querySelector('#zoom').onclick = openPreview;
document.querySelector('#expand').onclick = openPreview;
viewer.querySelector('button').onclick = () => viewer.close();
quote.onsubmit = event => {
    event.preventDefault();
    contact.querySelector('[role=alert]').textContent = '';
    dialog.showModal();
};
contact.querySelector('[type=button]').onclick = () => dialog.close();
contact.onsubmit = async event => {
    event.preventDefault();
    const submit = contact.querySelector('[type=submit]');
    const error = contact.querySelector('[role=alert]');
    error.textContent = '';
    submit.disabled = true;
    try {
        const data = new FormData(quote);
        const qr = paymentImage();
        if (qr) {
            const bytes = Uint8Array.from(atob(qr.split(',')[1]), c => c.charCodeAt(0));
            data.set('qr', new Blob([bytes], {type: 'image/png'}), 'upi.png');
        }
        // Keep the repeated line fields grouped by their current order.
        for (const field of items.querySelectorAll('input')) data.delete(field.name);
        Array.from(items.children).forEach((line, index) => {
            for (const field of line.querySelectorAll('input')) {
                data.append('items[' + index + '][' + field.name + ']', field.value);
            }
        });
        for (const [key, value] of new FormData(contact)) data.set(key, value);
        const response = await fetch(quote.action, {
            method: 'POST', body: data, headers: { Accept: 'application/json' }
        });
        if (response.status === 422) {
            error.textContent = (await response.json()).message;
            return;
        }
        if (response.status === 429) {
            error.textContent = 'Too many downloads. Please try again in a minute.';
            return;
        }
        if (!response.ok || !response.headers.get('content-type')?.includes('application/pdf')) {
            throw new Error('Download failed');
        }
        const link = document.createElement('a');
        link.href = URL.createObjectURL(await response.blob());
        link.download = 'quotation.pdf';
        link.click();
        setTimeout(() => URL.revokeObjectURL(link.href), 60000);
        dialog.close();
    } catch {
        error.textContent = 'Could not download your PDF. Please try again.';
    } finally {
        submit.disabled = false;
    }
};
