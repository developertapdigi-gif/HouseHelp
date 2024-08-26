<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;

class SettingController extends Controller
{
    public function create(){
       return view('admin.setting.create');
    }
    public function store(Request $request){
        print_r($request->all());die;
    }
}
