<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\TanamanDetail;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;


class AuthController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | KODE LOGIN FRONTEND (TETAP)
    |--------------------------------------------------------------------------
    */

    public function get_footer_data() {
        $footer['kegiatan'] = Kegiatan::orderByDesc('tanggal')->limit(3)->get();
        $footer['tanaman'] = TanamanDetail::inRandomOrder()->limit(8)->get();
        return $footer;
    }

    public function login() {
        $footer = $this->get_footer_data();
        return view("front.auth.main", [
            'jenis_page' => 'Login',
            'footerkegiatan' => $footer['kegiatan'],
            'footertanaman' => $footer['tanaman']
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | LOGIN ADMIN WALKOT FARM
    |--------------------------------------------------------------------------
    */

    // Menampilkan halaman login admin
    public function adminLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }


    // Memproses login admin dan super admin
    public function authenticateAdmin(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $login = trim($request->login);

        // Mencari akun berdasarkan username atau email
        $user = User::where(function ($query) use ($login) {
            $query->where('username', $login)
                  ->orWhere('email', $login);
        })->first();

        // Memeriksa username/email dan password
        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'login' => 'Username/email atau password tidak sesuai.'
            ]);
        }

        // Memeriksa hak akses
        if (!in_array($user->role, ['super_admin', 'admin'], true)) {
            throw ValidationException::withMessages([
                'login' => 'Anda tidak memiliki akses ke dashboard admin.'
            ]);
        }

        // Login pengguna
        Auth::login($user, $request->boolean('remember'));

        // Regenerasi session
        $request->session()->regenerate();

        // Menuju dashboard
        return redirect()->intended(route('admin.dashboard'));
    }


    /*
    |--------------------------------------------------------------------------
    | LOGOUT ADMIN WALKOT FARM
    |--------------------------------------------------------------------------
    */

    public function logoutAdmin(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('status', 'Anda berhasil keluar.');
    }
    public function logout(Request $request)
{
    // Mengakhiri sesi autentikasi
    Auth::logout();

    // Menghapus session pengguna
    $request->session()->invalidate();

    // Membuat token CSRF baru
    $request->session()->regenerateToken();

    // Kembali ke halaman login
    return redirect()->route('admin.login')
        ->with('success', 'Anda berhasil logout.');
}
}
