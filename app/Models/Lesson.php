<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Lesson extends Model
{
    use HasFactory;

    protected $fillable = [
        'section_id',
        'title',
        'content',
        'type',
        'resource_type',
        'video_url',
        'video_file_path',
        'pdf_file_path',
        'attachment_file_path',
        'pptx_file_path',
        'duration',
        'order',
        'is_preview',
        'quiz_questions',
    ];

    protected $casts = [
        'duration' => 'integer',
        'order' => 'integer',
        'is_preview' => 'boolean',
        'quiz_questions' => 'array',
    ];

    protected $appends = [
        'video_file_url',
        'pdf_file_url',
        'attachment_file_url',
        'pptx_file_url',
    ];

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function progress()
    {
        return $this->hasMany(LessonProgress::class);
    }

    public function getVideoFileUrlAttribute(): ?string
    {
        return $this->video_file_path ? url(Storage::disk('public')->url($this->video_file_path)) : null;
    }

    public function getPdfFileUrlAttribute(): ?string
    {
        return $this->pdf_file_path ? url(Storage::disk('public')->url($this->pdf_file_path)) : null;
    }

    public function getAttachmentFileUrlAttribute(): ?string
    {
        return $this->attachment_file_path ? url(Storage::disk('public')->url($this->attachment_file_path)) : null;
    }

    public function getPptxFileUrlAttribute(): ?string
    {
        return $this->pptx_file_path ? url(Storage::disk('public')->url($this->pptx_file_path)) : null;
    }
}
