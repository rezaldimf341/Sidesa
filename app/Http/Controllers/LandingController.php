<?php

namespace App\Http\Controllers;

use App\Models\DesaProfil;

class LandingController extends Controller
{
    /**
     * Tampilkan landing page publik dengan data profil desa
     * yang sudah diisi lewat halaman admin.
     * Route: GET / -> name('landing')
     */
    public function index()
    {
        $profil = DesaProfil::current();

        return view('welcome', compact('profil'));
    }
}
