<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoundTableGroup extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description'];

    public function events()
    {
        return $this->hasMany(RoundTableEvent::class);
    }

    public function members()
    {
        return $this->hasMany(MemberDetail::class, 'primary_group_id');
    }
}
