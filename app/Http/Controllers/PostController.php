<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController
{

    public function index(){
        return 'index';
    }

    public function show($id){
        return 'show';
    }

    public function update(Request $request,$id){
        return 'update';
    }

    public function store(Request $request){
        return 'store';
    }

    public function delete($id){
        return 'delete';
    }



}
