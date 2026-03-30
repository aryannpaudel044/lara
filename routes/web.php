<?php

use App\Models\course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});
Route::get('/projects', function () {
    return view('projects');
});
Route::get('/skills', function () {
    return view('skills');
});
Route::get('/certificate', function () {
    return view('certified');
});
Route::get('/contact/touch', function () {
    $feedbacks = course::all();
    return view('contact.touch' ,compact('feedbacks'));
});
Route::get('/contact/feedback', function () {
    return view('contact.feedback');
});
Route::post('/contact/store', function (Request $request) {

    $cource = new course();
    $cource->name = $request->name;
    $cource->Discription = $request->discription;
    $cource->Gender = $request->gender;
    $cource->save();
    return redirect('/contact/feedback');
});
