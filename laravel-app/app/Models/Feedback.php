<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Feedback extends Model
{
    use SoftDeletes;
    protected $fillable = ['category_id', 'name', 'email', 'message', 'status', 'is_urgent', 'meta'];
    protected $casts = ['is_urgent' => 'boolean', 'meta' => 'array']; 
}
