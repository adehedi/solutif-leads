<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'name'];

    public function regencies()
    {
        return $this->hasMany(Regency::class);
    }

    public function leads()
    {
        return $this->hasMany(Lead::class);
    }
}
