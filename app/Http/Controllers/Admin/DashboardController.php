<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use App\Models\{User,Job,SkillCategory,Badge,SubscriptionPlans};
class DashboardController extends Controller
{

    public function index(){   
        $today  = date('Y-m-d');
        if(Auth::user()->hasRole('admin')){ 
            $agencies = User::where(['user_type'=>User::ROLE['agency']])->orderby('id', 'desc')->paginate(5)->withQueryString();
            $traders = User::where(['user_type'=>User::ROLE['trader']])->orderby('id', 'desc')->paginate(5)->withQueryString();
            $totaljobs = Job::count();   
            $skill_category = SkillCategory::where(['status'=>1])->count();
            $badges = Badge::where(['status'=>1])->count();
            $plans = SubscriptionPlans::where(['status'=>1])->count();
            return view('admin.users.dashboard',compact('totaljobs','skill_category','badges','plans','agencies','traders'));
        }else{
            $user_id = Auth::user()->user_type == User::ROLE['agency_sub_user']?Auth::user()->agency_id:Auth::user()->id;
                $totaljobs = Job::whereRaw('agency_id ='.$user_id)->orderby('id', 'desc')->count();
                $ongoingJobs = Job::whereRaw('agency_id ='.$user_id.' and DATE(start_date) <= '.$today.' and DATE(end_date) >= '.$today.' and is_hired=1')->paginate(5)->withQueryString();
                $upcomingJobs = Job::whereRaw('agency_id ='.$user_id.' and DATE(start_date) > '.$today.' and is_hired=1')->orderby('id', 'desc')->paginate(5)->withQueryString();
                $asignedJobs = Job::whereRaw('agency_id ='.$user_id.' and DATE(end_date) > '.$today.' and is_hired!=1')->orderby('id', 'desc')->paginate(5)->withQueryString();
                $completedJobs = Job::whereRaw('agency_id ='.$user_id.' and status = 6')->orderby('id', 'desc')->paginate(5)->withQueryString();
                $ongoingJobs = Job::whereRaw('agency_id ='.$user_id.' and DATE(start_date) <= '.$today.' and DATE(end_date) >= '.$today.' and is_hired=1')->paginate(5)->withQueryString();
                return view('admin.users.agency_dashboard',compact('totaljobs','upcomingJobs','asignedJobs','completedJobs','ongoingJobs'));
            
        }
    } 
    
    public function search(Request $request){
        $search = $request->input('query');
        $user_results = User::where('first_name', 'like', "%$search%")->get();
        $job_result = Job::where('title', 'like', "%$search%")->get();
        $skill_result = SkillCategory::where('name', 'like', "%$search%")->get();
        $plans_result = SubscriptionPlans::where('name', 'like', "%$search%")->get();
        return response()->json([
            'users'=> $users,
            'posts'=> $job_result,
            'skills'=> $skill_result,
            'subscription_plan'=> $plans_result
        ]);
    }
    
}
