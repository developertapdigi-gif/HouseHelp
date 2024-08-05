<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable,HasRoles;
    CONST ROLE = ['admin'=>1,'company'=>2,'trader'=>3];
    CONST STATUS = ['Pending','Approved','Blocked'];
    protected $guarded = [];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function Company()
    {
        return $this->belongsTo(static::class, 'company_id');
    }

    public static function getCompanyList(){
        $agency = User::where('user_type',User::ROLE['company'])->get();
        return $agency;
    }
}
