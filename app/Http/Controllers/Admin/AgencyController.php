<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\SkillCategory;
use App\Mail\PasswordReset;
use File;

class AgencyController extends Controller
{
    
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {      
        $condition = 'user_type='.User::ROLE['agency'];
        if(!empty($request->query('query'))){
            $query = $request->query('query');
            $condition .= " and (agency_name like '%$query%' or first_name like '%$query%') ";
        }
        
        $agencies = User::whereRaw($condition)->orderby('id', 'desc')->paginate(10)->withQueryString();       
        $skill_categories =SkillCategory::getAllSkillCategory();
        return view('admin.agency.list_n_grid',compact('agencies','skill_categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $status = User::STATUS;;
        return view('admin.agency.create',['status'=>$status]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|unique:users',
            'mobile' => 'required|unique:users',
            'user_type' => 'nullable',
            'address'=>'required',
            'profile_picture'=> ['nullable','image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048']
        ]);
        $input              = $request->all();
        $input['user_type'] = User::ROLE['agency'];
        $input['status']    = 1;
        $input['password']  = Hash::make('apr_800#');
        $model = User::create($input);
        $model->assignRole('agency');
        $token =Str::random(40);
        DB::table('password_reset_tokens')->insert([
            'email' => $model->email,
            'token' => $token,
            'created_at' => Carbon::now()
        ]);
        Mail::to($model->email)->send(new PasswordReset($model->first_name,$token));
        return redirect('agency')->with('success', 'Agency has been created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $model = User::find($id);
        return view('admin.agency.show')->with(['model'=>$model]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $model = User::find($id);
        return view('admin.agency.update',
            [
            'model'=>$model,
            'status' => User::STATUS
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
            'address'=>'required',
            'profile_picture'=> ['nullable','image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048']
        ]);
        $input       = $request->all();
        $model->update($input);
        if($request->hasfile('profile_picture')){
            $fileName = time().'.'.$request->profile_picture->extension();
            $request->profile_picture->move(public_path('uploads/profile'), $fileName);
            $request->request->remove('profile_picture');
            $model->profile_picture = 'uploads/profile/'.$fileName;
            $model->save();
        }
        return redirect('agency')->with('success', 'Agency has been updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        if(Auth::user()->user_type == User::ROLE['admin']){
            $model = User::find($id);
            DB::table('password_reset_tokens')->where('email',$model->email)->delete();
            $model->delete();
        }
        return response()->json(['data' => true]);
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
        $condition = "user_type=$userType";
        if($searchValue){
             $condition .= " and (agency_name like '%$searchValue%' or email like '%$searchValue%')";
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
            if($value->status == 1){
                if ($user->can('admin-agency-view')) {
                    $buttons .= ' <button type="button" class="btn btn-icon btn-sm btn-color-dark" onclick="activateRecord(' . $value->id . ','.$value->status.')"><i class="skill-table-action bi bi-x-lg"></i></button>';
                }
            }else{
                if ($user->can('admin-agency-view')) {
                    $buttons .= ' <button type="button" class="btn btn-icon btn-sm btn-color-dark" onclick="activateRecord(' . $value->id . ','.$value->status.')"><i class="skill-table-action bi bi-check skill-tooltip"></i></button>';
                }
            }
            if ($user->can('admin-agency-view')) {
                $buttons .= ' <a class="btn btn-icon btn-sm btn-color-dark" href="' . route("agency.show", $value->id) . '"><i class="skill-table-action bi bi-eye-fill"></i></a>';            
                $buttons .= '<a class="btn btn-icon btn-sm btn-color-dark"><i class="skill-table-action fas fa-flag"></i></a>';
            }
             /* if ($user->can('admin-agency-update')) {
                $buttons .= ' <a class="btn btn-icon btn-sm btn-color-dark" href="' . route("agency.edit", $value->id) . '"><i class="fas fa-edit"></i></a>';
            } */
            /*if ($user->can('admin-agency-delete')) {
                $buttons .= ' <button type="button" class="btn btn-icon btn-sm btn-color-dark" onclick="deleteRecord(' . $value->id . ')"><i class="fas fa-trash"></i>';
            } */
            $url = '';
            if($value->logo && (File::exists(public_path($value->logo)))){
            $url .= '<img src="'.asset($value->logo).'" height="30px">';
            }else{
                $url .= '<img src="'.asset('images/icons/brand-logo2.png').'" height="30px">';
            }
            $rating = '<div id="full-stars-example" class="d-inline-block">
	                        <div class="rating-group">
	                            <label aria-label="1 star" class="rating__label" for="rating-1"><i class="rating__icon rating__icon--star fa fa-star"></i></label>          
	                            <label aria-label="2 stars" class="rating__label" for="rating-2"><i class="rating__icon rating__icon--star fa fa-star"></i></label>           
	                            <label aria-label="3 stars" class="rating__label" for="rating-3"><i class="rating__icon rating__icon--star fa fa-star"></i></label>       
	                            <label aria-label="4 stars" class="rating__label" for="rating-4"><i class="rating__icon rating__icon--star fa fa-star"></i></label>        
	                            <label aria-label="5 stars" class="rating__label" for="rating-5"><i class="rating__icon rating__icon--star fa fa-star"></i></label>
	                        </div>
	                    </div>';
            $data_arr[] = array(
              "logo"=>$url,
              //"id" => $value->id,
              "first_name" => ($value->agency_name)?$value->agency_name:'NA',
              "address" => mb_strimwidth(ucfirst($value->address),0,30,'...'),
              "hired_employee" => '0',
              "no_of_jobs" => '0',
              'rating' => $rating,
              //"email" => $value->email,
              //"mobile"=> ($value->address)?$value->address:"NA",
              //"created_at" =>Date(config('app.date_format'),strtotime($value->created_at)),
              //"status" => $value->getStatus($value->status),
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

    public function changeStatus($id){
        $model = User::find($id);
        if($model){
            if($model->status == 1)
                $model->status = 0;
            else
            $model->status = 1;
        $model->save();
        }
        return response()->json(['data' => true]);
    }
}
