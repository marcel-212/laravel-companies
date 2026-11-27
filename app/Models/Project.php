<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $casts = [
        'start_date' => 'date',
        'due_date' => 'date',
    ];
    
    protected $fillable = [
        'company_id',
        'name',
        'description',
        'status',
        'type',
        'expected_revenue',
        'budget',
        'start_date',
        'due_date',
        'priority',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
