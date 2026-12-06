<?php

namespace App\Models;

use App\Enums\City;
use App\Enums\Ward;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'street',
        'ward',
        'city',
    ];

    protected $appends = [
        'address',
    ];

    public function getAddressAttribute() {
        $wardLabel = Ward::from($this->ward)->getLabel();
        $cityLabel = City::from($this->city)->getLabel();
        return implode(', ', array_filter([$this->street, $wardLabel, $cityLabel]));
    }
    
    public function ingredients()
    {
        return $this->belongsToMany(Ingredient::class);
    }
}
