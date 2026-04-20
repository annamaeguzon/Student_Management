<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    protected function ensureOwnedByCurrentUser(Student $student): Student
    {
        abort_unless($student->user_id === auth()->id(), 404);

        return $student;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = auth()->user()->students()->latest()->get();

        return view('dashboard', compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('students.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => [
                'required',
                'string',
                'max:50',
                Rule::unique('students', 'student_id')->where(fn ($query) => $query->where('user_id', $request->user()->id)),
            ],
            'full_name' => 'required|string|max:255',
            'course' => 'required|string|max:255',
            'year_level' => 'required|integer|min:1|max:6',
            'email_address' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students', 'email_address')->where(fn ($query) => $query->where('user_id', $request->user()->id)),
            ],
        ]);

        $request->user()->students()->create($validated);

        return redirect()->route('dashboard')
            ->with('success', 'Student added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        $student = $this->ensureOwnedByCurrentUser($student);

        return view('students.show', compact('student'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        $student = $this->ensureOwnedByCurrentUser($student);

        return view('students.edit', compact('student'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        $student = $this->ensureOwnedByCurrentUser($student);

        $validated = $request->validate([
            'student_id' => [
                'required',
                'string',
                'max:50',
                Rule::unique('students', 'student_id')
                    ->ignore($student->id)
                    ->where(fn ($query) => $query->where('user_id', $request->user()->id)),
            ],
            'full_name' => 'required|string|max:255',
            'course' => 'required|string|max:255',
            'year_level' => 'required|integer|min:1|max:6',
            'email_address' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students', 'email_address')
                    ->ignore($student->id)
                    ->where(fn ($query) => $query->where('user_id', $request->user()->id)),
            ],
        ]);

        $student->update($validated);

        return redirect()->route('dashboard')
            ->with('success', 'Student updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        $student = $this->ensureOwnedByCurrentUser($student);

        $student->delete();

        return redirect()->route('dashboard')
            ->with('success', 'Student deleted successfully.');
    }
}
