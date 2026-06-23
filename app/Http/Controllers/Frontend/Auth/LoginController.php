<?php

namespace App\Http\Controllers\Frontend\Auth;

use App\Http\Controllers\Controller;
use App\Events\UserLoggedIn;
use App\Services\Cart\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (auth()->check()) {
            return redirect()->route('home');
        }
        return view('frontend.auth.login');
    }

    public function login(Request $request, CartService $cartService)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $cartService->mergeGuestCart();

            event(new UserLoggedIn(auth()->user(), $request->ip(), $request->userAgent()));

            $intended = redirect()->intended()->getTargetUrl();
            if (auth()->user()->isAdmin()) {
                $intended = route('admin.dashboard');
            } elseif (auth()->user()->isVendor()) {
                $intended = route('vendor.dashboard');
            }

            return redirect($intended)->with('success', 'Welcome back!');
        }

        return back()->withErrors(['email' => 'Invalid credentials'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
