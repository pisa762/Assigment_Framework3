<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FormController extends Controller
{
    /**
     * Display the form page.
     */
    public function show()
    {
        return view('form');
    }

    /**
     * Handle form submission.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:3|max:255',
            'email' => 'required|email|max:255',
            'major' => 'required|string|max:255',
        ], [
            'name.required' => 'Name is required.',
            'name.min' => 'Name must be at least 3 characters.',
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email address.',
            'major.required' => 'Please select your major.',
        ]);

        // Example: Save to database or perform an action here.
        // User::create($validated);

        return redirect()->route('form.result')
            ->with([
                'form_name' => $validated['name'],
                'form_email' => $validated['email'],
                'form_major' => $validated['major'],
            ]);
    }

    /**
     * Display the form result page.
     */
    public function result()
    {
        return view('formResult');
    }
}
