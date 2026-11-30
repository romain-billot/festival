<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'description',
        'description_en',
        'notes',
    ];

    public function markets()
    {
        return $this->hasMany(Market::class);
    }

    public function locationPlans()
    {
        return $this->hasMany(LocationPlan::class);
    }
}
