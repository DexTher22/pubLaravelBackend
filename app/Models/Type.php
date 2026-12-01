<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Type extends Model {

    use HasFactory;

    protected $fillable = ['type'];
    
    public $timestamps = false;

    public function drink(): HasMany {

        return $this->hasMany( Drink::class );
    }

}
