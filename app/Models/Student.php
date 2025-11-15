<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'telephone',
        'cin',
        'bac_number',
        'status',
        'rejection_reason',
    ];

    protected $casts = [
        'status' => 'string',
    ];

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    public function bacDocument()
    {
        return $this->documents()->where('type', 'bac')->first();
    }

    public function cinDocument()
    {
        return $this->documents()->where('type', 'cin')->first();
    }
}


