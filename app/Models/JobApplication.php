<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class JobApplication extends Model
{
    use HasFactory;
    protected $table = 'task_applications';

    public function Trader()
    {
            return $this->belongsTo(User::class, 'bidder_id');
    }

}
