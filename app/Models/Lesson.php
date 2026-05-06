<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\CourseSection;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Lesson extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_section_id', 'title', 'slug', 'type', 'content', 'duration', 'is_preview', 'sort_order'
    ];

    protected static function booted()
    {
        static::creating(function ($lesson) {
            if (!$lesson->slug) {
                $lesson->slug = \Illuminate\Support\Str::slug($lesson->title) . '-' . uniqid();
            }
        });
    }

    public function section()
    {
        return $this->belongsTo(CourseSection::class, 'course_section_id');
    }

    public function quiz()
    {
        return $this->hasOne(Quiz::class);
    }

    public function assignment()
    {
        return $this->hasOne(Assignment::class);
    }

    public function attachments()
    {
        return $this->hasMany(LessonAttachment::class);
    }

    public function notes()
    {
        return $this->hasMany(StudentNote::class);
    }

    public function questions()
    {
        return $this->hasMany(LessonQuestion::class);
    }

    protected function casts(): array
    {
        return [
            'is_preview' => 'boolean',
        ];
    }

    public function nextLesson()
    {
        $currentSection = $this->section ?? $this->section()->first();
        if (!$currentSection) {
            return null;
        }

        return self::whereHas('section', function ($query) use ($currentSection) {
                $query->where('course_id', $currentSection->course_id);
            })
            ->where('sort_order', '>', $this->sort_order)
            ->orderBy('sort_order', 'asc')
            ->first();
    }

    public function previousLesson()
    {
        $currentSection = $this->section ?? $this->section()->first();
        if (!$currentSection) {
            return null;
        }

        return self::whereHas('section', function ($query) use ($currentSection) {
                $query->where('course_id', $currentSection->course_id);
            })
            ->where('sort_order', '<', $this->sort_order)
            ->orderBy('sort_order', 'desc')
            ->first();
    }

    public function getVideoEmbedUrl()
    {
        $url = $this->content;
        
        // YouTube detection
        if (preg_match('/(youtube\.com\/|youtu\.be\/|youtube-nocookie\.com\/)/', $url)) {
            preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $url, $match);
            $id = $match[1] ?? null;
            return $id ? "https://www.youtube.com/embed/{$id}" : null;
        }

        // Vimeo detection
        if (preg_match('/vimeo\.com\//', $url)) {
            preg_match('/vimeo\.com\/(?:channels\/(?:\w+\/)?|groups\/(?:[^\/]*)\/videos\/|album\/(?:\d+)\/video\/|video\/|)(\d+)(?:$|\/|\?)/', $url, $match);
            $id = $match[1] ?? null;
            return $id ? "https://player.vimeo.com/video/{$id}" : null;
        }

        return null;
    }
}
