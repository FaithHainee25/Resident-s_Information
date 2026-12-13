<?php

use App\Livewire\Admin\Users;
use App\Livewire\Auth\Login;
use App\Livewire\Dashboard;
use App\Livewire\Households\Index as Households;
use App\Livewire\Residents\Form as ResidentForm;
use App\Livewire\Residents\Index as Residents;
use App\Livewire\Residents\Show as ResidentShow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::get('/login', Login::class)->middleware('guest')->name('login');

// 'role' with no argument = any active account.
Route::middleware(['auth', 'role'])->group(function () {
    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    })->name('logout');

    Route::get('/dashboard', Dashboard::class)->name('dashboard');

    Route::get('/residents', Residents::class)->name('residents.index');
    Route::get('/residents/create', ResidentForm::class)->name('residents.create');
    Route::get('/residents/{resident}', ResidentShow::class)->name('residents.show');
    Route::get('/residents/{resident}/edit', ResidentForm::class)->name('residents.edit');

    Route::get('/households', Households::class)->name('households');

    Route::get('/admin/users', Users::class)->middleware('role:admin')->name('admin.users');
});
