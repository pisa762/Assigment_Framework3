<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;

class ProfileController extends Controller
{
    public function profile()
    {
        // $serv = 'Our service';
        // $info = 'contact us with any questions';
        // $name = 'pisa';
        // $major = 'CS';
         // $subject = [
        //     'subject1' => 'information system',
        //     'subject2' => 'web framework',
        // ];
        // $skills = [
        //     'skill1' => 'web development',
        //     'skill2' => 'critacal thinking',
        //     'skill3' => 'teamwork',
        // ];
    //     return view('profile', compact(
    //      'name',
    //      'major', 
    //      'subject', 
    //      'skills',) );
    // }
        $student = [
            'name' => 'pisa',
            'skills' => ['A', 'B', 'C'],
        ],
        
        [
            'name' => 'sok',
            'skills' => ['D', 'E', 'F'],
        ];
        
        return view('profile', compact('student'));
    }
}
