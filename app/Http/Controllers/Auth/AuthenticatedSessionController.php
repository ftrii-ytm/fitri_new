<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        $user = $request->user();
        if(!$user){
            return redirect()->route('login')->with('error', 'Terjadi Kesalahan Autntinkasi!');
        }

    //cek apakah user sudah di approve atau belum
    if ($user->status === 'pending') {
        auth()->logout();
        return redirect()->route('login')->with('error', 'Aku masih menunggu persetujuan admin');
    } elseif ($user->status === 'reject') {
        auth()->logout();
        return redirect()->route('login')->with('error', 'Akun anda ditolak');
    }
    

        $url = "/dashboard"; //default untuk user
        if($request->user()->role === 'admin'){
            $url = "/admin/dashboard";
        }else if ($request->user()->role === 'super_admin')
        {
            $url = "/superadmin/dashboard";
        }
        return redirect($url);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}