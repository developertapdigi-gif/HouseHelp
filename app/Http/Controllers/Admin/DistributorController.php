<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use App\Models\User;
use App\Mail\DistributorPassword;
class DistributorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       return view('admin.distributor.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       return view('admin.distributor.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $validator =  $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|unique:users',
            'mobile' => 'required|unique:users',    
            'gst_number' => 'required|unique:users',       
            'user_type' => 'nullable',
            'profile_picture' => 'nullable',
            'comapany_name' => 'required',            
            'billing_address' => 'required',
            'pincode' => 'required', 
        ]);
        $input              = $request->all();
        $input['user_type'] = User::ROLE['distributor'];
        $input['status']    = 1;
        $input['password']  = Hash::make('apr_800#');
        if($request->hasfile('profile_picture'))
        {
            $fileName = time().'.'.$request->profile_picture->extension();
            $request->profile_picture->move(public_path('uploads/profile'), $fileName);
            $input['profile_picture'] = 'uploads/profile/'.$fileName;
        }
        $model = User::create($input);
        $model->assignRole('distributor');
        $token =Str::random(40);      
        DB::table('password_reset_tokens')->insert([
            'email' => $model->email,
            'token' => $token,
            'created_at' => Carbon::now()
        ]); 
        Mail::to($model->email)->send(new DistributorPassword($model->first_name,$token));
        return redirect('distributor')->with('success', 'Distributor has been created successfully!');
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
        if (!Auth::user()->can('admin-distributor-update')) {
           return redirect()->route('user.dashboard');
        }
        $model = User::find($id);
        return view('admin.distributor.update',
            [                
            'model'=>$model
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $model  = User::find($id);
        $validator =  $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email|unique:users,email,'.$model->id,
            'mobile' => 'required|unique:users,mobile,'.$model->id,            
            'gst_number' => 'required|unique:users,gst_number,'.$model->id,            
            'profile_picture' => 'nullable',            
            'comapany_name' => 'required',            
            'billing_address' => 'required',
            'pincode' => 'required', 
        ]);
        $input       = $request->all();
        if($request->hasfile('profile_picture'))
        {
            $fileName = time().'.'.$request->profile_picture->extension();
            $request->profile_picture->move(public_path('uploads/profile'), $fileName);
            $input['profile_picture'] = 'uploads/profile/'.$fileName;
        }
        $model->update($input);
        return redirect('distributor')->with('success', 'Distributor has been updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        if (!Auth::user()->can('admin-distributor-delete')) {
           return response()->json(['data' => false]);
        }
        $model = User::find($id);
        if ($model->delete()) {
            DB::table('password_reset_tokens')->where('email',$model->email)->delete();
            return response()->json(['data' => true]);
        } else {
            return response()->json(['data' => false]);
        }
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
        $userType = User::ROLE['distributor'];
        $condition = "user_type=$userType";
        if($searchValue){
             $condition .= " and first_name like '%$searchValue%' or email like '%$searchValue%'";
        }
        if($request->u_status=='pending'){
            $condition .= " and status=0";             
        }
        $totalRecords = User::select('count(*) as allcount')
            ->whereRaw($condition)
            ->count();
        $totalRecordswithFilter = User::select('count(*) as allcount')
                    ->whereRaw($condition)
                    ->count();
        $collection = User::orderBy($columnName,$columnSortOrder)
           ->whereRaw($condition)
           ->select('users.*')
           ->skip($start)
           ->take($rowperpage)
           ->get();
        foreach ($collection as $key => $value) {
            $buttons = '';   
            if ($user->can('admin-distributor-update')) { 
                $buttons .= ' <a class="btn btn-icon btn-sm btn-color-dark" href="' . route("distributor.edit", $value->id) . '"><i class="fas fa-edit"></i></a>';
            }
           if ($user->can('admin-distributor-delete')) {
                $buttons .= ' <button type="button" class="btn btn-icon btn-sm btn-color-dark" onclick="removeFunc(' . $value->id . ')"><i class="fas fa-trash"></i>';
            }
            $data_arr[] = array(
              "id" => $value->id,             
              "first_name" => $value->first_name,
              "email" => $value->email,            
              "status" =>User::STATUS[$value->status],  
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
