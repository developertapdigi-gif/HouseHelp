<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Notification extends Model
{
    use HasFactory;
    protected $guarded = [];


    public static function getNotificationsByRecieverId($userid){
        $user = User::find($userid);
        $data = [];
        if($user->user_type == User::ROLE['agency']){
           $data = Notification::where('receiver_id',$userid)->paginate(4);
        }
        else{
           $data = Notification::orderby('id', 'desc')->paginate(4);
        }        
        return $data;
    }

    public function Sender(){
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function Receiver(){
        return $this->belongsTo(User::class, 'receiver_id');
    }
}
