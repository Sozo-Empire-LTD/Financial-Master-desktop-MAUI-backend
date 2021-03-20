<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TransactionType extends Model
{
    public function amount(){
        $total = 0;
        $ps = $this->transactions()->where('business_id',get_b())->get();
        foreach($ps as $p){
            $total += $p->amount;
        }
        return $total;
    }

    public function transactions(){
        return $this->hasMany(Transactions::class,'type_id');
    }

}
