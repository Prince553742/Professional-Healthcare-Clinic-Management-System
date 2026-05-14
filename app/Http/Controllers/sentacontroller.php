<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index() {
        $students = Student::latest()->paginate(10);
        return view('dashboard', compact('student'));
    }

    public function create() {
        return view ('create');
    }

    public function edit($id) {
        $student = Student::findorFail($id);
        return redirect('edit', compact('student'));
    }

    public function destroy($id) {
        $student = Student::findorFail($id);
        $student->delete();
        return redirect('/dashboard', compact('student'));
    }

    public function store(Request $request) {
        $request->validate ([
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:students, email',
            'course'=>'required|string|max:255',
            'year_level'=>'required|integer|min:1|max:4',
        ]);

        Student::create($request->all());
        return redirect('/dashboard')->with('success', 'added student');
    }

    public function update(Request $request, $id) {
        $student = Student::findorFail($id);
        $request->validate ([
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:students, email' . $id,
            'course'=>'required|string|max:255',
            'year_level'=>'required|integer|min:1|max:4',
        ]);

        $student->update($request->all());
        return redirect('/dashboard');
    }
}