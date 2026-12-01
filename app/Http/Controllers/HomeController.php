<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Agenda;
use App\Models\Galeri;

class HomeController extends Controller
{
    public function index()
    {
        $beritaTerbaru = Berita::latest()
            ->take(3)
            ->get();

       $agendaTerbaru = Agenda::whereDate('tanggal', '>=', today())
            ->orderBy('tanggal', 'asc')
            ->take(3)
            ->get();

        $arsipAgenda = Agenda::whereDate('tanggal', '<', today())
            ->orderBy('tanggal', 'desc')
            ->get();

        $galeriTerbaru = Galeri::latest()
            ->take(6)
            ->get();

        return view('home', compact(
            'beritaTerbaru',
            'agendaTerbaru',
            'galeriTerbaru',
            'arsipAgenda'
        ));
    }
}
