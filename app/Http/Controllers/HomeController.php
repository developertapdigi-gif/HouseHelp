<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use App\Models\Setting;
use App\Mail\ContactForm;
use App\Models\SubscriptionPlans as Plan;
use App\Models\PlansAddon;

class HomeController  extends Controller
{
	public function index()
    {  
       return view('website.home');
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

}
?>
