<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class CourseController
{
    public function index(){
        $post=Course::with(['students'])->get();
        return response()->json($post);
    }













    public function show($id){
        $post=Course::find($id);
        if(!$post){
            return response()->json([
                "message"=>'همچین پستی پیدا نشد',
            ],404);
        }

        return response()->json($post);
    }




















    public function store(Request $request){

        $validator=Validator::make($request->all(),[
            'title'=>'required|string',
            'slug'=>'required|string|unique:courses,slug',
            'description'=>'required|string|max:255',
            'image'=>'file|image|mimes:jpg,png|max:10',
        ]);

        if($validator->fails()){
            return response()->json(['errors'=>$validator->errors()],422);
        }

        $file=$request->file('image');
        $uniqueName=Str::uuid().'_'.round(microtime(true),1000).'.'.$file->getClientOriginalExtension();

        $file->storeAs('uploads',$uniqueName,'public');

        $post=Course::create([
            "title"=>$request->title,
            "slug"=>$request->slug,
            "description"=>$request->description,
            "image"=>$uniqueName,
        ]);
        return response()->json([
            "message"=>'ثبت رکورد جدید با موفقیت انجام شد',
            "post"=>$post
        ],201);
    }

    public function update(Request $request,$id){
        $post=Course::find($id);
        if(!$post){
            return response()->json([
               "message"=>'همچین پستی پیدا نشد',
            ],404);
        }

        $post->update([
           "title"=> $request->title,
           "slug"=> $request->slug,
           "description"=> $request->description,
        ]);

        return response()->json([
            "message"=>'ویرایش با موفقیت انجام شد',
            "post"=>$post
        ],201);
    }

    public function destroy($id){
        $post=Course::find($id);
        if(!$post){
            return response()->json([
                "message"=>'همچین پستی پیدا نشد',
            ],404);
        }

        $post->delete();
        return response()->json(["message"=>'رکورد مورد نظر با موفقیت از جدول حذف شد']);
    }


}
