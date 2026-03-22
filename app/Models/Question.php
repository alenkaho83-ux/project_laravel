<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable=['phone', 'message', 'sku_id'];

    public function sku(){
        return $this->belongsTo(Sku::class);
    }
    
 
}
