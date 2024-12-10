<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Chatify\Traits\UUID;

class ChMessage extends Model
{
    use UUID;
    
    public function sender()
    {
        return $this->hasOne(User::class, 'id', 'from_id');
    }

    public function receiver()
    {
        return $this->hasOne(User::class, 'id', 'to_id');
    }
}
