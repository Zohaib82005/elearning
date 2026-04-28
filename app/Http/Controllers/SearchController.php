<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request)
{
    $courses = Course::query()
        ->when($request->title, function($q) use ($request){
            $q->where('title','LIKE','%'.$request->title.'%');
        })
        ->when($request->category, function($q) use ($request){
            $q->where('category_id',$request->category);
        })
        ->get();

    return view('courses.index', compact('courses'));
}
}
