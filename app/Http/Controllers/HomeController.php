<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use App\Models\{Setting,User,Job};
use App\Mail\ContactForm;
use App\Models\SubscriptionPlans as Plan;
use App\Models\PlansAddon;

class HomeController  extends Controller
{
	public function index()
    {  
       $jobs =  Job::whereRaw("status>0")->orderby('id', 'asc')->get();
       return view('website.home',compact('jobs'));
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
        foreach($email_array as $email){
            Mail::to(trim($email))->send(new ContactForm($request));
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
    public function submitSearchForm(Request $request){
         $trader_results=$job_result=0;
         $search=$request['search_input'];
         if($request['search_type'] == 1){ // job result
            $job_result = Job::whereRaw("(title like '%$search%' or location like '%$search%' ) and status > 0")->limit(10)->get();
         }elseif($request['search_type'] == 2){
            $trader_results = User::whereRaw("(first_name like '%$search%' or last_name like '%$search%' or email like '%$search%' or address like '%$search%') and user_type = 3 and first_name!=''")->limit(10)->get();
         }
         //echo"<pre>";print_r($trader_results);die;
         return view('website.search-results',
            [
            'traders'=>$trader_results,
            'jobs'=>$job_result,
            'text'=>$request['search_type']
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
        $job_result = $trader_results = '';
        if($text == 1){
             $job_result = Job::find($id);
        }elseif($text == 2){
            $trader_results = User::find($id);
        }
        return view('website.search-detail',[
            'job'=>$job_result,
            'trader'=>$trader_results,
            'text'=>$text
        ]);
    }

}
?>
