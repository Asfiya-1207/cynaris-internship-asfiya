<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $title = 'Welcome to Laravel Basics';
        $message = 'Learning routes, controllers and Blade views.';

        return view('home', compact('title', 'message'));
    }

    public function about()
    {
        $title = 'About This Project';

        return view('about', compact('title'));
    }

    public function tasks()
    {
        $title = 'My Learning Tasks';

        $tasks = [
            'Understand Laravel routing',
            'Create controllers',
            'Build Blade templates',
            'Test the application',
        ];

        return view('tasks', compact('title', 'tasks'));
    }
}