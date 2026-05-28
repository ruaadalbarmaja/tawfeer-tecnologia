<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'projectsCount' => Project::count(),
            'servicesCount' => Service::count(),
            'messagesCount' => ContactMessage::count(),
            'testimonialsCount' => Testimonial::count(),
            'recentProjects' => Project::with('category')->latest()->take(5)->get(),
            'recentMessages' => ContactMessage::latest()->take(5)->get(),
        ];

        return view('pages.admin.dashboard', $data);
    }

    public function help()
    {
        return view('pages.admin.help');
    }
}
