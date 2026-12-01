<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\Agenda;

class AdminController extends Controller
{
    public function login()
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, true)) {
            $request->session()->regenerate();

            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            Auth::logout();

            return back()->withErrors([
                'email' => 'Akun ini tidak memiliki akses admin.',
            ])->onlyInput('email');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function dashboard()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            Auth::logout();

            return redirect()->route('admin.login');
        }

        $hitungData = function ($tabel) {
            return Schema::hasTable($tabel)
                ? DB::table($tabel)->count()
                : 0;
        };

        $totalBerita = $hitungData('beritas');
        $totalKegiatan = $hitungData('kegiatans');
        $totalGaleri = $hitungData('galeris');
        $totalProgram = $hitungData('programs');
        $totalAgenda = Agenda::count();

        $beritaTerbaru = Schema::hasTable('beritas')
            ? DB::table('beritas')
                ->orderByDesc('created_at')
                ->limit(3)
                ->get()
            : collect();

        $agendaTerbaru = Agenda::whereDate('tanggal', '>=', today())
            ->orderBy('tanggal', 'asc')
            ->limit(3)
            ->get();

        $arsipAgenda = Agenda::whereDate('tanggal', '<', today())
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('admin.dashboard', compact(
            'totalBerita',
            'totalKegiatan',
            'totalGaleri',
            'totalProgram',
            'beritaTerbaru',
            'totalAgenda',
            'agendaTerbaru',
            'arsipAgenda'
        ));

    }

    public function page($page)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            Auth::logout();

            return redirect()->route('admin.login');
        }

        $allowedPages = [
            'profil',
            'agenda',
            'kegiatan',
            'galeri',
            'program',
            'ppdb',
            'pengaturan'
        ];

        abort_unless(in_array($page, $allowedPages, true), 404);

        return view('admin.page', compact('page'));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}