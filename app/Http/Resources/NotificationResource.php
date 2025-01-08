<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResource extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        $type = $this->type_text;
        if(in_array($this->type,[6,7])){
            $type = 'post';
        }
        return [
           'id'=>$this->id,
           'message'=>$this->message,
           'type'=>$type,
           'reference_id'=>$this->reference_id,
        ];
    }
}