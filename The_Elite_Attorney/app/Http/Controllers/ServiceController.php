<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = \App\Models\Service::withCount('lawyers')
            ->where('is_active', 1)
            ->orderBy('lawyers_count', 'desc')
            ->get();
            
        return view('services.index', compact('services'));
    }
}
