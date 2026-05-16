<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Timer;
use App\Models\User;

class IndexController extends Controller
{
    public function index()
    {
        // Featured services
        $features = Service::where('featured', true)->get();

        
        $timers = Timer::where('expiry_datetime', '>', now()->toDateTimeString())
            ->orderBy('expiry_datetime', 'asc')
            ->get();



        return view('index', compact('features', 'timers'));
    }
    public function contacts()
    {
        // Fetch only specific users (e.g., admins or staff) to showcase as the team
        // Or fetch all users but order them by 'admin' status first
        $team = User::whereIn('usertype', ['admin', 'system'])
            ->orderBy('usertype', 'asc')
            ->get();

        return view('contacts', compact('team'));
    }
}