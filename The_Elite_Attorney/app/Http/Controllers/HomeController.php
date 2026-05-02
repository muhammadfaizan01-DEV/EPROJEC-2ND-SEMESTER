<?php

namespace App\Http\Controllers;

use App\Models\Lawyer;
use App\Models\Service;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $lawyers = Lawyer::where('is_approved', 1)
            ->where('is_active', 1)
            ->orderBy('rating', 'desc')
            ->limit(6)
            ->get();
            
        $services = Service::where('is_active', 1)
            ->limit(6)
            ->get();
            
        return view('home', compact('lawyers', 'services'));
    }
}
