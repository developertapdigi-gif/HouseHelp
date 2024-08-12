<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Job;
use App\Models\SkillCategory;
use App\Models\User;

class JobController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('frontend.job.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $status = Job::STATUS;
        $categories =SkillCategory::getAllSkillCategory();
        $agencies = User::getAgencyList();
        return view('frontend.job.create',['status'=>$status,'categories'=>$categories,'agencies'=>$agencies]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {        
        $request->validate([
            'image'=> ['required','image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
            'title'=>'required',
            'agency_id'=> 'required',
            'skill_category'=> 'required',
            'experiance_range'=> 'required',
            'number_of_employees'=> 'required',
            'location'=> 'required',
            'start_date'=> 'required',
            'end_date'=> 'required',
            'minimum_price'=> 'required',
            'maximum_price'=> 'required'
        ]);
        $input = $request->all();
        if($request->hasfile('image'))
        {
            $fileName = time().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/jobs'), $fileName);
            $input['image'] = 'uploads/jobs/'.$fileName;
        }
        $model = Job::create($input);
        return redirect('/job')->with('success', 'Job has been created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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
}
