<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Note extends Model
{
    use SoftDeletes;

    public const PRIORITIES = ['low', 'medium', 'high'];

    public const CATEGORIES = ['study', 'work', 'personal'];

    protected $fillable = [
        'title',
        'content',
        'is_pinned',
        'is_completed',
        'priority',
        'category',
    ];

    protected function casts(): array
    {
        return [
            'is_pinned' => 'boolean',
            'is_completed' => 'boolean',
        ];
    }
}
