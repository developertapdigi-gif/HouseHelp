<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\SkillCategory;

class SkillCategoriesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $skill_categories = SkillCategory::paginate(10);
        return view('admin.skill-categories.index',['data'=>$skill_categories]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $status = SkillCategory::getStatus();
        //print_r($status);die;
        return view('admin.skill-categories.create',['status'=>$status]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'status' => 'nullable',
        ]);
        $request->except(['_token', '_method']);
        $input = $request->all();
        $model = SkillCategory::create($input);

        return redirect('supanel/skill-categories')->with('success', 'Skill Categories has been created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $model = SkillCategory::where('id',$id)->get();
        return view('admin.skill-categories.show')->with(['model'=>$model[0]]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $model = SkillCategory::find($id);
        return view('admin.skill-categories.update',
            [
            'model'=>$model,
            'status' => $model->getStatus()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $model  = SkillCategory::find($id);
        $validator =  $request->validate([
            'name' => 'required',
        ]);
        $input       = $request->all();
        $model->update($input);
        return redirect('supanel/skill-categories')->with('success', 'Skill Category has been updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $model = SkillCategory::find($id)->delete();
         return redirect()
              ->route('supanel.skill-categories.index')
              ->with('warning', 'Skill Category has been deleted successfully!');
    }
}
