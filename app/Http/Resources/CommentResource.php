<?php

namespace App\Http\Resources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
class CommentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {           
        $user       = $request->user();  
        $isOwner    = false;
        if($user->id==$this->user_id){
            $isOwner    = true;
        } 
        $likes      = $this->likes;
        return [
            'id'=>$this->id,
            'is_owner'=>$isOwner,
            'user_id'=>$this->user_id,
            'comment'=>$this->comment,
            'like_count'=>$likes->count(),
            'user_likes'=>CommentLikeResource::collection($likes),     
            'parent_id'=>$this->parent_id,
            'created_at'=>$this->created_at,
        ];
    }
}
