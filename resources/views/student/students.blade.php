<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    function index (){
        return view('student.index');
    }
    function create (){
        return view('student.create');
    }
    function save (Request $request){
        return "Student Name is ".$request->name." and Student Email is ".$request->email;
    }
    function find (){
        return "I am finding student data";
    }
 

}
