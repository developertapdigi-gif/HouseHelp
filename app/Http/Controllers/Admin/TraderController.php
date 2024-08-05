<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use App\Models\User;
use App\Mail\Confirmation;

class TraderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $condition = 'user_type='.User::ROLE['trader'];
        $trader = User::whereRaw($condition)->with('company')->paginate(10);

        return view('admin.trader.index',['data'=>$trader]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $status = User::STATUS;;
        $agency = User::getCompanyList();
        return view('admin.trader.create',['status'=>$status,'agency'=>$agency]);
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
            'company_id'=>'required'
        ]);
        $input              = $request->all();
        $input['user_type'] = User::ROLE['trader'];
        $input['status']    = 1;
        $input['password']  = Hash::make('apr_800#');
        $model = User::create($input);
        $model->assignRole('trader');
        $token =Str::random(40);
        DB::table('password_reset_tokens')->insert([
            'email' => $model->email,
            'token' => $token,
            'created_at' => Carbon::now()
        ]);
        Mail::to($model->email)->send(new Confirmation($model->first_name,$token));
        return redirect('supanel/trader')->with('success', 'Trader has been created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $model = User::where('id',$id)->with(['company'])->get();
        $companyName =$model[0]->company->first_name.' '.$model[0]->company->last_name;
        return view('admin.trader.show')->with(['model'=>$model[0],'company_name'=>$companyName]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $model = User::find($id);
        //echo'<pre>';print_r($model->getCompanyList());die;
        return view('admin.trader.update',
            [
            'model'=>$model,
            'agency' => $model->getCompanyList()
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
            'company_id'=>'required'
        ]);
        $input       = $request->all();
      # echo'<pre>';print_r($input);die;
        $model->update($input);
        return redirect('supanel/trader')->with('success', 'Trader has been updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
//print_r($id);die;
        $model = User::find($id)->delete();
         return redirect()
              ->route('supanel.trader.index')
              ->with('warning', 'Trader has been deleted successfully!');
    }
}
