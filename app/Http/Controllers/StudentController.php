<?php

namespace App\Http\Controllers;
use Illuminate\Http\validate;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\StudentClass;

class StudentController extends Controller
{

    public function index(Request $request)
    {
        $classes = StudentClass::all();
        $students = Student::with('studentClass');

        if ($request->filled('class')) {
            $students->where('student_class_id', $request->class);
        }

        if ($request->filled('search')) {
            $students->where('name', 'like', '%' . $request->search . '%');
        }

        return view('students.index', [
            'students' => $students->paginate(10),
            'classes' => $classes,
        ]);
    }

    
   public function create()
    {
        $student_class = StudentClass::all();
        return view('students.create', compact('student_class'));
    }

   public function store(Request $request)
    {
        $validated = $request->validate([
           'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'student_class_id' => 'required|exists:student_classes,id',
        ]);

        Student::create($validated);

        return redirect()->route('students.index')->with('success', 'Student added successfully!');
    }

        public function edit(Student $student)
        {
            $classes = StudentClass::all(); // Load all classes
            return view('students.edit', compact('student', 'classes'));
        }

   public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'string|max:255',
            'email' => 'email',
            'student_class_id' => 'exists:student_classes,id',
        ]);

        $student->update($request->all());

        return redirect()->route('students.index')->with('success', 'student updated successfully!');
    }
   public function destroy(Student $student)
        {
            $student->delete();
            return redirect()->route('students.index')->with('success', 'student deleted successfully!');
        }
}
