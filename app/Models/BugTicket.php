<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BugTicket extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'screenshot_path',
        'user_comment',
        'priority',
        'component',
        'steps_to_reproduce',
        'status'
    ];
}
