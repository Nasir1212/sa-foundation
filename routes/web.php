<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\user\UserAdminControlller;
use App\Http\Controllers\user\ForgotPasswordController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\CurrencyController;
use App\Http\Controllers\VolunteerController;


use Illuminate\Support\Facades\Artisan;


Route::get('/get-rates', [CurrencyController::class, 'getExchangeRates'])->name('get_rates');
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');

Route::get('/contact', [PageController::class, 'contact'])->name('contact');
// Contact form submission
Route::post('/contactStore', [PageController::class, 'contactStore'])->name('contactStore.store');

Route::get('/career', [PageController::class, 'career'])->name('career');
Route::post('/open-application', [PageController::class, 'open_application'])->name('open.application');
Route::get('/event', [PageController::class, 'event'])->name('event');
Route::get('/event-details/{id}', [PageController::class, 'event_details'])->name('event.details');
Route::get('/future-event-details/{id}', [PageController::class, 'future_event_details'])->name('future.event.details');
Route::get('/log_form', [PageController::class, 'log_form'])->name('log_form');
Route::get('/reg_form', [PageController::class, 'reg_form'])->name('reg_form');
Route::get('/zakat', [PageController::class, 'zakat'])->name('zakat');
Route::get('/donate', [PageController::class, 'donate'])->name('donate');


//projects pages
Route::get('/projects', [PageController::class, 'projects'])->name('projects');
Route::get('/educational', [PageController::class, 'educational'])->name('educational');
Route::get('/satellite', [PageController::class, 'satellite'])->name('satellite');
Route::get('/technical_vocational', [PageController::class, 'technical_vocational'])->name('technical_vocational');
Route::get('/self_reliance', [PageController::class, 'self_reliance'])->name('self_reliance');
Route::get('/social_services', [PageController::class, 'social_services'])->name('social_services');
Route::get('/healthcare_sanitation', [PageController::class, 'healthcare_sanitation'])->name('healthcare_sanitation');
Route::get('/agricultural_initiative', [PageController::class, 'agricultural_initiative'])->name('agricultural_initiative');



// 
Route::get('/projects_water', [PageController::class, 'projects_water'])->name('projects_water');
Route::get('/projects_orphan', [PageController::class, 'projects_orphan'])->name('projects_orphan');

//sponsor
Route::get('/sponsor_orphan', [PageController::class, 'sponsor_orphan'])->name('sponsor_orphan');
Route::get('/sponsor_student', [PageController::class, 'sponsor_student'])->name('sponsor_student');

Route::get('/volunteer', [PageController::class, 'volunteer'])->name('volunteer');
Route::get('/sadaqah', [PageController::class, 'sadaqah'])->name('sadaqah');
Route::get('/terms', [PageController::class, 'terms'])->name('terms');
Route::get('/privacy_policy', [PageController::class, 'privacy_policy'])->name('privacy_policy');
Route::get('/disclosure', [PageController::class, 'disclosure'])->name('disclosure');

Route::post('/apply-job', [JobApplicationController::class, 'store'])->name('job.apply');
Route::post('/donation/store', [DonationController::class, 'store'])->middleware('save.form')->name('donation.store');
Route::get('/donation/success', [DonationController::class, 'paymentSuccess'])->name('donation.success');
Route::get('/donation/cancel', [DonationController::class, 'paymentCancel'])->name('payment.cancel');
Route::post('/donation/manual-payment-submit', [DonationController::class, 'manualPayment'])->name('payment.manual.submit');
// user Admin 

Route::prefix('user')->name('user.')->group(function() {
    Route::get('forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/dashboard', [UserAdminControlller::class, 'index'])->name('dashboard');
    Route::get('my-donation', [UserAdminControlller::class, 'my_donation'])->name('donation.show');
    Route::post('/login', [UserAdminControlller::class, 'login'])->name('login');
    Route::post('/sign-up', [UserAdminControlller::class, 'register'])->name('register');
    Route::post('/logout', [UserAdminControlller::class, 'logout'])->name('logout');
    Route::get('/profile', [UserAdminControlller::class, 'profile'])->name('profile');
    Route::post('/profile/update', [UserAdminControlller::class, 'update'])->name('profile.update');
    Route::get('/donation/certificate/{id}', [UserAdminControlller::class, 'downloadCertificate'])->name('donation.certificate');
    Route::post('/volunteer/store', [VolunteerController::class, 'store'])->middleware('save.form')->name('volunteer.store');
});

///Admin Panel/////
Route::group([
    'prefix' => config('backpack.base.route_prefix', 'admin'),
    'middleware' => ['web', 'admin'],
], function () {
    // Backpack routes here

});

Route::get('/clear-all', function() {
    $exitCode = Artisan::call('cache:clear');
    $exitCode = Artisan::call('view:clear');
    $exitCode = Artisan::call('route:clear');
    $exitCode = Artisan::call('config:clear');
    $exitCode = Artisan::call('optimize:clear');
    $exitCode = Artisan::call('optimize');
    $exitCode = Artisan::call('storage:link');
    echo "clear";
    // return what you want
});

Route::get('/migrate', function() {
    $exitCode = Artisan::call('migrate');
    
    return "Migrated";
});

