<?php

namespace App\Http\Controllers;
use App\Models\Teachers;
use Illuminate\Http\Request;

class TeachersController extends Controller
{
    //
    public function index(){
        return Teachers::all();
    }

    public function add(){
        $item = new Teachers();
        $item->name = 'New Teacher';
        $item->save(); // Save the new teacher to the database
        return response()->json(['message' => 'Teacher added successfully', 'teacher' => $item]);
    }

    public function show($id){
        $item=Teachers::findOrFail($id);
        return $item;
    }

    public function update($id){
        $item = Teachers::findOrFail($id);
        $item->name = 'Updated Teacher Name';
        $item->save(); // Update the teacher's name
        return response()->json(['message' => 'Teacher updated successfully', 'teacher' => $item]);
    }

    public function delete($id){
        $item = Teachers::findOrFail($id);
        $item->delete(); // Delete the teacher from the database
        return response()->json(['message' => 'Teacher deleted successfully']);
    }
}
