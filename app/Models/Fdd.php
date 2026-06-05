<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fdd extends Model
{
    protected $fillable = [
        'name',
        'description'
    ];

    public function members()
    {
        return $this->belongsToMany(User::class, 'fdd_user')
            ->withPivot(['status', 'approved_by', 'approved_at'])
            ->withTimestamps();
    }
}