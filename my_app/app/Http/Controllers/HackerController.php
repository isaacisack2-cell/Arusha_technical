<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hacker;

class HackerController extends Controller
{

    public function insert_profile(){
        Hacker::create([
            'name' => 'Isaac Isack',
            'age'  =>  20,
            'languages' => 'php,javascript,python'
        ]);
        return 'Data inserted into database';
    }

    public function show_profile(){
        /* $hacker_data = [
            "name" => "isaac isack",
            "age" => 20,
            "languages" => [
                "php"=>"laravel",
                "javascript"=>"react",
                "python"=>"Django/Flask",
                "java"=>"aspring",
                "sql" => "sqllite"
                ]
            ];*/

        $hacker = Hacker::all();
        return view('hacker_profile_site',['hacker' => $hacker]);
    }

    public function register_hacker(){
        return view('register_hacker');
    }

    public function save_hacker(Request $request){
        Hacker::create([
            'name'  =>  $request->input('name'),
            'age'   =>  $request->input('age'),
            'languages' =>  $request->input('languages')
        ]);

        return redirect('/hacker-profile');
    }
}
