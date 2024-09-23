<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use App\Models\{User};
class DashboardController extends Controller
{

    public function index(){   
        if(Auth::user()->hasRole('admin')){        
            return view('admin.users.dashboard');
        }else{
        return view('admin.users.agency_dashboard');
        }
    }    
    
}
