<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Budgeting extends Model
{
    use HasFactory;

    protected $table = 'budgeting';

    protected $fillable = [
        'budget_group_id',
        'category_id',
        'budget',
        'description',
        'start_date',
        'end_date',
        'year',
        'business_id', // Newly added field
        'budget_type', // Newly added field
        'budget_code',
        'slug',
        'budgeting_section',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'budget' => 'decimal:2',
    ];

    // Relationships
    public function budgetGroup()
    {
        return $this->belongsTo(Category::class, 'budget_group_id', 'id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function business()
    {
        return $this->belongsTo(Business::class, 'business_id'); // Relationship to Business model
    }

    public function budgetSection()
    {
        return $this->belongsTo(BudgetSection::class, 'budget_section', 'id');
    }
}
