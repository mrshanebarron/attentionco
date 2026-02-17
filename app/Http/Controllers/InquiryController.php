<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'company' => 'nullable|string|max:255',
            'service_id' => 'nullable|exists:services,id',
            'budget' => 'nullable|string|max:100',
            'message' => 'required|string',
        ]);

        Inquiry::create($validated);

        return back()->with('success', 'Thank you! We\'ll be in touch within 24 hours.');
    }
}
