<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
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
            'title'=>$this->title,
            'location'=>$this->location,
            'short_description'=>$this->short_description,
            'content'=>$this->content,
            'skill_id'=>$this->skill_id,
            'post_type'=>$this->post_type,
            'status'=>$this->status,
            'created_at'=>$this->created_at,
            'updated_at'=>$this->updated_at,                     
            'likes'=>0,
            'comments'=>0,
            'author'=>new UserResource($this->author),
            'galleries'=>GalleryResource::collection($this->gallery),
        ];
    }
}
