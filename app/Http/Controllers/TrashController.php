<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Contact;
class TrashController extends Controller
{
    public function trash(){
        $students=Student::onlyTrashed()->with('contact')->get();
        return view('trash',compact('students'));
    }
    public function forceDelete($id){
        $student=Student::onlyTrashed()->findOrFail($id);
        $student->forceDelete();
        return redirect()->back();
    }
    public function StudentRestore($id){
        $student=Student::onlyTrashed()->findOrFail($id);
        $student->restore();
        return redirect()->back();
    }
}
