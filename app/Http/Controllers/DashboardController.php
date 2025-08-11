<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $stats = [
            ['title' => 'Courses', 'value' => 12, 'icon' => 'fa-book', 'color' => 'primary'],
            ['title' => 'Students', 'value' => 240, 'icon' => 'fa-user-graduate', 'color' => 'success'],
            ['title' => 'Enrollments', 'value' => 520, 'icon' => 'fa-clipboard-list', 'color' => 'info'],
        ];

        return view('dashboard', compact('user','stats'));
    }
}
