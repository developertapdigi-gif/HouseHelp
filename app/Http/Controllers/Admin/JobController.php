<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use App\Mail\ApproveJobPost;
use Illuminate\Http\Request;
use App\Models\Job;
use App\Models\SkillCategory;
use App\Models\User;
use Carbon\Carbon;

class JobController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $condition = 'id>0';
        $currentDate = date('Y-m-d'); 
        if(!empty($request->query('query'))){
            $query = $request->query('query');
            $condition .= " and (name title '%$query%' or location like '%$query%') ";
        }
        if($request->status){
            if($request->type == "new"){
                $condition .= " and id>0";
            }else{
                //$condition .= " and status = {$request->status}";
                if($request->type == "ongoing"){                     
                    $condition .= " and start_date <= '$currentDate' and end_date >= '$currentDate'";
                }elseif($request->type == "upcoming"){                     
                    $condition = " start_date > '$currentDate'";
                }elseif($request->type == "completed"){                     
                    $condition = " end_date < '$currentDate'";
                }
                
            }
            
        }
        $jobs = Job::whereRaw($condition)->orderby('id', 'desc')->paginate(10)->withQueryString();       
        
        return view('admin.job.list_n_grid',compact('jobs'));
        
    }
    public function gridIndex(){
        $user = Auth::user();
        if($user->user_type == User::ROLE['agency']){
            $condition = " (agency_id = '$user->id')";
        }elseif($user->user_type == User::ROLE['admin']){
            $condition = "(status != 0)";
        }
        $model = DB::table('tasks')->whereRaw($condition)->paginate(10);
       // print_r(count($model));die;
        return view('admin.job.grid-index',['model'=> $model,'count'=>count($model)]);
    }

    public function gridOngoingIndex(){
        $user = Auth::user();
        if($user->user_type == User::ROLE['agency']){
            $condition = " (agency_id = '$user->id')";
        }elseif($user->user_type == User::ROLE['admin']){
            $condition = "(status != 0)";
        }
        $currentDate = date('Y-m-d');  
        $condition .= "(start_date <= '$currentDate' and end_date >= '$currentDate')";
        $model = DB::table('tasks')->whereRaw($condition)->paginate(10);
       // print_r(count($model));die;
        return view('admin.job.grid-index',['model'=> $model,'count'=>count($model)]);
    }

    public function upcoming(){
        return view('admin.job.upcoming');
    }
    public function ongoing(){
        return view('admin.job.ongoing');
    }
    public function completed(){
        return view('admin.job.completed');
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $status = Job::STATUS;
        $categories =SkillCategory::getAllSkillCategory();
        $agencies = User::getAgencyList();
        $experience_range = Job::EXPERIENCE_RANGE;
        return view('admin.job.create',['experience_range'=>$experience_range,'status'=>$status,'categories'=>$categories,'agencies'=>$agencies]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'image'=> ['nullable','image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
            'title'=>'required',
            'skill_category'=> 'required',
            'agency_id'=> 'required',
            'experiance_range'=> 'required',
            'number_of_employees'=> 'required',
            'location'=> 'required',
            'start_date'=> 'required|date',
            'end_date'=> 'required|date|after:start_date',
            'minimum_price'=> 'required',
            'maximum_price'=> 'required|gt:minimum_price'
        ],
        [
            'start_date.after' => 'Please select current date or greater than current date',
            'end_date.after' => 'Please select greater than Start Date',
        ]);
        $input = $request->all();
        $input['start_date'] = date("Y-m-d H:i:s", strtotime($request->start_date));
        $input['end_date'] = date("Y-m-d H:i:s", strtotime($request->end_date));
        $input['agency_id'] =Auth::user()->id;
        if($request->hasfile('image'))
        {
            $fileName = time().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/jobs'), $fileName);
            $input['image'] = 'uploads/jobs/'.$fileName;
        }
        $model = Job::create($input);
        return redirect('job')->with('success', 'Job has been created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $model = Job::find($id);
        return view('admin.job.show')->with(['model'=>$model]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $model = Job::find($id);
        $status = Job::STATUS;
        $experience_range = Job::EXPERIENCE_RANGE;
        $categories =SkillCategory::getAllSkillCategory();
        $agencies = User::getAgencyList();
        return view('admin.job.update',
            [
            'model'=>$model,
            'experience_range'=>$experience_range,
            'status'=>$status,
            'categories'=>$categories,
            'agencies'=>$agencies
            ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $model  = Job::find($id);
        $request->validate([
            'title'=>'required',
            'skill_category'=> 'required',
            'experiance_range'=> 'required',
            'number_of_employees'=> 'required',
            'location'=> 'required',
            'start_date'=> 'required|date',
            'end_date'=> 'required|date|after:start_date',
            'minimum_price'=> 'required',
            'maximum_price'=> 'required|gt:minimum_price'
        ],
        );
        //echo'<pre>';print_r($request->all());die;

        $input       = $request->all();
        if($request->hasfile('image'))
        {

            $fileName = time().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/jobs'), $fileName);
            $input['image'] = 'uploads/jobs/'.$fileName;
        }else{
            $input['image'] = $model->image;
        }
        $model->update($input);
        return redirect('job')->with('success', 'Job has been updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        if(Auth::user()->user_type == User::ROLE['admin']){
            $model = Job::find($id);
            $model->delete();
        }
        return response()->json(['data' => true]);
    }
    public function approveJob(Request $request){
        $model = Job::find($request->id);
        $model->status = 2;
        $model->save();
        /* Send email to Agency*/
        $name = $model->agency->agency_name;
        $agency_email = $model->agency->email;
        Mail::to($agency_email)->send(new ApproveJobPost($name));
        return response()->json(['status' => true]);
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
        $userType = User::ROLE['admin'];
       // $condition = '';      
        if($user->user_type == User::ROLE['agency']){
            $condition = " (agency_id = '$user->id')";
        }elseif($user->user_type == User::ROLE['admin']){
            $condition = "(status != 0)";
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

            if($value->status==1){
                $buttons .= '<button type="button" class="btn btn-icon btn-sm btn-color-dark" onclick="approveJob(' . $value->id . ')"><i class="skill-table-action fas fa-check"></i></button>';
            }
            $buttons .= ' <a class="btn btn-icon btn-sm btn-color-dark" href="' . route("job.show", $value->id) . '"><i class="skill-table-action fas fa-eye"></i></a>';
            $buttons .= ' <a class="btn btn-icon btn-sm btn-color-dark" target="_blank" href="http://maps.google.com/maps?q='.urlencode($value->location).'"><i class="skill-table-action bi bi-geo-alt-fill"></i></a>';    
            $buttons .= ' <a class="btn btn-icon btn-sm btn-color-dark" href="' . route("job.edit", $value->id) . '"><i class="skill-table-action fas fa-edit"></i></a>';
            $buttons .= ' <button type="button" class="btn btn-icon btn-sm btn-color-dark" onclick="deleteRecord(' . $value->id . ')"><i class="skill-table-action fas fa-trash"></i>';
            
            $data_arr[] = array(
              "id" => $value->title,
              "start_date" => date('Y-m-d',strtotime($value->start_date)),
              "end_date" => date('Y-m-d',strtotime($value->end_date)),
              'location'=>$value->location,
              //"skill_category"=> $value->skill->name,
              "number_of_employees"=> $value->number_of_employees,
              'payment'=>'NA',
              "status"=>Job::STATUS[$value->status],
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
  ///////////Upcoming data //////////////
    public function fetchUpcomingData(Request $request){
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
        $currentDate = date('Y-m-d');  
        $condition = "(start_date > '$currentDate')";
        if($user->user_type == User::ROLE['agency']){
            $condition .= "and (agency_id = '$user->id')";
        }else{
            $condition .= "and (status = 1 or status =2)";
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

            if($value->status==1){
                $buttons .= '<button type="button" class="btn btn-icon btn-sm btn-color-dark" onclick="approveJob(' . $value->id . ')"><i class="skill-table-action fas fa-check"></i></button>';
            }
            $buttons .= ' <a class="btn btn-icon btn-sm btn-color-dark" href="' . route("job.show", $value->id) . '"><i class="skill-table-action fas fa-eye"></i></a>';
            $buttons .= ' <a class="btn btn-icon btn-sm btn-color-dark" href="target="_blank" href="http://maps.google.com/maps?q='.urlencode($value->location).'"><i class="skill-table-action bi bi-geo-alt-fill"></i></a>';    
            $buttons .= ' <a class="btn btn-icon btn-sm btn-color-dark" href="' . route("job.edit", $value->id) . '"><i class="skill-table-action fas fa-edit"></i></a>';
            $buttons .= ' <button type="button" class="btn btn-icon btn-sm btn-color-dark" onclick="deleteRecord(' . $value->id . ')"><i class="skill-table-action fas fa-trash"></i>';
            
            $data_arr[] = array(
              "id" => $value->title,
              "start_date" => date('Y-m-d',strtotime($value->start_date)),
              "end_date" => date('Y-m-d',strtotime($value->end_date)),
              'location'=>$value->location,
              //"skill_category"=> $value->skill->name,
              "number_of_employees"=> $value->number_of_employees,
              'payment'=>'NA',
              "status"=>Job::STATUS[$value->status],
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
    ////////////////Ongoing Data ///////////////
    public function fetchOngoingData(Request $request){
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
        $currentDate = date('Y-m-d');  
        $condition = "(start_date <= '$currentDate' and end_date >= '$currentDate')";
        if($user->user_type == User::ROLE['agency']){
            $condition .= "and (agency_id = '$user->id')";
        }else{
            $condition .= "and (status =2)";
        }
        //print_r($condition);die;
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

            if($value->status==1){
                $buttons .= '<button type="button" class="btn btn-icon btn-sm btn-color-dark" onclick="approveJob(' . $value->id . ')"><i class="skill-table-action fas fa-check"></i></button>';
            }
            $buttons .= ' <a class="btn btn-icon btn-sm btn-color-dark" href="' . route("job.show", $value->id) . '"><i class="skill-table-action fas fa-eye"></i></a>';
            $buttons .= ' <a class="btn btn-icon btn-sm btn-color-dark" href=""><i class="skill-table-action bi bi-geo-alt-fill"></i></a>';    
            $buttons .= ' <a class="btn btn-icon btn-sm btn-color-dark" href="' . route("job.edit", $value->id) . '"><i class="skill-table-action fas fa-edit"></i></a>';
            $buttons .= ' <button type="button" class="btn btn-icon btn-sm btn-color-dark" onclick="deleteRecord(' . $value->id . ')"><i class="skill-table-action fas fa-trash"></i>';
            
            $data_arr[] = array(
              "id" => $value->title,
              "start_date" => date('Y-m-d',strtotime($value->start_date)),
              "end_date" => date('Y-m-d',strtotime($value->end_date)),
              'location'=>$value->location,
              //"skill_category"=> $value->skill->name,
              "number_of_employees"=> $value->number_of_employees,
              'payment'=>'NA',
              "status"=>Job::STATUS[$value->status],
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
    ///////////Completed data //////////////
    public function fetchCompletedData(Request $request){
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
        $currentDate = date('Y-m-d');  
        $condition = "(end_date < '$currentDate')";
        if($user->user_type == User::ROLE['agency']){
            $condition .= "and (agency_id = '$user->id')";
        }else{
           // $condition .= "and (status =2)";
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

            if($value->status==1){
                $buttons .= '<button type="button" class="btn btn-icon btn-sm btn-color-dark" onclick="approveJob(' . $value->id . ')"><i class="skill-table-action fas fa-check"></i></button>';
            }
            $buttons .= ' <a class="btn btn-icon btn-sm btn-color-dark" href="' . route("job.show", $value->id) . '"><i class="skill-table-action fas fa-eye"></i></a>';
            $buttons .= ' <a class="btn btn-icon btn-sm btn-color-dark" target="_blank" href="http://maps.google.com/maps?q='.urlencode($value->location).'"><i class="skill-table-action bi bi-geo-alt-fill"></i></a>';    
            $buttons .= ' <a class="btn btn-icon btn-sm btn-color-dark" href="' . route("job.edit", $value->id) . '"><i class="skill-table-action fas fa-edit"></i></a>';
            $buttons .= ' <button type="button" class="btn btn-icon btn-sm btn-color-dark" onclick="deleteRecord(' . $value->id . ')"><i class="skill-table-action fas fa-trash"></i>';
            
            $data_arr[] = array(
              "id" => $value->title,
              "start_date" => date('Y-m-d',strtotime($value->start_date)),
              "end_date" => date('Y-m-d',strtotime($value->end_date)),
              'location'=>$value->location,
              //"skill_category"=> $value->skill->name,
              "number_of_employees"=> $value->number_of_employees,
              'payment'=>'NA',
              "status"=>Job::STATUS[$value->status],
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
