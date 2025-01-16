<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;
use App\Models\{User};
class MessageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {            
        $user = $this->user;
        $isAttachment = false;
        $attachment = '';
        if($this->attachment){
            $isAttachment = true;
            $attachment = json_decode($this->attachment);
        }
        $isSender = false;
        if(Auth::user()->id == $this->sender->id){
            $isSender = true;
        }
        $isonline = false;
        if(Auth::user()->is_logged_in == 1){
            $isonline = true;
        }
        return [  
            'id'=>$this->id,    
            'unread_count'=>1,     
            'is_online'=>$isonline,     
            'from_id' =>$this->sender->id,
            'isSender'=>$isSender,
            'isSeen'=>($this->seen)?true:false,
            'from_user' =>[
                'id'=>$this->sender->id,
                'name'=>$this->sender->first_name,
                'profile_picture'=>$this->sender->profile_picture
            ] ,
            'to_id' =>$this->receiver->id,
            'to_user' => [
                'id'=>$this->receiver->id,
                'name'=>$this->receiver->first_name,
                'profile_picture'=>$this->receiver->profile_picture
            ], 
            'timeAgo'=>$this->updated_at,
            'body' => $this->body,
            'hasAttachment'=> $isAttachment,
            'attachment' => ($this->attachment) ? url('storage/attachments/'.$attachment->new_name) : null,
        ];
    }
}
