<?php
use App\Http\Controllers\DriverDashboard;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\DahboardDataFetch;
use App\Http\Controllers\DriverSeatCheck;
use App\Http\Controllers\DriverseatSchedule;
use App\Http\Controllers\LivePaymenttest;
use App\Http\Controllers\PasengerDashboard;
use App\Http\Controllers\StripePayment;
use App\Http\Controllers\UserdataRegistration;
use App\Http\Controllers\UserLiveSeatPayment;
use App\Http\Controllers\UserSeatReservation;
use App\Models\UserAuthentication;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;


Route::get('/', function () {
    return view('welcome');
});



 

 Route::get('/livePayments', function () {
    return view('webpage.LivePayment');
}); 

 Route::get('/SeatSchdule', function () {
    return view('driverpages.driversetSchedule');
}); 



Route::post('/logout', [AuthenticationController::class, 'logout'])->name('logout');
Route::get('/login',[AuthenticationController::class,'login' ])->name('auth.login');
Route::post('/login',[AuthenticationController::class,'loginvalidation' ])->name('auth.loginPost');
/* Route::get('/dashboard',[AuthenticationController::class,'dashboard' ])->name('dashboard');
 */
Route::get('/register', [RegistrationController::class, 'registershow'])->name('auth.register');
/* Route::post('/register',[RegistrationController::class,'getCompanyName' ])->name('auth.registergetname');//not used showing cannot be done for same url it 2 times
 */Route::post('/register',[RegistrationController::class,'registervalidation' ])->name('auth.registerPost');

 Route::get('/SeatResever',[UserSeatReservation::class,'ShowSeatReservation' ])->name('web.seatReservationshow');
 Route::post('/SeatResever',[UserSeatReservation::class,'StoreReservationDetails' ])->name('web.seatReservationstore');


 Route::get('/livePayment',[UserLiveSeatPayment::class,'showLivePayment'])->name('web.LivePaymentShow');
 Route::post('/livePayment',[UserLiveSeatPayment::class,'getLivePayment'])->name('web.LivePaymentdetails');

 Route::get('/SetSchedule',[DriverseatSchedule::class,'ShowSetSchedule'])->name('driver.ShowSetSchedule');
 Route::post('/SetSchedule',[DriverseatSchedule::class,'DetailsSchedule'])->name('driver.DetailsSchedule');


 Route::get('/passenger/dashboard',[PasengerDashboard::class,'showPassngerDasboard'])->name('passenger.dashboard');
  Route::get('/driver/dashboard',[DriverDashboard::class,'showDriverDasboard'])->name('driver.dashboard');


 Route::get('/passenger/dashboard/SeatResever',[UserSeatReservation::class,'ShowSeatReservation' ])->name('web.seatReservationshow');
 Route::post('/passenger/dashboard/SeatResever',[UserSeatReservation::class,'StoreReservationDetails' ])->name('web.seatReservationstore');

 Route::get('/SetSchedule',[DriverseatSchedule::class,'ShowSetSchedule'])->name('driver.ShowSetSchedule');
 Route::post('/SetSchedule',[DriverseatSchedule::class,'DetailsSchedule'])->name('driver.DetailsSchedule');

/*  Route::get('/passenger/dashboard',[DahboardDataFetch::class,'FetchPassengerData'])->name('data.FetchPassenger');//not check */

 //Route::get('/edit/{id}',[DahboardDataFetch::class,'datadelete']); 
 Route::get('/delete/{id}',[DahboardDataFetch::class,'datadelete']); 

/*  Route::get('/PaymentCheck',[LivePaymenttest::class,'ShowDriverSeat'])->name('drive.seatcheck');
 */ Route::get('/PaymentCheck',[DriverSeatCheck::class,'ShowDriverSeatDetails'])->name('drive.seatcheckdetials');





/* 
  Route::group(['prefix' => 'admin', 'middleware' => 'auth'], function () {
    Route::get('/driver/dashboard', function () {
        $user = auth::user();
        if ($user->role !== 'Passenger' || $user->role !== 'Owner') {
            abort(403, 'Unauthorized action.');
        }

        // Routes accessible only by admin users
       
           });
}); */
 