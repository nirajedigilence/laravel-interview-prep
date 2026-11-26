<?php

namespace App\Http\Controllers;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // 1. READ: Show all students
    public function index()
    {
        $students = Student::latest()->get();
        return view('students.index', compact('students'));
    }

    // 2. CREATE (Form): Show add student page
    public function create()
    {
        return view('students.create');
    }

    // 3. CREATE (Action): Save student to database
    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:students,email',
            'course' => 'required|string|max:255',
        ]);

        Student::create([
            'name'   => $request->name,
            'email'  => $request->email,
            'course' => $request->course,
        ]);

        return redirect()->route('students.index')->with('success', 'Student added successfully!');
    }

    // 4. UPDATE (Form): Show edit student page
    public function edit($id)
    {
        $student = Student::findOrFail($id);
        return view('students.edit', compact('student'));
    }

    // 5. UPDATE (Action): Update student in database
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:students,email,' . $student->id,
            'course' => 'required|string|max:255',
        ]);

        $student->update([
            'name'   => $request->name,
            'email'  => $request->email,
            'course' => $request->course,
        ]);

        return redirect()->route('students.index')->with('success', 'Student updated successfully!');
    }

    // 6. DELETE: Remove student from database
    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted successfully!');
    }
}
