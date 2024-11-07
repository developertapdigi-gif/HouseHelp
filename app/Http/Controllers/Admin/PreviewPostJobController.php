<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PreviewPostJobController extends Controller
{
    public function preview(Request $request){
        echo'vjfdnd';die;
        print_r($request->all());die;
        return view('admin.job.preview');
    }
}
