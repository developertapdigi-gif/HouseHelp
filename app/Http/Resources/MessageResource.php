<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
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
        }
        return [           
            'from_id' =>$this->sender->id,
            'isSender'=>true,
            'isSeen'=>false,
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
            'timeAgo'=> now(),
            'body' => $this->body,
            'hasAttachment'=> $isAttachment,
            'attachment' => ($attachment) ? url('storage/attachments/'.$attachment) : null,
        ];
    }
}
