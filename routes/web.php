<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\CaseRegistrationController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', [AppointmentController::class, 'dashboard'])->name('dashboard');


    Route::get('/active-cases', function () {
        return view('client.active-cases');
    })->name('active-cases');

    Route::get('/total-case', function () {
        return view('client.total-case');
    })->name('total-case');

    Route::get('/case-resolution', function () {
        return view('client.case-resolution');
    })->name('case-resolution');

    Route::get('/profile', function () {
        return view('client.profile');
    })->name('profile');


    Route::get('/forms', [CaseRegistrationController::class, 'index'])->name('forms');
    Route::post('/register-case', [CaseRegistrationController::class, 'store'])->name('register-case');


});

// user routes....

Route::get('/', function () {
    return view('user.index');
})->name('home');

Route::get('about', function () {
    return view('user.about');
})->name('about');

Route::get('services', function () {
    return view('user.services');
})->name('services');

Route::get('cases', function () {
    return view('user.cases');
})->name('cases');

Route::get('contact', function () {
    return view('user.contact');
})->name('contact');

// Feature Pages
Route::get('expert-lawyers', function () {
    return view('user.expert-lawyers');
})->name('expert-lawyers');

Route::get('ethical-practices', function () {
    return view('user.ethical-practices');
})->name('ethical-practices');

Route::get('strategic-advocacy', function () {
    return view('user.stragetic');
})->name('strategic-advocacy');

Route::get('goal-driven', function () {
    return view('user.goal-driven');
})->name('goal-driven');

// Service Detail Pages
Route::get('services/corporate-law', function () {
    return view('user.corporate-law');
})->name('corporate-law');

Route::get('services/family-law', function () {
    return view('user.family-law');
})->name('family-law');

Route::get('services/criminal-defense', function () {
    return view('user.criminal-defense');
})->name('criminal-defense');

Route::get('services/intellectual-property', function () {
    return view('user.intellectual-property');
})->name('intellectual-property');

Route::get('services/real-estate', function () {
    return view('user.real-estate');
})->name('real-estate');

Route::get('services/tax-law', function () {
    return view('user.tax-law');
})->name('tax-law');


// lawyer routes....
// Lawyer Authenticated Routes
Route::prefix('Lawyer')->name('Lawyer.')->group(function () {

    Route::get('/appointment', function () {
        return view('Lawyer.appointment');
    })->name('appointment');

    Route::post('/appointment', [AppointmentController::class, 'store'])->name('appointment.store');
    Route::get('/mycases', function () {
        return view('Lawyer.mycases');
    })->name('mycases');

    Route::get('/clients', function () {
        return view('Lawyer.clients');
    })->name('clients');



    Route::get('/profile', function () {
        return view('Lawyer.profile');
    })->name('profile');

    Route::get('/documents', function () {
        return view('Lawyer.documents');
    })->name('documents');
});


// Admin Authenticated Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.index');
    })->name('dashboard');

    Route::get('/user-management', function () {
        return view('admin.user-management');
    })->name('user-management');

    Route::get('/lawyer-verification', function () {
        return view('admin.lawyer-verification');
    })->name('lawyer-verification');

    Route::get('/case-management', function () {
        return view('admin.case-management');
    })->name('case-management');

    Route::get('/appointments', function () {
        return view('admin.appointments');
    })->name('appointments');

    Route::get('/reviews-ratings', function () {
        return view('admin.reviews-ratings');
    })->name('reviews-ratings');

    Route::get('/reports-analytics', function () {
        return view('admin.reports-analytics');
    })->name('reports-analytics');

    Route::get('/profile', function () {
        return view('admin.profile');
    })->name('profile');
});
