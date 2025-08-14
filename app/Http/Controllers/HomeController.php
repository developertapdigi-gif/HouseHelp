<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use App\Models\{Setting,User,Job,SkillCategory,Post,PostGallery};
use App\Mail\ContactForm;
use App\Models\SubscriptionPlans as Plan;
use App\Models\PlansAddon;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
class HomeController  extends Controller
{
	public function index()
    {  
       $jobs =  Job::whereRaw("status=7")->orderby('id', 'asc')->get();
       $minimumRecords = 100;
       if ($jobs->count() < $minimumRecords) {
	    $recordsToAdd = $minimumRecords - $jobs->count();
	    $duplicateIndex = 1;
	
	    for ($i = 0; $i < $recordsToAdd; $i++) {
	        $randomJob = $jobs->random();     
	        $duplicateJob = new Job($randomJob->getAttributes());    
	        $duplicateJob->duplicate_id = $duplicateIndex++;
	        $jobs->push($duplicateJob);
	    }
	}
    $settings = Setting::first();
    $traders = User::where('user_type', 3)->where('first_name', '!=', '')->get();
    if ($traders->count() < $minimumRecords) {
	    $recordsToAdd = $minimumRecords - $traders->count();
	    $duplicateIndex = 1;
	
	    for ($i = 0; $i < $recordsToAdd; $i++) {
	        $randomtrader = $traders->random();     
	        $duplicateTrader = new Job($randomtrader->getAttributes());    
	        $duplicateTrader->duplicate_id = $duplicateIndex++;
	        $traders->push($duplicateTrader);
	    }
	}
    $mixjobs = Job::whereRaw("status=7")->orderby('id', 'asc')->get();
    $mixtraders = User::where('user_type', 3)->where('first_name', '!=', '')->where('over_all_rating','>=',4.00)->orderBy('over_all_rating', 'desc')->get();
    //echo'<pre>';print_r($mixtraders);die;
    return view('website.home',compact('jobs','traders','mixjobs','mixtraders'));
    }

    public function about(){
        return view('website.about');
    }    
    public function termsCondition(){
        return view('website.terms-condition');
    }
    public function contact(){
        return view('website.contact');
    }
     
     public function privacyPolicy(){
        return view('website.privacypolicy');
     }
    public function services(){    
        $plans = Plan::where('status',1)->orderby('id', 'asc')->paginate(10);
        $addonplans = PlansAddon::where('status',1)->orderby('id', 'asc')->paginate(10);
        return view('website.services',compact('plans','addonplans'));
    }
    public function submitForm(Request $request){     
       $request->validate([
              'first_name' => 'required|regex:/^[a-zA-Z ]*$/',
              'last_name' => 'required|regex:/^[a-zA-Z ]*$/',
              'email' => 'required|email:rfc,dns',        
              'phone' => 'nullable',           
              'subject' => 'required',        
              'message' => 'required',        
          ],[
            'first_name.required'=>'Please enter first name',
            'last_name.required'=>'Please enter last name',
            'email.required'=>'Please enter email',
            'subject.required'=>'Please enter subject',
            'message.required'=>'Please enter message',
        ]);      
        $model = Setting::orderBy('id', 'DESC')->get();
        $email_array = preg_split ("/\,/", $model[0]->emails);
       if (!empty($email_array)) {
            $toRecipient = trim(array_shift($email_array));
            $bccRecipients = array_map('trim', $email_array);
            Mail::to($toRecipient)->bcc($bccRecipients)->send(new ContactForm($request));
       }
        return response()->json(['status'=>200,'message'=>'Email has been sent successfully.']);       
    }

    public function contactUs(){
        return view('mobile.contactus');
    }

    public function privacy(){
        return view('mobile.privacy');
    }
    public function aboutUs(){
        return view('mobile.aboutus');
    }
    public function terms(){
        return view('mobile.terms');
    }
    public function submitSearchForm(Request $request)
{
        
        $searchTerm     = $request->input('search_input');
        $searchType     = $request->input('search_type');    
        $traderResults  = null;
        $jobResults     = null;    
	    $searchTerms    = explode(" ", $searchTerm);
        $query          = SkillCategory::query();
        foreach ($searchTerms as $term) {
            $query->orWhere('name', 'like', '%' . $term . '%');
        }
        $skilIds = $query->pluck('id')->toArray();
        if(empty($searchTerm) && empty($searchType)){
            $searchType = 1;
        }
        switch ($searchType) {
            case 1:
                $jobResults = Job::query()
                    ->where('status', '>', 0)
                    //->whereRaw("and DATE(start_date) >= '$today' and is_hired=1 and status!=4  and status!=3")
                    ->where(function ($query) use ($searchTerm,$skilIds) {
                        $query->where('title', 'like', '%' . $searchTerm . '%')
                              ->orWhere('location', 'like', '%' . $searchTerm . '%');
                              $query->when(count($skilIds)>0, function ($q) use ($skilIds) {
                                $q->orWhereIn('skill_category', $skilIds);
                            });
                    })
                    ->orderBy('id', 'desc')
                    ->paginate(10);
                break;
            case 2:
                $traderResults = User::query()
                    ->where('user_type', 3)
                    ->where('first_name', '!=', '')
                    ->where(function ($query) use ($searchTerm,$skilIds) {
                        $query->where('first_name', 'like', '%' . $searchTerm . '%')
                              ->orWhere('last_name', 'like', '%' . $searchTerm . '%')
                              ->orWhere('email', 'like', '%' . $searchTerm . '%')
                              ->orWhere('address', 'like', '%' . $searchTerm . '%');
                              $query->when(count($skilIds)>0, function ($q) use ($skilIds) {
                                $q->orWhereIn('skill_category_id', $skilIds);
                            });
                    })
                    ->orderBy('id', 'desc')
                    ->paginate(10);
                break;

            default:
            $mixdata = 1;
                 $mixjobResults = Job::query()
                    ->where('status', '>', 0)
                    //->whereRaw("and DATE(start_date) >= '$today' and is_hired=1 and status!=4  and status!=3")
                    ->where(function ($query) use ($searchTerm,$skilIds) {
                        $query->where('title', 'like', '%' . $searchTerm . '%')
                              ->orWhere('location', 'like', '%' . $searchTerm . '%');
                              $query->when(count($skilIds)>0, function ($q) use ($skilIds) {
                                $q->orWhereIn('skill_category', $skilIds);
                            });
                    })
                    ->orderBy('id', 'desc')
                    ->paginate(10);
                    $mixtraderResults = User::query()
                    ->where('user_type', 3)
                    ->where('first_name', '!=', '')
                    ->where(function ($query) use ($searchTerm,$skilIds) {
                        $query->where('first_name', 'like', '%' . $searchTerm . '%')
                              ->orWhere('last_name', 'like', '%' . $searchTerm . '%')
                              ->orWhere('email', 'like', '%' . $searchTerm . '%')
                              ->orWhere('address', 'like', '%' . $searchTerm . '%')
                              ->where('over_all_rating','>=',4.00)->orderBy('over_all_rating', 'desc');
                              $query->when(count($skilIds)>0, function ($q) use ($skilIds) {
                                $q->orWhereIn('skill_category_id', $skilIds);
                            });
                    })
                    ->orderBy('id', 'desc')
                    ->paginate(10);
                break;
        }
        return view('website.search-results', [
            'traders' => $traderResults,
            'jobs' => $jobResults,
            'text' => $searchType,
            'mixdata'=>$mixdata ?? 0
        ]);
}

    

    /* public function searchResult(Request $request){
        /* $search = $request->input('query');
        $trader_results=$job_result=0;
        if(!empty($search)){
            $trader_results = User::whereRaw("(first_name like '%$search%' or last_name like '%$search%' or email like '%$search%' or address like '%$search%') and user_type = 3 and first_name!=''")->get();
            $job_result = Job::whereRaw("(title like '%$search%' or location like '%$search%')")->get();
        } 
        return view('website.search-results',
            [
            'traders'=>$trader_results,
            'jobs'=>$job_result,
            'status' => User::STATUS
        ]);
    } */

    public function showDetails($id,$text){
        $recent_jobs = $job_result = $trader_results = '';
        if($text == 1){
             $job_result = Job::find($id);
             $recent_jobs = Job::whereRaw("(status > 0) and (skill_category = $job_result->skill_category)")
             //->whereRaw("and DATE(start_date) >= '$today' and is_hired=1 and status!=4  and status!=3")
             ->limit(4)->get();
        }elseif($text == 2){
            $trader_results = User::with(['posts' => function ($query) {
                $query->with('oneImageOrVideo')->take(3);
            }])->find($id);
            $recent_jobs = User::whereRaw("(id!=$trader_results->id) and (skill_category_id = $trader_results->skill_category_id)")->limit(4)->get();
        }
        return view('website.search-detail',[
            'job'=>$job_result,
            'trader'=>$trader_results,
            "recent_jobs"=>$recent_jobs,
            'text'=>$text
        ]);
    }

}
?>
