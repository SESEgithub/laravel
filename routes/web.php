<?php


use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

//example route to return view or html page
Route::get('/', [HomeController::class, 'index']);

//route for calling all the resources of the JobController methods
Route::get("jobs/share", [JobController::class, 'share']);

Route::resource("jobs", JobController::class);


//example routees to return resources of the jobs view by calling the method separtely
/*
 Route::get('/jobs/create', [JobController::class, 'CREATE']);

 Route::get("/jobs", [JobController::class, 'index']);

 Route::get('/jobs/{id}', [JobController::class, 'show']);

 Route::post('/jobs', [JobController::class, 'store']);
*/

//example route to return the request details and the commented code snippet is for navigating to the other view or html page by accepting the url from the other route
Route::get("/test", function (Request $request) {
    // $url = route('jobs');
    // return "<a href='$url'>Click Here To Go To The Jobs</a>";

    return [
        'method' => $request->method(),
        'url' => $request->url(),
        'path' => $request->path(),
        'ip' => $request->ip(),
        'userAgent' => $request->userAgent(),
        'header' => $request->header()
    ];
});

//example route to return user information
Route::get("/api/json", function () {
    return [
        "name " => "Seid Endris",
        "Age " => 22,
        "Department " => "Software Engineering",
        "Status " => "Pass/Promotted",
    ];
});

//example route to return the id from the dynamic path
Route::get("/posts/{id}", function (string $id) {
    return "post--" . $id;
});

//example route to return the id from the dynamic path with validation of the value 
Route::get("/posts/{pid}/comments/{cid}", function (string $pid, string $cid) {
    return "post--" . $pid . "  &&   comment--" . $cid;
})->whereAlphaNumeric('cid');

//example route to return the params from the dynamic path
Route::get('/users', function (Request $request) {
    return $request->all();
    // return $request->has('name');
    // return $request->input('name');
    // return $request->except('name');
});

//example route to return  response as string
Route::get('/response', function () {
    return response('response from server returned');
});

//example route to return  response in json format and setting data to cookie
Route::get('/response/json', function () {
    return response()->json([
        "name " => "Seid Endris",
        "Age " => 22,
        "Department " => "Software Engineering",
        "Status " => "Pass/Promotted",
    ])->cookie('user', 'seid');
});

//example route to return  downloadable response 
Route::get('/download', function () {
    return response()->download(public_path('favicon.ico'));
});

//example route to read  data from cookie
Route::get('/read-data', function (Request $request) {
    $cookieValue = $request->cookie('user');
    return response()->json(['cookie' => $cookieValue]);
});
