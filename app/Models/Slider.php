<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\Translatable;

class Slider extends Model
{
    use Translatable;
    protected $fillable = ['name','name_en','image'];
}
