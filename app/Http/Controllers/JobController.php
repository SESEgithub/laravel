<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class JobController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $title = 'Here Are The Available Jobs in Amanah';
        $jobs = [
            'Web Developer',
            'Software Engineer',
            'AI Model Trainer',
            'Data Analyst',
            'Database Designer',
            'Project Manager',
            'Graphics Designer',
        ];
        return view('jobs.index', compact('title', 'jobs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('jobs.creat');
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $name = $request->input('name');
        $role = $request->input('role');
        return "Name: $name, Role: $role";
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return "showing job $id";
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function share()
    {
        return 'thank you for sharing the  post';
    }
}
