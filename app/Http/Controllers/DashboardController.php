<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $stats = [
            'total_tasks' => $user->tasks()->count(),
            'pending_tasks' => $user->tasks()->where('status', 'a_fazer')->count(),
            'completed_tasks' => $user->tasks()->where('status', 'concluida')->count(),
        ];

        return view('dashboard', compact('stats'));
    }
}
