<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use App\Models\Setting;
use App\Mail\ContactForm;
class HomeController  extends Controller
{
	public function index()
    {
       return view('website.home');
    }

    public function about(){
        return view('website.about');
    }

    public function contact(){
        return view('website.contact');
    }

    public function services(){
        return view('website.services');
    }
    public function submitForm(Request $request){
        //echo'<pre>';print_r($request->all());die;
        $fname= $request['fname'];
        $lname= $request['lname'];
        $email = $request['email'];
        $phone = $request['phone'];
        $subject = $request['subject'];
        $message = $request['message'];
        $model = Setting::orderBy('id', 'DESC')->get();
        $email_array = preg_split ("/\,/", $model[0]->emails);
        foreach($email_array as $email){
            Mail::to($email)->send(new ContactForm($fname,$lname,$email,$phone,$subject,$message));
        }
        return redirect()->route('contact')->with('success','Email has been sent successfully.');
    }
}
?>
