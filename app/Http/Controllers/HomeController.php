<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use App\Models\Setting;
use App\Mail\ContactForm;
use App\Models\SubscriptionPlans as Plan;
use App\Services\FirebaseNotificationService;
class HomeController  extends Controller
{
	public function index(FirebaseNotificationService $firebase)
    {   
       /* $to="fCWk_vj_qUYgghSLxiBQyz:APA91bGNd0XZ7kQ2Z3mjBuLqKYyJD6kQaJB10_J4V32oA_lzvOXwf_Ta7x4Tyz0rxBKjKXh3HcHqEOj6zsvU8AAqUQUovAggCSkO_L-akKuh1Y6o7qKbBHA";
        $title = "Welcome";
        $body = "Hello How are you";
       dd($firebase->sendPushNotificationSync($to, $title, $body));*/
       return view('website.home');
    }

    public function about(){
        return view('website.about');
    }

    public function aboutUs(){
        return view('website.aboutus');
    }
    public function terms(){
        return view('website.terms');
    }
    public function contact(){
        return view('website.contact');
    }
     public function contactUs(){
        return view('website.contactus');
     }
    public function services(){    
        $plans = Plan::where('status',1)->orderby('id', 'asc')->paginate(10);
        return view('website.services',compact('plans'));
    }
    public function submitForm(Request $request){     
       $request->validate([
              'first_name' => 'required|regex:/^[a-zA-Z ]*$/',
              'last_name' => 'required|regex:/^[a-zA-Z ]*$/',
              'email' => 'required|email:rfc,dns',        
              'phone' => ['required','numeric','min:10'],           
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
            Mail::to("dev.aprai@gmail.com")->send(new ContactForm($request));
       }
        return response()->json(['status'=>200,'message'=>'Email has been sent successfully.']);       
    }
}
?>
