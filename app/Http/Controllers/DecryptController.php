<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Helpers\CryptoHelper;

class DecryptController extends Controller
{
    public function index()
    {
        return view('ViewData');
    }

    public function decrypt(Request $request)
    {
        $request->validate([
            'pin' => 'required|string|size:6|regex:/^[A-Za-z0-9]+$/',
        ]);

        $user = Auth::user();
        $pin = $request->pin;

        // Cek PIN
        if ($pin !== $user->pin) {
            return back()->withErrors(['pin' => 'PIN salah!']);
        }

        // Dekripsi nama & password
        $decryptedName = CryptoHelper::decrypt($user->name, $pin);
        $decryptedPassword = CryptoHelper::decrypt($user->password, $pin);

        // Kirim semua hasil ke ViewData
        return view('ViewData', compact(
            'decryptedName',
            'decryptedPassword'
        ));
    }
}