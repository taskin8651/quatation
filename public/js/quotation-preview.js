const quotationPreview = document.getElementById('quotation-preview');

function fitQuotationPreview() {
    const page = quotationPreview.contentDocument.querySelector('.page-frame');
    if (!page || !window.ResizeObserver) {
        return;
    }

    const observer = new ResizeObserver(() => {
        quotationPreview.style.height = Math.ceil(page.getBoundingClientRect().height) + 'px';
    });
    observer.observe(page);
}

if (quotationPreview.contentDocument.querySelector('.page-frame')) {
    fitQuotationPreview();
} else {
    quotationPreview.addEventListener('load', fitQuotationPreview, { once: true });
}
