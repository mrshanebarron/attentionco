<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Project;
use App\Models\Service;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'stats' => [
                'services' => Service::count(),
                'projects' => Project::count(),
                'inquiries' => Inquiry::count(),
                'new_inquiries' => Inquiry::where('status', 'new')->count(),
            ],
            'recentInquiries' => Inquiry::with('service')->latest()->take(5)->get(),
        ]);
    }
}
