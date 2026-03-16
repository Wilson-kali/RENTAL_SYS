<?php


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\manageapartment;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Mpesa;
use App\Http\Controllers\PDFController;
use App\Http\Controllers\invoicing;
use App\Http\Controllers\ForgotPasswordController;
use App\Models\user;
use App\Http\Middleware\Kernel;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
//index page
Route::get('home', [HomeController::class, 'index'])->middleware('auth');

//tenants
Route::get('newtenant', [manageapartment::class, 'new_tenant'])->middleware('auth');
Route::post('addtenant', [manageapartment::class, 'add_tenant'])->middleware('auth');
Route::get('viewtenants', [manageapartment::class, 'view_tenant'])->middleware('auth');
Route::get('tenantprofile/{idno}', [manageapartment::class, 'tenant_profile'])->middleware('auth');
//Route::get('deactivatetenant/{idno}', [manageapartment::class, 'vacatetenant'])->middleware('auth');
Route::get('activatetenant/{idno}', [manageapartment::class, 'activate_tenant'])->middleware('auth');
Route::get('deletetenant/{idno}', [manageapartment::class, 'delete_tenant'])->middleware('auth');
Route::post('updateaccount', [manageapartment::class, 'update_tenant'])->middleware('auth');
Route::post('addmanualinvoice/{idno}', [manageapartment::class, 'addmanual_invoice'])->middleware('auth');
Route::get('edittenantprofile/{idno}', [manageapartment::class, 'edittenant_profile'])->middleware('auth');
Route::post('savetenantupdate/{idno}', [manageapartment::class, 'savetenant_update'])->middleware('auth');
Route::get('addtunit/{idno}', [manageapartment::class, 'add_tunit'])->middleware('auth');
Route::post('addtntunit/{idno}', [manageapartment::class, 'save_unit'])->middleware('auth');
Route::get('vacatetunit/{unitid}/{id}', [manageapartment::class, 'vacate_tunit'])->middleware('auth');
Route::get('allaptunits', [manageapartment::class, 'all_aptunits'])->middleware('auth');
Route::get('occupiedaptunits', [manageapartment::class, 'occupied_aptunits'])->middleware('auth');
Route::get('vacantaptunits', [manageapartment::class, 'vacant_aptunits'])->middleware('auth');


//waterbills
Route::get('newwaterbill/{idno}', [manageapartment::class, 'new_waterbill'])->middleware('auth');
Route::post('addwaterbill/{aptid}/{unid}', [manageapartment::class, 'add_waterbill'])->middleware('auth');
Route::get('allwaterbills', [manageapartment::class, 'waterbill_list'])->middleware('auth');
Route::get('unitwaterbill/{idno}', [manageapartment::class, 'get_unitwaterbill'])->middleware('auth');
Route::post('fetchunitwaterbill/{idno}', [manageapartment::class, 'fetch_unitwaterbill'])->middleware('auth');
Route::get('dlwaterstatement/{id}', [PDFController::class, 'dl_waterstatement'])->middleware('auth');

//invoicing
Route::get('invoicelist', [invoicing::class, 'invoice_list'])->middleware('auth');
Route::get('deletetenantinvoice/{id}', [invoicing::class, 'delete_tenantinvoice'])->middleware('auth');
Route::get('downloadinvoice/{idno}', [PDFController::class, 'download_invoice'])->middleware('auth');
Route::get('tenantarrears', [invoicing::class, 'tenant_arrears'])->middleware('auth');
Route::get('arrearsms', [invoicing::class, 'send_sms_arrears'])->middleware('auth');
Route::get('arrearstxt/{idno}', [invoicing::class, 'arrears_txt'])->middleware('auth');
Route::post('addrefund/{idno}', [invoicing::class, 'add_refund'])->middleware('auth');
Route::get('invoicegarbage', [invoicing::class, 'invoice_garbage'])->middleware('auth');

//payments
Route::get('newpayment', [invoicing::class, 'new_payment'])->middleware('auth');
Route::post('addpayment', [invoicing::class, 'add_payment'])->middleware('auth');
Route::get('paymentlist', [invoicing::class, 'payment_list'])->middleware('auth');
Route::get('paymentupdate/{id}', [invoicing::class, 'payment_update'])->middleware('auth');
Route::post('updatereceivedpay/{id}', [invoicing::class, 'update_receivedpay'])->middleware('auth');
Route::get('dlpayment/{id}', [PDFController::class, 'dl_paymentreceipt'])->middleware('auth');

//budget
Route::get('newbudget', [invoicing::class, 'new_budget'])->middleware('auth');
Route::post('addbudget', [invoicing::class, 'add_budget'])->middleware('auth');
Route::get('budgetlist', [invoicing::class, 'budget_list'])->middleware('auth');
Route::get('budgetprofile/{budgetid}', [invoicing::class, 'budget_profile'])->middleware('auth');
Route::get('closebudget/{budgetid}', [invoicing::class, 'close_budget'])->middleware('auth'); 
Route::post('addbudgetitems/{budgetid}', [invoicing::class, 'add_budgetitems'])->middleware('auth');
Route::post('editbudgetamount/{budgetid}', [invoicing::class, 'updatebudgetamount'])->middleware('auth');
Route::post('filterpayments', [invoicing::class, 'filter_payments'])->middleware('auth');

//apartments
Route::get('apartmentlist', [manageapartment::class, 'apartment_list'])->middleware('auth');
Route::post('addapartment', [manageapartment::class, 'add_apartment'])->middleware('auth');
Route::get('aptunits/{id}', [manageapartment::class, 'apartment_units'])->middleware('auth');
Route::post('addaptunit/{id}', [manageapartment::class, 'add_apartmentunit'])->middleware('auth');
Route::get('categorylist', [manageapartment::class, 'category_list'])->middleware('auth');
Route::post('addcategory', [manageapartment::class, 'add_category'])->middleware('auth');
Route::get('editapartmentunit/{id}', [manageapartment::class, 'edit_apartmentunit'])->middleware('auth'); 
Route::post('saveunitupdate/{id}', [manageapartment::class, 'save_unitupdate'])->middleware('auth'); 


//user 
Route::get('addnewuser', [manageapartment::class, 'add_newuser'])->middleware('auth');
Route::post('savenewuser', [manageapartment::class, 'save_newuser'])->middleware('auth');
Route::get('userslist', [manageapartment::class, 'users_list'])->middleware('auth');
Route::post('userlogin', [manageapartment::class, 'user_login']);
Route::get('/', [manageapartment::class, 'login_page']);

//forgot password routes
Route::get('forgot-password', [ForgotPasswordController::class, 'showForgotForm'])->name('forgot.password');
Route::post('send-otp', [ForgotPasswordController::class, 'sendOTP'])->name('send.otp');
Route::get('verify-otp', [ForgotPasswordController::class, 'showVerifyForm'])->name('verify.otp.form');
Route::post('verify-otp', [ForgotPasswordController::class, 'verifyOTP'])->name('verify.otp');
Route::get('reset-password', [ForgotPasswordController::class, 'showResetForm'])->name('reset.password.form');
Route::post('reset-password', [ForgotPasswordController::class, 'resetPassword'])->name('reset.password');
Route::get('logout', [manageapartment::class, 'user_logout'])->middleware('auth');
Route::get('activateuser/{userid}', [manageapartment::class, 'activate_user'])->middleware('auth');
Route::get('deactivateuser/{userid}', [manageapartment::class, 'deactivate_user'])->middleware('auth');
Route::get('userlogs', [manageapartment::class, 'user_logs'])->middleware('auth');

//mpesa urls
// Route::get('mpesaview', [Mpesa::class, 'mpesa_view']);
// Route::post('/get-token', [Mpesa::class, 'getAccessToken']);
// Route::post('register-urls', [Mpesa::class, 'registerURLS']);
// Route::post('stkpush', [Mpesa::class, 'stkPush']);

//communication module
Route::get('smsreceiver', [manageapartment::class, 'sms_receiver'])->middleware('auth');
Route::post('forwardsms', [manageapartment::class, 'forward_sms'])->middleware('auth');
Route::get('bulksms', [manageapartment::class, 'bulk_sms'])->middleware('auth');
Route::get('bulkemail', [manageapartment::class, 'bulk_email'])->middleware('auth');
Route::post('bulkysms', [manageapartment::class, 'sms_tenants'])->middleware('auth');
Route::post('bulkyemail', [manageapartment::class, 'email_tenants'])->middleware('auth');
//invoice pdfs
Route::get('invoice', [PDFController::class, 'invoicepdf']); 

//reports
Route::get('paymentsreport', [manageapartment::class, 'payments_report'])->middleware('auth');
Route::post('filterpaymentsreport', [manageapartment::class, 'filter_paymentsreport'])->middleware('auth');
Route::get('expensesreport', [manageapartment::class, 'expenses_report'])->middleware('auth');
Route::post('filterexpensesreport', [manageapartment::class, 'filter_expensesreport'])->middleware('auth');


Route::get('otherreports', [invoicing::class, 'other_reports'])->middleware('auth');
Route::post('reportsection', [invoicing::class, 'report_section'])->middleware('auth');
Route::post('balancereport', [invoicing::class, 'balance_report'])->middleware('auth');
Route::post('collectreport', [invoicing::class, 'collect_report'])->middleware('auth');

Route::get('tenantagreement/{id}', [manageapartment::class, 'tenant_agreement'])->middleware('auth');
Route::get('deletewaterbill/{id}', [manageapartment::class, 'deleteWaterBill'])->middleware('auth');
Route::get('paymentsummary', [invoicing::class, 'paymentSummary'])->middleware('auth');
Route::get('unallocpaymentlist', [invoicing::class, 'unallocpayment_list'])->middleware('auth');
Route::post('filterunallocpayments', [invoicing::class, 'filter_unallocpayments'])->middleware('auth');
Route::get('bulk-invoice', [invoicing::class, 'bulk_invoice_form'])->middleware('auth');
Route::post('bulk-invoice-preview', [invoicing::class, 'get_bulk_preview'])->middleware('auth');
Route::post('process-bulk-invoice', [invoicing::class, 'process_bulk_invoice'])->middleware('auth');

















