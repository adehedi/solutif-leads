<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeadPhone extends Model
{
    use HasFactory;

    protected $fillable = ['lead_id', 'phone_number'];

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }
}
