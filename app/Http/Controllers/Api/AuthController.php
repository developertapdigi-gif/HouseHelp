<?php
namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Rules\MatchOldPassword;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Mail\PasswordReset;
use Carbon\Carbon;
use App\Models\{User,SkillCategory,Badge,EmailOtp};
use App\Mail\Otp;
class AuthController extends BaseController
{    

    /**
     * Trader Login
     *       
     * @param  [string] email
     * @return [string] password
    */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->responseApi($validator->messages()->all(), false, __('Validation Errors'), 400);
        } else {
            $credentials = $request->only(["email", "password"]);
            $user = User::where('email', $credentials['email'])->first();          
            if ($user && $user->hasRole('trader')) {
                if (!Auth::attempt($credentials)) {
                    return $this->responseApi([], false, __('Invalid email or password'), 417);
                }              
                $tokenResult = $user->createToken('authToken');
                $token = $tokenResult->token;
                if ($request->remember_me){
                    $token->expires_at = Carbon::now()->addWeeks(1);
                }
                $token->save();
                #send Email OTP to user  
                if($user->status==0){    
                    $otp = mt_rand(10000, 99999);     
                    EmailOtp::where('email',$user->email)->delete();
                    EmailOtp::create(['email' => $request->email,'otp' => $otp]);
                    Mail::to($user->email)->send(new Otp($user->first_name,$otp)); 
                }
                $params = [
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'email' => $user->email,
                    "mobile" => $user->mobile,
                    'profile_picture' => url($user->profile_picture),  
                    'token' => $tokenResult->accessToken,
                    'token_type' => 'Bearer',
                    'expires_at' => Carbon::parse($tokenResult->token->expires_at)->toDateTimeString(),
                ];
                return $this->responseApi($params, true, 'User Login Successfully', 200);
            } else {
                return $this->responseApi([], false, __('Sorry, This User does not exist'), 401);
            }
        }
    }
    /**
     * Register Trader
     *
     * @param  [string] first_name
     * @param  [string] last_name
     * @param  [string] email
     * @param  [string] mobile
     * @param  [string] abn_acn
     * @param  [string] address
     * @return [string] message
     * @return [int] status
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|max:50|min:2|regex:/^[a-zA-Z ]*$/',
            'last_name' => 'required|max:50|min:2|regex:/^[a-zA-Z ]*$/',
            'email' => 'required|max:50|min:5|email|regex:/^[A-z0-9_.]+[@][A-z0-9_\-]+([.][A-z0-9_\-]+)+[A-z.]{1,4}$/|unique:users,email',
            'mobile' => 'required|min:8|max:15|regex:/^[\+?\d\s]*$/|unique:users,mobile',
            'address'=>'required',
            'password' => 'required|min:8|max:25|regex:/^.*(?=.{8,})(?=.*[a-z])(?=.*[\W]).*$/',
            'abn_acn'=>'required|unique:users,abn_acn',
        ]);
        if ($validator->fails()) {
            return $this->responseApi($validator->messages()->all(), false, __('Validation Errors'), 400);
        } else {
            $input = $request->all();           
            $input['password']  = Hash::make($input['password']);                 
            $input['user_type'] = User::ROLE['trader'];                 
            $input['status']    = 0;                 
            $user = User::create($input);           
            $user->assignRole('trader');
            /*Send OTP Email*/       
            $otp = mt_rand(10000, 99999);     
            EmailOtp::where('email',$user->email)->delete();
            EmailOtp::create(['email' => $request->email,'otp' => $otp]);
            Mail::to($user->email)->send(new Otp($user->first_name,$otp));
            
            $tokenResult = $user->createToken('authToken');
            $token = $tokenResult->token;
            $token->save();
            $params = [
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'email' => $user->email,
                "mobile" => $user->mobile,
                "abn_acn" => $user->abn_acn,
                "address" => $user->address,
                'profile_picture' => url($user->profile_picture),  
                'token' => $tokenResult->accessToken,
                'token_type' => 'Bearer',
                'expires_at' => Carbon::parse($tokenResult->token->expires_at)->toDateTimeString(),
            ];
            return $this->responseApi($params, true, 'Account Registered Successfully, Please verify your email Id', 200);
        }
    }   
    public function verifyOtpVerification(Request $request)
    {
        $user = $request->user(); 
        $validator = Validator::make($request->all(), [          
            'otp' => 'required|exists:email_otps',
        ],[
            'otp.exists'=>'Please enter valid OTP'
        ]);
        if ($validator->fails()) {
            return $this->responseApi($validator->messages()->all(), false, __('Validation Errors'), 400);
        } else {
            $otpModel = EmailOtp::where('email',$user->email)->where('otp',$request->otp)->first();
            if ($otpModel->otp == $request->otp) 
            {
                $user->status = 1;
                $user->save();
                EmailOtp::where('email',$user->email)->delete();
                $params = [                
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'email' => $user->email,
                    "mobile" => $user->mobile,
                    "address" => $user->address,
                    "abn_acn" => $user->abn_acn,
                    'skill_category_id' => $user->skill_category_id,
                    'badge_id' => $user->badge_id,
                    'profile_picture' => url($user->profile_picture),     
                    'trader_licence' => url($user->trader_licence),     
                ];
                return $this->responseApi($params, true, 'Email verified Successfully.', 200);
            }else{
                return $this->responseApi([], false, __('OTP expired or incorrect'), 417);
            }
        }
    }
    /**
     * Profile update 
     *
     * @param  [string] first_name
     * @param  [string] last_name
     * @param  [string] email
     * @param  [string] mobile
     * @param  [string] abn_acn
     * @param  [string] address
     * @return [string] message
     * @return [int] status
     */
    public function profileUpdate(Request $request)
    {
        $user = $request->user(); 
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|max:50|min:2|regex:/^[a-zA-Z ]*$/',
            'last_name' => 'required|max:50|min:2|regex:/^[a-zA-Z ]*$/',
            'email' => 'required|max:50|min:5|email|regex:/^[A-z0-9_.]+[@][A-z0-9_\-]+([.][A-z0-9_\-]+)+[A-z.]{1,4}$/|unique:users,email,'. $user->id,
            'mobile' => 'required|min:8|max:15|regex:/^[\+?\d\s]*$/|unique:users,mobile,'. $user->id,
            'address'=>'required',
            'skill_category_id'=>'required',
            'badge_id'=>'required',            
            'abn_acn'=>'required|unique:users,abn_acn,'.$user->id,
            'trader_licence' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:5120'
        ],
        [
            'trader_licence.image' => 'The type of the uploaded file should be an image.',
            'trader_licence.max' => 'Failed to upload an image. The image maximum size is 5 MB.',
        ]);
        if ($validator->fails()) {
            return $this->responseApi($validator->messages()->all(), false, __('Validation Errors'), 400);
        } else {
            $licence      = $request->file('trader_licence');
            $input        = $request->all();    
            $user->update($input);            
            /*Save Licence*/
            if($request->hasfile('trader_licence')){
                $licence      = $request->file('trader_licence');
                $file_name  = strtolower($licence->getClientOriginalName());
                $file_name  = explode('.', $file_name)[0];
                $file_name  = str_replace(' ', '-', $file_name);
                $filename   = $file_name . '-' . time() . rand(0, 9999) . '.' . $licence->getClientOriginalExtension();
                $licence->move(public_path() . '/uploads/licence/',$filename);
                $image_url = 'uploads/licence/' . $filename;
                $user->trader_licence = $image_url;
                $user->save();
            }
            $params = [                
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'email' => $user->email,
                "mobile" => $user->mobile,
                "address" => $user->address,
                "abn_acn" => $user->abn_acn,
                'skill_category_id' => $user->skill_category_id,
                'badge_id' => $user->badge_id,
                'profile_picture' => url($user->profile_picture),     
                'trader_licence' => url($user->trader_licence),     
            ];
            return $this->responseApi($params, true, 'Account Updated Successfully.', 200);
        }
    } 
    /**
     * Trader Logout (Revoke the token)
     *       
    */
    public function logout(Request $request){
        $request->user()->token()->revoke();
        return $this->responseApi([], true, 'Logout Successfully', 200);
    }
    /**
     * Send email to reset password
     *       
    */
    public function forgotPass(Request $request){       
        $validator = Validator::make($request->all(), [
           'email' => 'required|email|exists:users,email,user_type,3',
        ],[
            'email.required' => 'Email is required',
            'email.email' => 'Email is not valid',
            'email.exists' => __("Email doesn't exists in our system"),
        ]);
        if ($validator->fails()) {
            return $this->responseApi($validator->messages()->all(), false, __('Validation Errors'), 400);
        }
        $user = User::where('email',$request->email)->first();
        $token =Str::random(40);
        DB::table('password_reset_tokens')->where('email',$request->email)->delete();
        DB::table('password_reset_tokens')->insert([
            'email' => $request->email,
            'token' => $token,
            'created_at' => Carbon::now()
        ]);
        #send email
        $name = $user->first_name.' '.$user->last_name;
        Mail::to($user->email)->send(new PasswordReset($name,$token));
        return $this->responseApi([], true, 'Password reset successfully on your email', 200);
    }
    public function getProfile(Request $request){
        $user = $request->user();        
        if($user){
            $params = [
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'email' => $user->email,
                "mobile" => $user->mobile,          
                "address" => $user->address,          
                "abn_acn" => $user->abn_acn,    
                "skill_category_id" => $user->skill_category_id,    
                "badge_id" => $user->badge_id,    
                'profile_picture' => url($user->profile_picture),      
                'trader_licence' => url($user->trader_licence),      
            ];
            return $this->responseApi($params, true, 'Profile data fetched Successfully', 200);
        } else {
            return $this->responseApi([], false, __('Sorry, User does not exist'), 401);
        }
    }

    public function passwordUpdate(Request $request){       
        $validator = Validator::make($request->all(), [
            'current_password' => ['required', new MatchOldPassword],
            'password' => ['required'],
            'confirm_password' => ['same:password'],
        ]);
        if ($validator->fails()) {
            return $this->responseApi($validator->messages()->all(), false, __('Validation Errors'), 400);
        }else{
            $user = $request->user();
            $user->update(['password'=> Hash::make($request->password)]);
            return $this->responseApi([], true, 'Password updated Successfully', 200);
        }
    }

    public function updateProfileImage(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
            ],
            [
                'image.image' => 'The type of the uploaded file should be an image.',
                'image.max' => 'Failed to upload an image. The image maximum size is 2 MB.',
            ]
        );
        if ($validator->fails()) {
            return $this->responseApi($validator->messages()->all(), false, __('Validation Errors'), 417);
        } else {
            $user       = $request->user();
            $image      = $request->file('image');
            $file_name  = strtolower($image->getClientOriginalName());
            $file_name  = explode('.', $file_name)[0];
            $file_name  = str_replace(' ', '-', $file_name);
            $filename   = $file_name . '-' . time() . rand(0, 9999) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path() . '/uploads/profile/',$filename);
            $image_url = 'uploads/profile/' . $filename;
            $user->profile_picture = $image_url;
            $user->save();

            $response = [
                'profile_picture' => url($image_url),
            ];
            return $this->responseApi($response, true, 'Profile image uploaded successfully', 200);
        }
    }
    public function fetchSettings()
    {
        $skills = SkillCategory::where('status',1)->select(['id','name'])->get();
        $badges = Badge::where('status',1)->select(['id','name'])->get();
        $settings = [
            'badges' => [],
            'skills' => $skills,
        ];
        return $this->responseApi($settings, true, 'Settings Fetched', 200);
    }
}
