<?php

use Phiki\Grammar\Injections\Prefix;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;



Route::get('/tt', function () {
    //return App::getLocale();
    //return __('general.test');
    App::setLocale('ar');
    return __("general.hello" , ["name"=>"noor"]);
})->name('home');

Route::get('change_language', function () {
    $lang = App::getLocale();
    if ($lang == 'ar') 
        {
            App::setLocale('en');
            session(['local'=> 'en']);
        }
    else {
        App::setLocale('ar');
        session(['local'=> 'ar']);
    }
    return redirect()->back();
})->name('change_language');

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('projects')->controller(ProjectController::class)->middleware(['auth'])->group(function(){
    Route::get('','index')->name('projects');
    Route::get('create','create')->name('projects.create');
    Route::post('store','store')->name('projects.store');
});

Route::post('login', [AuthController::class,'loginView'])->name('login');
Route::post('register', [AuthController::class,'registerView'])->name('register');

Route::middleware('auth-check')->group(function () {
Route::resource('project', ProjectController::class);

});
require __DIR__.'/auth.php';
