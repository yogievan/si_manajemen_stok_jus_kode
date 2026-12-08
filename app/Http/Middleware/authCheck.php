<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;
use Symfony\Component\HttpFoundation\Response;

class authCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$jabatans): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')->withErrors([
                'username' => 'Silakan login terlebih dahulu.',
            ]);
        }

        $user = Auth::user();

        if (!in_array($user->jabatan, $jabatans, true)) {
            Alert::toast('Anda tidak memiliki akses ke halaman tersebut.', 'error');

            if ($user->jabatan === 'inventoryControl') {
                return redirect()->route('inventoryControl.dashboard');
            }

            if ($user->jabatan === 'storeManager') {
                return redirect()->route('manager.dashboard');
            }

            return redirect()->route('login');
        }

        return $next($request);
    }
}
