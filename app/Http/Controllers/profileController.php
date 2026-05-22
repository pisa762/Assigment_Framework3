<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;

class ProfileController extends Controller
{
    public function profile()
    {
        $students = [
            [
                'name' => 'Pisa',
                'major' => 'Computer Science',
                'skills' => ['Web Development', 'Critical Thinking', 'Teamwork'],
            ],
            [
                'name' => 'Sok',
                'major' => 'Engineering',
                'skills' => ['Problem Solving', 'Leadership', 'Communication'],
            ],
        ];
        
        return view('profile', compact('students'));
    }
}
