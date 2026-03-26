<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TestController extends Controller
{
    public function showUsers(){
 $users=DB::table('users')->get();
 return view('test',['data'=>$users]);
 }
}
