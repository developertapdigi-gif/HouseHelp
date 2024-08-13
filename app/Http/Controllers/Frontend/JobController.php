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

    public function fetchData(Request $request){
        $user = Auth::user();
        $data_arr = array();
        $draw = $request->get('draw');
        $start = $request->get("start");
        $rowperpage = $request->get("length"); // Rows display per page
        $columnIndex_arr = $request->get('order');
        $columnName_arr = $request->get('columns');
        $order_arr = $request->get('order');
        $search_arr = $request->get('search');
        $columnIndex = $columnIndex_arr[0]['column']; // Column index
        $columnName = $columnName_arr[$columnIndex]['data']; // Column name
        $columnSortOrder = $order_arr[0]['dir']; // asc or desc
        $searchValue = $search_arr['value']; // Search value
        $userType = User::ROLE['agency'];
        $condition = "(agency_id = $user->id)";
        if($searchValue){
             $condition .= " and (first_name like '%$searchValue%' or email like '%$searchValue%')";
        }
        $totalRecords = Job::select('count(*) as allcount')
            ->whereRaw($condition)
            ->count();
        $totalRecordswithFilter = Job::select('count(*) as allcount')
                    ->whereRaw($condition)
                    ->count();
        $collection = Job::orderBy($columnName,$columnSortOrder)
           ->whereRaw($condition)
           ->select('tasks.*')
           ->skip($start)
           ->take($rowperpage)
           ->get();

        foreach ($collection as $key => $value) {
            $buttons = '';
            if ($user) {
                $buttons .= ' <a class="btn btn-icon btn-sm btn-color-dark" href="' . route("agent.show", $value->id) . '"><i class="fas fa-eye"></i></a>';
            }
            if ($user) {
                $buttons .= ' <a class="btn btn-icon btn-sm btn-color-dark" href="' . route("agent.edit", $value->id) . '"><i class="fas fa-edit"></i></a>';
            }
            if ($user) {
                $buttons .= ' <button type="button" class="btn btn-icon btn-sm btn-color-dark" onclick="deleteRecord(' . $value->id . ')"><i class="fas fa-trash"></i>';
            }
            /* $agency = 'N/A';
            if($value->agency){
                $agency = $value->agency->first_name.' '.$value->agency->last_name;
            } */
           print_r($value);die;
            $data_arr[] = array(
              "id" => $value->id,
              "first_name" => $value->first_name.' '.$value->last_name,
              "email" => $value->email,
              "mobile"=> $value->mobile,
              //"agency_id" => $agency,
              "created_at" =>Date(config('app.date_format'),strtotime($value->created_at)),
              "buttons"=>$buttons
            );
        }
        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordswithFilter,
            "aaData" => $data_arr
        );
        echo json_encode($response);
        exit;
    }
}
