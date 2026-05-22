<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;

class PageController extends Controller
{
    public function welcome()
    {
        $title = 'Welcome';
        $name = 'pisa';
        $major = 'CS';  
        $university = 'life';
        return view('welcome', compact('title', 'name', 'major', 'university'));
       
    }
    public function about()
    {
        $abouttittle = 'About us';
        return view('about', compact('abouttittle'));
    }
    public function contact()
    {
        $contact = 'Contact us with this number 0969988937';
        return view('contact', compact('contact'));
    }
    public function service()
    {
        $serv = 'Our service';
        $info = 'contact us with pisethpisa@gmail.com';
        return view('service', compact('serv', 'info'));
    }
    public function product()
    {
        return view('product');
    }
    
    public function form()
    {
        return view('form');
    }
    
    public function storeForm()
    {
        $validated = request()->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'major' => 'required|string|max:255',
        ]);
        
        // Store data or perform action
        // Example: save to database
        // User::create($validated);
        
        return back()->with('success', 'Form submitted successfully! Thank you ' . $validated['name']);
    }
}