<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Client;
use App\Models\ContactMessage;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'projects'       => Project::count(),
            'clients'        => Client::where('is_active', true)->count(),
            'messages'       => ContactMessage::count(),
            'unread'         => ContactMessage::unread()->count(),
        ];

        $recentProjects  = Project::latest()->take(5)->get();
        $recentMessages  = ContactMessage::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentProjects', 'recentMessages'));
    }
}
