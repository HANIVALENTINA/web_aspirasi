<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Complaint;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil 5 complaint terbaru milik user yang sedang login
        $complaintsTerbaru = Complaint::with(['category', 'aspiration'])
            ->where('student_id', auth()->user()->student->id)
            ->latest()
            ->take(5)
            ->get();

        // Hitung statistik
        $totalComplaint = Complaint::where('student_id', auth()->user()->student->id)->count();
        
        $pendingCount = Complaint::where('student_id', auth()->user()->student->id)
            ->whereHas('aspiration', function($q) {
                $q->where('status', 1);
            })->count();
        
        $inProgressCount = Complaint::where('student_id', auth()->user()->student->id)
            ->whereHas('aspiration', function($q) {
                $q->where('status', 2);
            })->count();
        
        $doneCount = Complaint::where('student_id', auth()->user()->student->id)
            ->whereHas('aspiration', function($q) {
                $q->where('status', 3);
            })->count();

        return view('student.dashboard', compact(
            'complaintsTerbaru',
            'totalComplaint',
            'pendingCount',
            'inProgressCount',
            'doneCount'
        ));
    }
}