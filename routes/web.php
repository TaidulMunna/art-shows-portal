<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\CommentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

// ==========================================
// 1. ACTIVE LANGUAGE SWITCHER ENGINE
// ==========================================
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'lv'])) {
        Session::put('locale', $locale);
    }
    return redirect()->back();
})->name('lang.switch');


// ==========================================
// 2. CORE APPLICATION ROUTING
// ==========================================
Route::get('/', function () {
    return redirect()->route('events.index');
});

Route::resource('events', EventController::class);
Route::post('/events/{event}/comments', [CommentController::class, 'store'])->name('comments.store');


// ==========================================
// 3. CLEAN AUTHENTICATION ENGINE
// ==========================================
Route::middleware('guest')->group(function () {
    
    Route::get('login', function () {
        if (view()->exists('auth.login')) return view('auth.login');
        return view('login');
    })->name('login');

    Route::post('login', function (Request $request) {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->route('events.index');
        }

        return back()->withErrors([
            'email' => 'The credentials provided do not match our database records.',
        ])->onlyInput('email');
    });

    Route::get('register', function () {
        if (view()->exists('auth.register')) return view('auth.register');
        return view('register');
    })->name('register');

    Route::post('register', function (Request $request) {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user', 
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('events.index');
    });
});

Route::post('logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('events.index');
})->name('logout');


// ==========================================
// 4. EMERGENCY ADMIN GENERATOR
// ==========================================
Route::get('/make-admin', function () {
    User::updateOrCreate(
        ['email' => 'admin@example.com'],
        [
            'name' => 'Professor Admin',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]
    );
    return "Success! Admin account created. Login with: email: admin@example.com | password: password";
});