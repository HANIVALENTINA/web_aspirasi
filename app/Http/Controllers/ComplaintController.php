<?php

namespace App\Http\Controllers;

use App\Models\Aspiration;
use App\Models\Category;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ComplaintController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $student = auth()->user()->student;

        if (!$student) {
            abort(403, 'Akun Anda belum terdaftar sebagai siswa.');
        }

        $query = Complaint::with(['category', 'aspiration'])
            ->where('student_id', $student->id);

        // SEARCH
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('location', 'like', "%{$search}%")
                    ->orWhereHas('category', function ($c) use ($search) {
                        $c->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $complaint = $query->latest()->get();

        return view('student.complaints.index', compact('complaint'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $category = Category::orderBy('name')->get();
        return view('student.complaints.add', compact('category'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $student = auth()->user()->student;

        if (!$student) {
            return back()->with('error', 'Profil siswa Anda belum lengkap.');
        }

        $validated = $request->validate([
            'category_id' => 'required|exists:category,id',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
        ]);

        DB::transaction(function () use ($request, $validated, $student) {
            $data = [
                'student_id' => $student->id,
                'category_id' => $validated['category_id'],
                'description' => $validated['description'],
                'location' => $validated['location'],
                'created_by' => auth()->id(),
            ];

            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')
                    ->store('complaint_images', 'public');
            }

            $complaint = Complaint::create($data);

            Aspiration::create([
                'complaint_id' => $complaint->id,
                'status' => 1,
                'created_by' => auth()->id(),
            ]);
        });

        return redirect()
            ->route('student.complaints.index')
            ->with('success', 'Complaint submitted successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Complaint $complaint)
    {
        $this->authorizeOwner($complaint);

        $complaint->load(['student', 'category', 'aspiration']);

        return view('student.complaints.detail', compact('complaint'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Complaint $complaint)
    {
        $this->authorizeOwner($complaint);

        $category = Category::orderBy('name')->get();
        return view('student.complaints.update', compact('complaint', 'category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Complaint $complaint)
    {
        $this->authorizeOwner($complaint);

        $validated = $request->validate([
            'category_id' => 'required|exists:category,id',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
        ]);

        DB::transaction(function () use ($request, $validated, $complaint) {
            $data = [
                'category_id' => $validated['category_id'],
                'description' => $validated['description'],
                'location' => $validated['location'],
                'updated_by' => auth()->id(),
            ];

            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')
                    ->store('complaint_images', 'public');
            }

            $complaint->update($data);
        });

        return redirect()
            ->route('student.complaints.index')
            ->with('success', 'Complaint updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Complaint $complaint)
    {
        $this->authorizeOwner($complaint);

        $complaint->delete();

        return redirect()
            ->route('student.complaints.index')
            ->with('success', 'Complaint deleted successfully.');
    }

    /**
     * Authorization helper
     */
    private function authorizeOwner(Complaint $complaint)
    {
        $student = auth()->user()->student;

        if (!$student || $complaint->student_id !== $student->id) {
            abort(403);
        }
    }
}
