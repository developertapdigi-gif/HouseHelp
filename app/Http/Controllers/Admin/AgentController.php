<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\SkillCategory;
use App\Models\Badge;
use App\Mail\PasswordReset;
use File;
class AgentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $condition = 'id>0';
        if(!empty($request->query('query'))){
            $query = $request->query('query');
            $condition .= " and (name agency_name '%$query%' or location like '%$query%') ";
        }
        $condition .= ' and user_type='.User::ROLE['trader'] .' and agency_id = '.Auth::user()->id;
        $agents = User::whereRaw($condition)->orderby('id', 'desc')->paginate(10)->withQueryString();       
        $skill_categories =SkillCategory::getAllSkillCategory();
        return view('admin.agents.list_n_grid',compact('agents','skill_categories'));
        //return view('admin.trader.index');
    }
    public function storeImage(Request $request)
    {
        $path = public_path('uploads/profile');

        if (!file_exists($path)) {
            mkdir($path, 0777, true);
        }

        $file = $request->file('file');

        $name = uniqid() . '_' . trim($file->getClientOriginalName());

        $file->move($path, $name);

        return response()->json([
            'name'          => 'uploads/profile/'.$name,
            'original_name' => $file->getClientOriginalName(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $status = User::STATUS;;
        $skill_categories =SkillCategory::getAllSkillCategory();
        $badges =Badge::getAllBadges();
        return view('admin.agents.create',[
            'status'=>$status,
            'skill_categories'=>$skill_categories,
            'badges'=>$badges
        ]);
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
            'badge_id'=>'required',
            'skill_category_id'=>'required',
            'profile_picture'=> ['nullable','image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048']
        ]); 
        $input              = $request->all();
        $input['user_type'] = User::ROLE['trader'];
        $input['status']    = 1;
        $input['password']  = Hash::make('apr_800#');
        $input['agency_id'] = Auth::user()->id;
        if($request->hasfile('profile_picture'))
        {
            $fileName = time().'.'.$request->profile_picture->extension();
            $request->profile_picture->move(public_path('uploads/profile'), $fileName);
            $input['profile_picture'] = 'uploads/profile/'.$fileName;
        }
        $model = User::create($input);
        $model->assignRole('trader');
        $token =Str::random(40);
        DB::table('password_reset_tokens')->insert([
            'email' => $model->email,
            'token' => $token,
            'created_at' => Carbon::now()
        ]);
        Mail::to($model->email)->send(new PasswordReset($model->first_name,$token));
        return redirect('agent')->with('success', 'Agent has been created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $model = User::find($id);
        return view('admin.agents.show')->with(['model'=>$model]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $model = User::find($id);
        $skill_categories =SkillCategory::getAllSkillCategory();
        $badges =Badge::getAllBadges();
        return view('admin.agents.update',
            [
            'model'=>$model,
            'status' => User::STATUS,
            'skill_categories'=>$skill_categories,
            'badges'=>$badges
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //echo'<pre>';print_r($request->all());die;
        $model  = User::find($id);
        $validator =  $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email|unique:users,email,'.$model->id,
            'mobile' => 'required|unique:users,mobile,'.$model->id,
            'address'=>'required',
            'badge_id'=>'required',
            'skill_category_id'=>'required',
            'profile_picture'=> ['nullable']
        ]);
        $input       = $request->all();
        $model->update($input);
       /*  if($request->hasfile('profile_picture')){
            $fileName = time().'.'.$request->profile_picture->extension();
            $request->profile_picture->move(public_path('uploads/profile'), $fileName);
            $request->request->remove('profile_picture');
            $model->profile_picture = 'uploads/profile/'.$fileName;
            $model->save();
        } */
        return redirect('agent')->with('success', 'Agent has been updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        if(Auth::user()->user_type == User::ROLE['agency']){
            $model = User::find($id);
                if($model->agency_id == Auth::user()->id){
                    DB::table('password_reset_tokens')->where('email',$model->email)->delete();
                    $model->delete();
                }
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
        $userType = User::ROLE['trader'];
        $condition = "(user_type=$userType and agency_id = $user->id)";
        if($searchValue){
             $condition .= " and (first_name like '%$searchValue%' or email like '%$searchValue%')";
        }
        if($request->filter_skill && $request->filter_skill!='-1'){
            $condition .= " and skill_category_id={$request->filter_skill}";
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
            if ($user) {
                if($value->status == 1){
                    $buttons .= '<button type="button" id="button-attribute" class="btn btn-icon btn-sm btn-color-dark" onclick="activateRecord('.$value->id.','.$value->status.')" data = "{{$value->status}}">
                         <i class="skill-table-action bi bi-x-lg" id="close" ></i>
                    </button>';
                }else{
                    $buttons .= '<button type="button" id="button-attribute" class="btn btn-icon btn-sm btn-color-dark" onclick="activateRecord('.$value->id.','.$value->status.')" data = "{{$value->status}}">
                            <i class="skill-table-action bi bi-check skill-tooltip" id="check"></i>
                        </button>';
                }  
                $buttons .= ' <a class="btn btn-icon btn-sm btn-color-dark" href="' . route("agent.edit", $value->id) . '"><i class="skill-table-action fas fa-edit"></i></a>';
           
                $buttons .= ' <button type="button" class="btn btn-icon btn-sm btn-color-dark" onclick="deleteRecord(' . $value->id . ')"><i class="skill-table-action fas fa-trash"></i>';
            }
            $agency = 'N/A';
            if($value->agency){
                $agency = $value->agency->first_name.' '.$value->agency->last_name;
                $url = '';
                if($value->profile_picture && (File::exists(public_path($value->profile_picture)))){
                    $url .= '<img src="'.asset($value->profile_picture).'" height="30px">';
                }else{
                    $url .= '<img src="'.asset('images/icons/brand-logo2.png').'" height="30px">';
                } 
                
            }
            $data_arr[] = array(
                "logo"=> $url,
              "id" => $value->id,
              "first_name" => $value->first_name.' '.$value->last_name,
              "address" => ($value->agency)?$value->agency->address:'NA',
              "email" => $value->email,
              //"mobile"=> $value->mobile,
              "agency_id" => $agency,
              //"created_at" =>Date(config('app.date_format'),strtotime($value->created_at)),
              "status" => $value->getStatus($value->status),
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
        return response()->json(['data' => true,]);
    }
}