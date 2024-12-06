<?php
// app/Models/BudgetSection.php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BudgetSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug', 'business_id', 'name', 'type'
    ];

    // If needed, define relationships to other models
    public function business()
    {
        return $this->belongsTo(Business::class, 'business_id');
    }

    public function budgetings()
    {
        return $this->hasMany(Budgeting::class, 'budgeting_section', 'id');
    }
}
