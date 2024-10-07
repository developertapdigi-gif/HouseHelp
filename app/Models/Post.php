<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\SkillCategory;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
#[ObservedBy([\App\Observers\PostObserver::class])]
class Post extends Model
{
    use HasFactory;

    public function SkillCategory()
    {
        return $this->hasOne(SkillCategory::class, 'id', 'skill_id');
    }

    public function author()
    {
        return $this->hasOne(User::class, 'id', 'author_id');
    }
}
