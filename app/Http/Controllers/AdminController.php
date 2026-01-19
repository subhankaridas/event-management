<?php

namespace App\Http\Controllers;

use App\Models\Event;

class AdminController extends Controller
{
    // Admin dashboard
    public function dashboard()
    {
        // ✅ REQUIRED for dashboard blade
        $events = Event::all();

        return view('admin.dashboard', compact('events'));
    }
}
