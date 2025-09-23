<?php

namespace App\Http\Controllers\Auth;

// <?php

// namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
  public function create(): View
    {
        return view('auth.register');
    }
public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'phone' => 'required|string|max:20',
        'address' => 'required|string|max:1000',
        'password' => ['required','confirmed', Rules\Password::defaults()],
        'terms' => 'accepted',
    ], [
        'terms.accepted' => 'يجب الموافقة على الشروط وسياسة الخصوصية.',
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'address' => $request->address,
        'password' => Hash::make($request->password),
        'role' => 'customer',
        'is_active' => true,
    ]);

    event(new Registered($user));
  



        event(new Registered($user));

        // إرسال بريد التحقق تلقائيًا
        $user->sendEmailVerificationNotification();

        Auth::login($user);

           return redirect()->route('verification.notice');
    }
}