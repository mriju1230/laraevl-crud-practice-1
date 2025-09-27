<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DevloperController extends Controller
{
    public function index(){
        $data = DB::table("devlopers") 
        -> get();
        return view("dev.index", ["developers" => $data]);
    }
    public function create(){
        return view("dev.create");
    }
    public function store(Request $request){
        // store db
        DB::table("devlopers")->insert([
            "name" => $request->name,
            "age"=> $request->age,
            "location"=> $request->location,
            "skill"=> $request->skill,
            "created_at" => now(),
            "updated_at"=> now()
        ]);

        return redirect("/dev");
    }
    public function show($id){
        
        $datas =DB::table("devlopers")
        ->where("id", $id)
        ->first();
        return view("dev.show", ["dev" => $datas]);
    }

    public function destroy($id){
        DB::table("devlopers")
        ->where("id", $id)
        ->delete();
        return back();
    }

    public function edit($id){
        $data = DB::table("devlopers")
        ->where("id", $id)
        ->first();
        return view("dev.edit",["dev" => $data]);
    }

    public function update(Request $request, $id){
        DB::table("devlopers")
        ->where("id",$id)
        ->update([
            "name"=> $request->name,
            "age" => $request->age,
            "location"=> $request->location,
            "skill" => $request->skill
        ]);

        return back();
    }
}
