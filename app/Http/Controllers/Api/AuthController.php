<?php
namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\User;
class AuthController extends BaseController
{    

    /**
     * Trader Login
     *       
     * @param  [string] email
     * @return [string] password
    */
    public function traderLogin(Request $request)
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
   
                $user_access_data = [
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'email' => $user->email,
                    "mobile" => $user->mobile,
                    'token' => $tokenResult->accessToken,
                    'token_type' => 'Bearer',
                    'expires_at' => Carbon::parse($tokenResult->token->expires_at)->toDateTimeString(),
                ];
                return $this->responseApi($user_access_data, true, 'User Login Successfully', 200);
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
    public function traderRegister(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|max:50|min:2|regex:/^[a-zA-Z ]*$/',
            'last_name' => 'required|max:50|min:2|regex:/^[a-zA-Z ]*$/',
            'email' => 'required||max:50|min:5|email|regex:/^[A-z0-9_.]+[@][A-z0-9_\-]+([.][A-z0-9_\-]+)+[A-z.]{1,4}$/|unique:users,email',
            'mobile' => 'required|min:8|max:15|regex:/^[\+?\d\s]*$/|unique:users,mobile',
            'address'=>'required',
            'password' => 'required|min:8|max:25|regex:/^.*(?=.{8,})(?=.*[a-z])(?=.*[\W]).*$/',
            'abn_acn'=>'required|unique:users,abn_acn',
        ]);
        if ($validator->fails()) {
            return $this->responseApi($validator->messages()->all(), false, __('Validation Errors'), 400);
        } else {
            $input = $request->all();           
            $input['password'] = Hash::make($input['password']);                 
            $user = User::create($input);           
            $user->assignRole('trader');
            $tokenResult = $user->createToken('authToken');
            $token = $tokenResult->token;
            $token->save();         

            $user_access_data = [
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'email' => $user->email,
                "mobile" => $user->mobile,
                'token' => $tokenResult->accessToken,
                'token_type' => 'Bearer',
                'expires_at' => Carbon::parse($tokenResult->token->expires_at)->toDateTimeString(),
            ];
            return $this->responseApi($user_access_data, true, 'Account Registered Successfully.', 200);
        }
    }    
    /**
     * Trader Logout (Revoke the token)
     *       
    */
    public function traderLogout(Request $request){
        $request->user()->token()->revoke();
        return $this->responseApi([], true, 'Logout Successfully', 200);
    }
}
