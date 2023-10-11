<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    public $table = "categories";

    protected $fillable = [
        'name',
        'business_id',
        'description',
        'slug',
        'type',
        'logged_by',
        'category_id'
    ];

    protected $with = ['parent'];

    public function products()
    {
        return $this->hasMany(Product::class, 'category_id');
    }

    public function expenses()
    {
        return $this->hasMany(Expenses::class, 'expenses_category');
    }

    public function incomes()
    {
        return $this->hasMany(Income::class, 'income_category');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'logged_by');
    }

    public function parent()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class);
    }

    public function amount($type, $from, $to)
    {
        $total = 0;
        if ($type == 'income') {
            foreach ($this->incomes()->whereDate('updated_at', '>=', Carbon::createFromFormat('d/m/Y', $from)->format('Y-m-d'))->whereDate('updated_at', '<=', Carbon::createFromFormat('d/m/Y', $to)->format('Y-m-d'))->get() as $i) {
                $total += $i->amount;
            }
        } else {
            foreach ($this->expenses()->whereDate('updated_at', '>=', Carbon::createFromFormat('d/m/Y', $from)->format('Y-m-d'))->whereDate('updated_at', '<=', Carbon::createFromFormat('d/m/Y', $to)->format('Y-m-d'))->get() as $i) {
                $total += $i->amount;
            }
        }

        return $total;
    }
}
