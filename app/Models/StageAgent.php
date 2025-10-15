<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StageAgent extends Model
{
    use HasFactory;

    protected $fillable = [
        'stage_id',
        'agent_name',
        'phone',
        'email',
        'notes',
    ];

    public function stage()
    {
        return $this->belongsTo(Stage::class);
    }
}