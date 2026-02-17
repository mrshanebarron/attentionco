<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;

class HomeController extends Controller
{
    public function __invoke()
    {
        return view('home', [
            'services' => Service::orderBy('sort_order')->get(),
            'projects' => Project::featured()->with('service')->latest()->take(3)->get(),
            'testimonials' => Testimonial::featured()->latest()->take(3)->get(),
        ]);
    }
}
