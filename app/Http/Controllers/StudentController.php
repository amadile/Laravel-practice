<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    //
    public function addData(){
        // uSING Eloquent ORM to add data to the students table
        $item=new Student();
        $item->name = 'Leonard Mugisha';
        $item->email = 'manfrommakerere@gmail.com';
        $item->age = 36;
        $item->date_of_birth = '1989-01-01';
        $item->gender = 'm';
        $item->save(); // Save the new student to the database
        return response()->json(['message' => 'Data added successfully', 'student' => $item]);

        // DB::table('students')->insert([
        //     [
        //         'name' => 'Vinka',
        //         'email' => 'vinka@gmail.com',
        //         'age' => 36,
        //         'date_of_birth' => '1989-01-01',
        //         'gender' => 'f'
        //     ],
        //     [
        //         'name' => 'Kitaka',
        //         'email' => 'kitaka@gmail.com',
        //         'age' => 30,
        //         'date_of_birth' => '1997-01-01',
        //         'gender' => 'm'
        //     ],
        //     [
        //         'name' => 'Navio',
        //         'email' => 'navio@gmail.com',
        //         'age' => 37,
        //         'date_of_birth' => '1979-01-01',
        //         'gender' => 'm'
        //     ],
        //     [
        //         'name' => 'Azawi',
        //         'email' => 'azawi@gmail.com',
        //         'age' => 29,
        //         'date_of_birth' => '1999-01-01',
        //         'gender' => 'f'
        //     ]
        // ]);
        // return response()->json(['message' => 'Data added successfully']);
    }

    public function getData(){
        // $items = DB::table('students')->get();
        // Using Eloquent ORM to retrieve all students
        // $items = Student::select('id', 'name')
        // ->find(3); // Retrieve the student with ID 1
        
        // $items=Student::all(); // Retrieve all students
        // $items=Student::onlyTrashed()->get(); // Retrieve all soft-deleted students
        $items=Student::withTrashed()->get(); // Retrieve all students including soft-deleted ones
        return $items;
    }

    public function updateData(){
        // DB::table('students')->where('id', 1)->update([
        //     'name' => 'Amadile Majid',
        // ]);
        // return response()->json(['message' => 'Data updated successfully']);
        
        $item=Student::find(6);
        $item->name = 'Dragon Master';
        $item->age = 300; // Example of updating the age
        $item->update(); // Update the student's name
        return 'Updated successfully';
    }

    public function deleteData(){
        // DB::table('students')->where('id', 1)->delete();
        // return response()->json(['message' => 'Data deleted successfully']);
        // Using Eloquent ORM to delete a student
        $item = Student::findOrFail(2);
        $item->delete(); // Delete the student from the database
        return response()->json(['message' => 'Data deleted successfully']);
    }

    public function whereConditions(){
        // Example of using where condition to retrieve students
        $students = Student::where('age', '>', 20)
        ->orWhere('id', '>', 4)
        ->get();
        return $students;
    }
}
