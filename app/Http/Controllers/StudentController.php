<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Career;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index() {
        $students = Student::with('career')->orderBy('name')->paginate(10);
        return view('students.index', compact('students'));
    }

    public function create() {
        $careers = Career::orderBy('name')->get();
        return view('students.create', compact('careers'));
    }

    public function store(Request $r) {
        $data = $r->validate([
            'name'      => ['required','string','max:100'],
            'email'     => ['required','email','max:150','unique:students,email'],
            'semester'  => ['required','integer','between:1,12'],
            'career_id' => ['required', Rule::exists('careers','id')],
        ]);
        Student::create($data);
        return redirect()->route('students.index')->with('success','Estudiante registrado.');
    }

    public function edit(Student $student) {
        $careers = Career::orderBy('name')->get();
        return view('students.edit', compact('student','careers'));
    }

    public function update(Request $r, Student $student) {
        $data = $r->validate([
            'name'      => ['required','string','max:100'],
            'email'     => ['required','email','max:150','unique:students,email,'.$student->id],
            'semester'  => ['required','integer','between:1,12'],
            'career_id' => ['required', Rule::exists('careers','id')],
        ]);
        $student->update($data);
        return redirect()->route('students.index')->with('success','Estudiante actualizado.');
    }

    public function destroy(Student $student) {
        $student->delete();
        return redirect()->route('students.index')->with('success','Estudiante eliminado.');
    }
}
