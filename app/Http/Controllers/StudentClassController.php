<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\StudentClass;

class StudentClassController extends Controller
{

        public function index()
        {
            $classes = StudentClass::all();
            return view('studentclasses.index', compact('classes'));
        }

        public function create()
        {
            return view('studentclasses.create');
        }

        public function store(Request $request)
        {

            $request->validate([
                'name' => 'required|string|max:255',
            ]);

            StudentClass::create([
            'name' => $request->name,
            ]);


            return redirect()->route('studentclasses.index')->with('success', 'class added successfully!');
        }

        public function edit(StudentClass $studentclass)
        {
            return view('studentclasses.edit', compact('studentclass'));
        }

        public function update(Request $request, StudentClass $studentclass)
        {
            $request->validate([
                'name' => 'required|string|max:255',
            ]);

            $studentclass->update($request->all());

            return redirect()->route('studentclasses.index')->with('success', 'classes updated successfully!');
        }

      public function destroy(StudentClass $studentclass)
        {
            $studentclass->delete();
            return redirect()->route('studentclasses.index')->with('success', 'Class deleted successfully!');
        }


}
