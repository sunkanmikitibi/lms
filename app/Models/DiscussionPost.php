<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiscussionPost extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'user_id',
        'parent_id',
        'title',
        'body',
        'is_solution',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parent()
    {
        return $this->belongsTo(DiscussionPost::class, 'parent_id');
    }

    public function replies()
    {
        return $this->hasMany(DiscussionPost::class, 'parent_id')->with('user')->orderBy('created_at');
    }
}
