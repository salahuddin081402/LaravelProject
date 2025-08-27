<?php
/* routes/Backend/Dashboard.php */

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\DashboardController;

/*
|----------------------------------------------------------------------
| Dashboard routes
|----------------------------------------------------------------------
| - /dashboard/public  : public landing (no auth)
| - /dashboard         : role-aware home; redirects/renders role dashboard
|                        For now, we allow "dev_force_user_id" to emulate a user.
|                        After auth is ready, just add ->middleware('auth') to /dashboard
*/

Route::get('/dashboard/public', [DashboardController::class, 'public'])
    ->name('dashboard.public');

Route::get('/dashboard', [DashboardController::class, 'index'])
    // ->middleware('auth') // enable when Breeze/Auth is in place
    ->name('dashboard.index');


/*
Route::prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('public', [DashboardController::class, 'public'])
        ->name('public'); // /dashboard/public

    Route::get('/', [DashboardController::class, 'index'])
        ->name('index'); // /dashboard → role-aware
});
*/
