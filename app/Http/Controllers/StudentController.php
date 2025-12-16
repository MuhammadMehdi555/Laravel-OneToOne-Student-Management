<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Contact;
class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query=Student::with('contact');
        if($request->has('search') && $request->search != ''){
            $query=$query->where('name','like','%'.$request->search.'%');
        }
        $students=$query->get();
        return view('dashboard',compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $student=Student::create($request->only([
            'name','email','gender','dob','status'
        ]));
        $student->contact()->create($request->only([
            'number','address','city','country'
        ]));
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $status=$request->status;
        $student=Student::find($id);
        $student->status=$status;
        $student->update();
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $student=Student::findOrFail($id);
        $student->delete();
        return redirect()->back();
    }
}
