<?php

namespace App\Http\Resources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\PostLike;
class CommentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {            
        return [
            'id'=>$this->id,
            'user_id'=>$this->user_id,
            'comment'=>$this->comment,
            'parent_id'=>$this->parent_id,
            'created_at'=>$this->created_at,
        ];
    }
}
