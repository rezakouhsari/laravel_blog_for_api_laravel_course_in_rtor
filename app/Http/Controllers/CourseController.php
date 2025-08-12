<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CourseController
{
    public function index(){
        $post=Course::all();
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

    public function store(Request $request){
        $post=Course::create([
            "title"=>$request->title,
            "slug"=>$request->slug,
            "description"=>$request->description,
        ]);
        return response()->json([
            "message"=>'ثبت رکورد جدید با موفقیت انجام شد',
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
