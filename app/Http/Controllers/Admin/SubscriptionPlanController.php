<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\SubscriptionPlans as Plan;
use App\Models\User;
use Illuminate\Http\Request;

class SubscriptionPlanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $condition = 'id>0';
        if(!empty($request->query('query'))){
            $query = $request->query('query');
            $condition = " (name like '%$query%')";
        }
        
        $plans = Plan::whereRaw($condition)->orderby('id', 'desc')->paginate(10)->withQueryString();
        if(Auth::user()->user_type == 1)
        return view('admin.subscription-plans.list_n_grid',compact('plans'));
        else
        return view('admin.subscription-plans.list_n_grid_agency',compact('plans'));
       
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $status = Plan::STATUS; 
        return view('admin.subscription-plans.create',['status'=>$status]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'base_price' => 'required',
            'special_price' => 'required',
            'job_limit' => 'required',
            'tradesman_limit' => 'required',
            'description'=>'required',
            'status'=>'required',
            'color'=>'required',
            'icon'=>'required',
        ]);     
        $input =    $request->all(); 
        $input['duration'] = 1;
        if($request->hasfile('icon'))
        {
            $fileName = time().'.'.$request->icon->extension();
            $request->icon->move(public_path('uploads/icons'), $fileName);
            $input['icon'] = 'uploads/icons/'.$fileName;
        }
        Plan::create($input);
        return redirect('plans')->with('success', 'Subscription plan has been created successfully!');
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
        $model = Plan::find($id);
        return view('admin.subscription-plans.edit',
        [
            'model'=>$model,
            'status' =>Plan::STATUS
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $model  = Plan::find($id);
        $validator =  $request->validate([
            'name' => 'required|unique:subscription_plans,name,'.$model->id,
            'base_price' => 'required',
            'special_price' => 'required',
            'job_limit' => 'required',
            'tradesman_limit' => 'required',
            'description'=>'required',
            'status'=>'required',
            'color'=>'required',
            'icon'=>'required',
        ]);
        $input     = $request->all();
        //echo'<pre>';print_r($request->hasfile('icon'));die;
        if($request->hasfile('icon'))
        {
            $fileName = time().'.'.$request->icon->extension();
            $request->icon->move(public_path('uploads/icons'), $fileName);
            $input['icon'] = 'uploads/icons/'.$fileName;
        }else{
            $input['icon'] = $model->icon;
        }
        $model->update($input);
        return redirect('plans')->with('success', 'Subscription plan has been updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $model  = Plan::find($id);       
        if ($model->delete()) {           
            return response()->json(['status' => true,'User deleted successfully']);
        } else {
            return response()->json(['status' => false,'message'=>'Unable to delete this user, As there is quotation']);
        }
    }
    public function activateSubscription(Request $request){
        $model = Plan::find($request->id);
        if($model->status == 0)
            $model->status = 1;
        else
            $model->status = 0;
        $model->save();
       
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
        $condition = 'id>0';
        if($searchValue){
             $condition = " (name like '%$searchValue%')";
        }
        $totalRecords = Plan::select('count(*) as allcount')->count();

       $totalRecordswithFilter = Plan::select('count(*) as allcount')->whereRaw($condition)->count();

        $collection = Plan::orderBy($columnName,$columnSortOrder)
            ->whereRaw($condition)
            ->select('subscription_plans.*')
            ->skip($start)
            ->take($rowperpage)
            ->get();

        foreach ($collection as $key => $value) {
            $buttons = '';          
            if ($user->can('admin-plans-update')) {
                $buttons .= ' <a  href="' . route("plans.edit", $value->id) . '"><i class="skill-table-action bi-pencil-square "></i></a>';
            }
            if ($user->can('admin-plans-delete')) {
                $buttons .= ' <button type="button" class="btn btn-icon btn-sm btn-color-dark" onclick="deleteRecord(' . $value->id . ')"><i class="skill-table-action bi-trash3-fill"></i>';
            }
            $data_arr[] = array(
              "id" => $value->id,
              "name" => $value->name,
              "base_price" => $value->base_price,
              "status" => Plan::STATUS[$value->status],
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
