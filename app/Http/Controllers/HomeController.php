<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $stats = [
            'total_alat' => Alat::count(),
            'alat_tersedia' => Alat::where('status', 'tersedia')->count(),
        ];
        
        return view('home', compact('stats'));
    }
}