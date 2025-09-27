<?php

namespace App\Http\Controllers;

use App\Models\UploadFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UploadFileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $files = DB::table("upload_files")->get();
        return view("img_gallary.index", ["images"=> $files]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view("img_gallary.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            "image_path"=> "required",
        ],[
            "image_path.required"=>"You must have to choose image"
        ]);

       $images = $request->file("image_path");
       foreach ($images as $image) {
            $fileName = md5(rand(100000000,9999999)). '.' .$image->getClientOriginalExtension();
            $image->move(public_path('upload'), $fileName);
            DB::table('upload_files')->insert([
                'image_path'=> $fileName,
            ]);
       }
       return redirect()->back()->with('success','File Uploaded Successfully!');
       

    }

    /**
     * Display the specified resource.
     */
    public function show(UploadFile $uploadFile)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(UploadFile $uploadFile)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, UploadFile $uploadFile)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(UploadFile $uploadFile)
    {
        //
    }
}
