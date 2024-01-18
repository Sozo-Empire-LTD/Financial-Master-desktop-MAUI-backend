<?php

// app/Models/Currency.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    protected $table = 'currency'; // Specify the table name if it's different

    protected $fillable = ['name', 'rate', 'date_created', 'date_edited'];

    public $timestamps = false; // If you don't have created_at and updated_at columns

    // Add any other model logic or relationships here
}
