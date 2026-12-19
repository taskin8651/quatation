<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CompanyAssetController;
use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\CustomFieldController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExpenseCategoryController;
use App\Http\Controllers\Admin\ExpenseController;
use App\Http\Controllers\Admin\FollowUpController;
use App\Http\Controllers\Admin\GuestContactController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\InvoicePdfController;
use App\Http\Controllers\Admin\ItemController;
use App\Http\Controllers\Admin\ModuleController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\PosController;
use App\Http\Controllers\Admin\QuotationController;
use App\Http\Controllers\Admin\QuotationPdfController;
use App\Http\Controllers\Admin\QuotationTemplateController;
use App\Http\Controllers\Admin\ReceiptController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SalesOrderController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\TaxRateController;
use App\Http\Controllers\Admin\TermsConditionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\GuestQuotationController;
use App\Http\Controllers\PublicQuotationController;
use Illuminate\Support\Facades\Route;

Route::get('/', LandingPageController::class)->name('home');
Route::view('/quotation/create', 'public.create-quotation')->name('guest.quotation');
Route::post('/quotation/download', GuestQuotationController::class)
    ->middleware('throttle:10,1')->name('guest.quotation.download');
Route::get('/sample-quotation/pdf', [LandingPageController::class, 'samplePdf'])->name('home.sample-pdf');

// Customer quotation links require sign-in and are rate limited.
Route::middleware(['auth', 'throttle:60,1'])->prefix('quotation')->as('public.quotations.')->group(function () {
    Route::get('view/{token}', [PublicQuotationController::class, 'show'])->name('show');
    Route::post('view/{token}/accept', [PublicQuotationController::class, 'accept'])->name('accept');
    Route::post('view/{token}/reject', [PublicQuotationController::class, 'reject'])->name('reject');
    Route::get('view/{token}/pdf', [PublicQuotationController::class, 'pdf'])->name('pdf');
});

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('register', [RegisterController::class, 'showRegister'])->name('register');
    Route::post('register', [RegisterController::class, 'register'])->middleware('throttle:5,1')->name('register.attempt');
    Route::get('forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('reset-password', [AuthController::class, 'resetPassword'])->name('password.store');
});

Route::post('logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'permissions.team'])->prefix('admin')->as('admin.')->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');
    Route::get('guest-contacts', GuestContactController::class)->name('guest-contacts.index');

    Route::get('assets/companies/{company}/{asset}', [CompanyAssetController::class, 'company'])
        ->whereIn('asset', ['logo', 'signature', 'favicon'])->name('assets.company');
    Route::get('assets/categories/{category}', [CompanyAssetController::class, 'category'])->name('assets.category');
    Route::get('assets/items/{item}', [CompanyAssetController::class, 'item'])->name('assets.item');

    // Point of Sale
    Route::get('pos', [PosController::class, 'index'])->middleware('permission:pos.create')->name('pos.index');
    Route::post('pos/calculate', [PosController::class, 'calculate'])->middleware('permission:pos.create')->name('pos.calculate');
    Route::post('pos', [PosController::class, 'store'])->middleware('permission:pos.create')->name('pos.store');

    // Companies
    Route::get('companies', [CompanyController::class, 'index'])->middleware('permission:company.view')->name('companies.index');
    Route::get('companies/create', [CompanyController::class, 'create'])->middleware('permission:company.create')->name('companies.create');
    Route::post('companies', [CompanyController::class, 'store'])->middleware('permission:company.create')->name('companies.store');
    Route::get('companies/{company}/edit', [CompanyController::class, 'edit'])->middleware('permission:company.edit')->name('companies.edit');
    Route::put('companies/{company}', [CompanyController::class, 'update'])->middleware('permission:company.edit')->name('companies.update');
    Route::patch('companies/{company}/toggle-status', [CompanyController::class, 'toggleStatus'])->middleware('permission:company.edit')->name('companies.toggle-status');
    Route::delete('companies/{company}', [CompanyController::class, 'destroy'])->middleware('permission:company.delete')->name('companies.destroy');
    Route::post('companies/{company}/smtp-test', [CompanyController::class, 'sendTestEmail'])->middleware('permission:company.edit')->name('companies.smtp-test');

    // Customers
    Route::get('customers', [CustomerController::class, 'index'])->middleware('permission:customer.view')->name('customers.index');
    Route::get('customers/create', [CustomerController::class, 'create'])->middleware('permission:customer.create')->name('customers.create');
    Route::post('customers', [CustomerController::class, 'store'])->middleware('permission:customer.create')->name('customers.store');
    Route::get('customers/{customer}', [CustomerController::class, 'show'])->middleware('permission:customer.view')->name('customers.show');
    Route::get('customers/{customer}/edit', [CustomerController::class, 'edit'])->middleware('permission:customer.edit')->name('customers.edit');
    Route::put('customers/{customer}', [CustomerController::class, 'update'])->middleware('permission:customer.edit')->name('customers.update');
    Route::delete('customers/{customer}', [CustomerController::class, 'destroy'])->middleware('permission:customer.delete')->name('customers.destroy');

    // Categories
    Route::get('categories', [CategoryController::class, 'index'])->middleware('permission:category.view')->name('categories.index');
    Route::get('categories/create', [CategoryController::class, 'create'])->middleware('permission:category.create')->name('categories.create');
    Route::post('categories', [CategoryController::class, 'store'])->middleware('permission:category.create')->name('categories.store');
    Route::get('categories/{category}/edit', [CategoryController::class, 'edit'])->middleware('permission:category.edit')->name('categories.edit');
    Route::put('categories/{category}', [CategoryController::class, 'update'])->middleware('permission:category.edit')->name('categories.update');
    Route::delete('categories/{category}', [CategoryController::class, 'destroy'])->middleware('permission:category.delete')->name('categories.destroy');

    // Modules
    Route::get('modules', [ModuleController::class, 'index'])->middleware('permission:module.view')->name('modules.index');
    Route::get('modules/create', [ModuleController::class, 'create'])->middleware('permission:module.create')->name('modules.create');
    Route::post('modules', [ModuleController::class, 'store'])->middleware('permission:module.create')->name('modules.store');
    Route::get('modules/{module}/edit', [ModuleController::class, 'edit'])->middleware('permission:module.edit')->name('modules.edit');
    Route::put('modules/{module}', [ModuleController::class, 'update'])->middleware('permission:module.edit')->name('modules.update');
    Route::delete('modules/{module}', [ModuleController::class, 'destroy'])->middleware('permission:module.delete')->name('modules.destroy');

    // Items (Products & Services)
    Route::get('items', [ItemController::class, 'index'])->middleware('permission:item.view')->name('items.index');
    Route::get('items/create', [ItemController::class, 'create'])->middleware('permission:item.create')->name('items.create');
    Route::post('items', [ItemController::class, 'store'])->middleware('permission:item.create')->name('items.store');
    Route::get('items/{item}/edit', [ItemController::class, 'edit'])->middleware('permission:item.edit')->name('items.edit');
    Route::put('items/{item}', [ItemController::class, 'update'])->middleware('permission:item.edit')->name('items.update');
    Route::delete('items/{item}', [ItemController::class, 'destroy'])->middleware('permission:item.delete')->name('items.destroy');
    Route::get('items/{item}/details', [ItemController::class, 'details'])->middleware('permission:item.view')->name('items.details');

    // Custom Fields
    Route::get('custom-fields', [CustomFieldController::class, 'index'])->middleware('permission:customfield.view')->name('custom-fields.index');
    Route::get('custom-fields/create', [CustomFieldController::class, 'create'])->middleware('permission:customfield.create')->name('custom-fields.create');
    Route::post('custom-fields', [CustomFieldController::class, 'store'])->middleware('permission:customfield.create')->name('custom-fields.store');
    Route::get('custom-fields/{customField}/edit', [CustomFieldController::class, 'edit'])->middleware('permission:customfield.edit')->name('custom-fields.edit');
    Route::put('custom-fields/{customField}', [CustomFieldController::class, 'update'])->middleware('permission:customfield.edit')->name('custom-fields.update');
    Route::delete('custom-fields/{customField}', [CustomFieldController::class, 'destroy'])->middleware('permission:customfield.delete')->name('custom-fields.destroy');

    // Tax Rates
    Route::get('tax-rates', [TaxRateController::class, 'index'])->middleware('permission:taxrate.view')->name('tax-rates.index');
    Route::get('tax-rates/create', [TaxRateController::class, 'create'])->middleware('permission:taxrate.create')->name('tax-rates.create');
    Route::post('tax-rates', [TaxRateController::class, 'store'])->middleware('permission:taxrate.create')->name('tax-rates.store');
    Route::get('tax-rates/{taxRate}/edit', [TaxRateController::class, 'edit'])->middleware('permission:taxrate.edit')->name('tax-rates.edit');
    Route::put('tax-rates/{taxRate}', [TaxRateController::class, 'update'])->middleware('permission:taxrate.edit')->name('tax-rates.update');
    Route::delete('tax-rates/{taxRate}', [TaxRateController::class, 'destroy'])->middleware('permission:taxrate.delete')->name('tax-rates.destroy');

    // Quotation Templates
    Route::get('quotation-templates', [QuotationTemplateController::class, 'index'])->middleware('permission:quotationtemplate.view')->name('quotation-templates.index');
    Route::get('quotation-templates/create', [QuotationTemplateController::class, 'create'])->middleware('permission:quotationtemplate.create')->name('quotation-templates.create');
    Route::post('quotation-templates', [QuotationTemplateController::class, 'store'])->middleware('permission:quotationtemplate.create')->name('quotation-templates.store');
    Route::get('quotation-templates/{quotationTemplate}/edit', [QuotationTemplateController::class, 'edit'])->middleware('permission:quotationtemplate.edit')->name('quotation-templates.edit');
    Route::put('quotation-templates/{quotationTemplate}', [QuotationTemplateController::class, 'update'])->middleware('permission:quotationtemplate.edit')->name('quotation-templates.update');
    Route::delete('quotation-templates/{quotationTemplate}', [QuotationTemplateController::class, 'destroy'])->middleware('permission:quotationtemplate.delete')->name('quotation-templates.destroy');

    // Terms & Conditions
    Route::get('terms-conditions', [TermsConditionController::class, 'index'])->middleware('permission:termscondition.view')->name('terms-conditions.index');
    Route::get('terms-conditions/create', [TermsConditionController::class, 'create'])->middleware('permission:termscondition.create')->name('terms-conditions.create');
    Route::post('terms-conditions', [TermsConditionController::class, 'store'])->middleware('permission:termscondition.create')->name('terms-conditions.store');
    Route::get('terms-conditions/{termsCondition}/edit', [TermsConditionController::class, 'edit'])->middleware('permission:termscondition.edit')->name('terms-conditions.edit');
    Route::put('terms-conditions/{termsCondition}', [TermsConditionController::class, 'update'])->middleware('permission:termscondition.edit')->name('terms-conditions.update');
    Route::delete('terms-conditions/{termsCondition}', [TermsConditionController::class, 'destroy'])->middleware('permission:termscondition.delete')->name('terms-conditions.destroy');

    // Quotations
    Route::get('quotations', [QuotationController::class, 'index'])->middleware('permission:quotation.view')->name('quotations.index');
    Route::get('quotations/create', [QuotationController::class, 'create'])->middleware('permission:quotation.create')->name('quotations.create');
    Route::post('quotations', [QuotationController::class, 'store'])->middleware('permission:quotation.create')->name('quotations.store');
    Route::post('quotations/calculate', [QuotationController::class, 'calculate'])->middleware('permission:quotation.create')->name('quotations.calculate');
    Route::get('quotations/{quotation}', [QuotationController::class, 'show'])->middleware('permission:quotation.view')->name('quotations.show');
    Route::get('quotations/{quotation}/edit', [QuotationController::class, 'edit'])->middleware('permission:quotation.edit')->name('quotations.edit');
    Route::put('quotations/{quotation}', [QuotationController::class, 'update'])->middleware('permission:quotation.edit')->name('quotations.update');
    Route::delete('quotations/{quotation}', [QuotationController::class, 'destroy'])->middleware('permission:quotation.delete')->name('quotations.destroy');
    Route::post('quotations/{quotation}/duplicate', [QuotationController::class, 'duplicate'])->middleware('permission:quotation.create')->name('quotations.duplicate');
    Route::post('quotations/{quotation}/send-email', [QuotationController::class, 'sendEmail'])->middleware('permission:quotation.send')->name('quotations.send-email');
    Route::patch('quotations/{quotation}/status', [QuotationController::class, 'updateStatus'])->middleware('permission:quotation.send')->name('quotations.status');
    Route::get('quotations/{quotation}/pdf', [QuotationPdfController::class, 'download'])->middleware('permission:quotation.download')->name('quotations.pdf');
    Route::get('quotations/{quotation}/print', [QuotationPdfController::class, 'print'])->middleware('permission:quotation.view')->name('quotations.print');

    // Settings
    Route::get('settings', [SettingsController::class, 'edit'])->middleware('permission:settings.view')->name('settings.edit');
    Route::put('settings', [SettingsController::class, 'update'])->middleware('permission:settings.edit')->name('settings.update');

    // Users
    Route::get('users', [UserController::class, 'index'])->middleware('permission:user.view')->name('users.index');
    Route::get('users/create', [UserController::class, 'create'])->middleware('permission:user.create')->name('users.create');
    Route::post('users', [UserController::class, 'store'])->middleware('permission:user.create')->name('users.store');
    Route::get('users/{user}/edit', [UserController::class, 'edit'])->middleware('permission:user.edit')->name('users.edit');
    Route::put('users/{user}', [UserController::class, 'update'])->middleware('permission:user.edit')->name('users.update');
    Route::delete('users/{user}', [UserController::class, 'destroy'])->middleware('permission:user.delete')->name('users.destroy');

    // Roles & Permissions
    Route::get('roles', [RoleController::class, 'index'])->middleware('permission:role.view')->name('roles.index');
    Route::get('roles/create', [RoleController::class, 'create'])->middleware('permission:role.create')->name('roles.create');
    Route::post('roles', [RoleController::class, 'store'])->middleware('permission:role.create')->name('roles.store');
    Route::get('roles/{role}/edit', [RoleController::class, 'edit'])->middleware('permission:role.edit')->name('roles.edit');
    Route::put('roles/{role}', [RoleController::class, 'update'])->middleware('permission:role.edit')->name('roles.update');
    Route::delete('roles/{role}', [RoleController::class, 'destroy'])->middleware('permission:role.delete')->name('roles.destroy');
    Route::get('permissions', [PermissionController::class, 'index'])->middleware('permission:role.view')->name('permissions.index');

    // Activity Logs
    Route::get('activity-logs', [ActivityLogController::class, 'index'])->middleware('permission:activity-log.view')->name('activity-logs.index');

    // Reports
    Route::get('reports', [ReportController::class, 'index'])->middleware('permission:report.view')->name('reports.index');
    Route::get('reports/quotations', [ReportController::class, 'quotations'])->middleware('permission:report.view')->name('reports.quotations');
    Route::get('reports/sales', [ReportController::class, 'sales'])->middleware('permission:report.view')->name('reports.sales');
    Route::get('reports/customers', [ReportController::class, 'customers'])->middleware('permission:report.view')->name('reports.customers');
    Route::get('reports/services', [ReportController::class, 'services'])->middleware('permission:report.view')->name('reports.services');
    Route::get('reports/tax', [ReportController::class, 'tax'])->middleware('permission:report.view')->name('reports.tax');

    // Follow-ups
    Route::get('follow-ups', [FollowUpController::class, 'index'])->middleware('permission:followup.view')->name('follow-ups.index');
    Route::get('follow-ups/create', [FollowUpController::class, 'create'])->middleware('permission:followup.create')->name('follow-ups.create');
    Route::post('follow-ups', [FollowUpController::class, 'store'])->middleware('permission:followup.create')->name('follow-ups.store');
    Route::get('follow-ups/{followUp}/edit', [FollowUpController::class, 'edit'])->middleware('permission:followup.edit')->name('follow-ups.edit');
    Route::put('follow-ups/{followUp}', [FollowUpController::class, 'update'])->middleware('permission:followup.edit')->name('follow-ups.update');
    Route::delete('follow-ups/{followUp}', [FollowUpController::class, 'destroy'])->middleware('permission:followup.delete')->name('follow-ups.destroy');

    // Sales Orders
    Route::get('sales-orders', [SalesOrderController::class, 'index'])->middleware('permission:salesorder.view')->name('sales-orders.index');
    Route::get('sales-orders/{salesOrder}', [SalesOrderController::class, 'show'])->middleware('permission:salesorder.view')->name('sales-orders.show');
    Route::patch('sales-orders/{salesOrder}/status', [SalesOrderController::class, 'updateStatus'])->middleware('permission:salesorder.edit')->name('sales-orders.status');
    Route::delete('sales-orders/{salesOrder}', [SalesOrderController::class, 'destroy'])->middleware('permission:salesorder.delete')->name('sales-orders.destroy');
    Route::post('quotations/{quotation}/create-sales-order', [SalesOrderController::class, 'createFromQuotation'])->middleware('permission:salesorder.create')->name('quotations.create-sales-order');

    // Invoices
    Route::get('invoices', [InvoiceController::class, 'index'])->middleware('permission:invoice.view')->name('invoices.index');
    Route::get('invoices/{invoice}', [InvoiceController::class, 'show'])->middleware('permission:invoice.view')->name('invoices.show');
    Route::patch('invoices/{invoice}/status', [InvoiceController::class, 'updateStatus'])->middleware('permission:invoice.edit')->name('invoices.status');
    Route::delete('invoices/{invoice}', [InvoiceController::class, 'destroy'])->middleware('permission:invoice.delete')->name('invoices.destroy');
    Route::get('invoices/{invoice}/pdf', [InvoicePdfController::class, 'download'])->middleware('permission:invoice.view')->name('invoices.pdf');
    Route::get('invoices/{invoice}/print/a4', [InvoicePdfController::class, 'printA4'])->middleware('permission:invoice.view')->name('invoices.print-a4');
    Route::get('invoices/{invoice}/print/pos', [InvoicePdfController::class, 'printPos'])->middleware('permission:invoice.view')->name('invoices.print-pos');
    Route::post('sales-orders/{salesOrder}/create-invoice', [InvoiceController::class, 'createFromSalesOrder'])->middleware('permission:invoice.create')->name('sales-orders.create-invoice');
    Route::post('quotations/{quotation}/create-invoice', [InvoiceController::class, 'createFromQuotation'])->middleware('permission:invoice.create')->name('quotations.create-invoice');

    // Payments
    Route::get('invoices/{invoice}/payments/create', [PaymentController::class, 'create'])->middleware('permission:payment.create')->name('payments.create');
    Route::post('invoices/{invoice}/payments', [PaymentController::class, 'store'])->middleware('permission:payment.create')->name('payments.store');
    Route::get('payments', [PaymentController::class, 'index'])->middleware('permission:payment.view')->name('payments.index');

    // Receipts
    Route::get('receipts', [ReceiptController::class, 'index'])->middleware('permission:receipt.view')->name('receipts.index');
    Route::get('receipts/{receipt}', [ReceiptController::class, 'show'])->middleware('permission:receipt.view')->name('receipts.show');
    Route::get('receipts/{receipt}/pdf', [ReceiptController::class, 'pdf'])->middleware('permission:receipt.view')->name('receipts.pdf');

    // Expenses
    Route::get('expenses', [ExpenseController::class, 'index'])->middleware('permission:expense.view')->name('expenses.index');
    Route::get('expenses/create', [ExpenseController::class, 'create'])->middleware('permission:expense.create')->name('expenses.create');
    Route::post('expenses', [ExpenseController::class, 'store'])->middleware('permission:expense.create')->name('expenses.store');
    Route::get('expenses/{expense}/edit', [ExpenseController::class, 'edit'])->middleware('permission:expense.edit')->name('expenses.edit');
    Route::put('expenses/{expense}', [ExpenseController::class, 'update'])->middleware('permission:expense.edit')->name('expenses.update');
    Route::delete('expenses/{expense}', [ExpenseController::class, 'destroy'])->middleware('permission:expense.delete')->name('expenses.destroy');

    // Expense categories
    Route::get('expense-categories', [ExpenseCategoryController::class, 'index'])->middleware('permission:expense.view')->name('expense-categories.index');
    Route::get('expense-categories/create', [ExpenseCategoryController::class, 'create'])->middleware('permission:expense.create')->name('expense-categories.create');
    Route::post('expense-categories', [ExpenseCategoryController::class, 'store'])->middleware('permission:expense.create')->name('expense-categories.store');
    Route::get('expense-categories/{expenseCategory}/edit', [ExpenseCategoryController::class, 'edit'])->middleware('permission:expense.edit')->name('expense-categories.edit');
    Route::put('expense-categories/{expenseCategory}', [ExpenseCategoryController::class, 'update'])->middleware('permission:expense.edit')->name('expense-categories.update');
    Route::delete('expense-categories/{expenseCategory}', [ExpenseCategoryController::class, 'destroy'])->middleware('permission:expense.delete')->name('expense-categories.destroy');

    // Reports
    Route::get('reports/cash-flow', [ReportController::class, 'cashFlow'])->middleware('permission:report.view')->name('reports.cash-flow');
});
