<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TestController extends Controller
{

//   public function showUsers(){
//  $users=DB::table('users')
//            ->join('departments','users.department_id','=','departments.id')
//             ->get();

// //   $union=DB::          
//  return view('test',['data'=>$users]);
//  }

public function showUsers(){
    $users=DB::select("select * from users join departments on users.department_id=departments.id");
    return view('test',['data'=>$users]);
}

 public function addUser(Request $req){

    $user=DB::table('users')->insert(
       [ 'name'=>$req->name,
        'email'=>$req->email,
        'phone'=>$req->phone,
        'age'=>$req->age,]
    );
    if($user){
   echo "<h1>Data save</h1>";
    }else{
        echo "<h1>Data not save</h1>";
    }
 }

  
}