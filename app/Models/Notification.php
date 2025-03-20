<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Services\FirebaseNotificationService;
class Notification extends Model
{
    use HasFactory;
    protected $guarded = [];
    CONST TYPE = [
        1=>'New job published',
        2=>'New application received',
        3=>'Application accepted',
        4=>'Application rejected',
        5=>'Review received',
        6=>'Comment received',
        7=>'Endorsement received',
        8=>'Completed Job',
        9=>'Cancel Job',
        10=>'Complaint Trader',
        11=>'Friend Request Received',
        12=>'Accept Friend Request',
        13=>'Extended Job Date',
        14=>'Post Like',
        15=>'Endrosement Accepted',
        16=>'Endrosement Rejected',
        17=>'Post Comment',
        18=>'Post Like',
        19=>'WithDraw Bid',
        20=>'agency extend date to agency',
    ];
    public static function getNotificationsByRecieverId($userid){
        $user = User::find($userid);
        $data = [];
        if($user->user_type == User::ROLE['agency']){
           $data = Notification::whereRaw('receiver_id = '.$userid.' and is_viewed =0')->orderby('id', 'desc')->paginate(4);
        }elseif($user->user_type == User::ROLE['agency_sub_user']){
            $data = Notification::whereRaw('receiver_id ='.$userid.' and is_viewed =0')->orderby('id', 'desc')->paginate(4);
        }
        else{
           $data = Notification::where('is_viewed',0)->orderby('id', 'desc')->paginate(4);
        }       
        return $data;
    }

    public static function getNotificationsByRecieverIdCount($userid){
        $user = User::find($userid);
        $data = [];
        if($user->user_type == User::ROLE['agency']){
           $data = Notification::whereRaw('receiver_id = '.$userid.' and is_viewed =0')->orderby('id', 'desc')->count();
        }elseif($user->user_type == User::ROLE['agency_sub_user']){
            $data = Notification::whereRaw('receiver_id ='.$userid.' and is_viewed =0')->orderby('id', 'desc')->count();
        }
        else{
           $data = Notification::where('is_viewed',0)->orderby('id', 'desc')->count();
        }       
        return $data;
    }

    //Recent Activities
    public static function getNotificationsForDashboard($userid){
        $user = User::find($userid);
        $data = [];
        if($user->user_type == User::ROLE['agency_sub_user']){
            $data = Notification::whereRaw('receiver_id ='.$userid.' and is_viewed =0')->orderby('id', 'desc')->paginate(4);
        }elseif($user->user_type == User::ROLE['agency']){
            $data = Notification::whereRaw('receiver_id ='.$userid.' and is_viewed =0')->orderby('id', 'desc')->paginate(4);
        }else{
           $data = Notification::where('is_viewed',0)->orderby('id', 'desc')->paginate(4);
        }   
        return $data;
    }

    public function Sender(){
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function Receiver(){
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function sendNotification($message){       
        $firebaseService = new FirebaseNotificationService();
       return $firebaseService->sendPushNotificationSync($message); 
    }
    public function saveNotification($data){    
        return self::create($data);
    }
    public static function getTypename($typeid){
        $type = [
            1=>'New job published',
            2=>'New application received',
            3=>'Application accepted',
            4=>'Application rejected',
            5=>'Review received',
            6=>'Comment received',
            7=>'Endorsement received',
            8=>'Completed Job',
            9=>'Cancel Job',
            10=>'Complaint Trader',
            11=>'Friend Request Received',
            12=>'Accept Friend Request',
            13=>'Extended Job Date',
            14=>'Endrosement Like',
            15=>'Endrosement Accepted',
            16=>'Endrosement Rejected',
            17=>'Post Comment',
            18=>'Post Like',
            19=>'WithDraw Bid',
            20=>'agency extend date to agency',
        ];
        return $type[$typeid];
    }
}
