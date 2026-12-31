<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Approval extends Model
{
    protected $fillable = [
        'leave_request_id',
        'approver_id',
        'stage',
        'decision',
        'notes',
        'decided_at',
    ];
}