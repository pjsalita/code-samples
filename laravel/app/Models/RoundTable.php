<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class RoundTable extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id',
        'round_table_number',
        'status',
        'is_primary',
    ];

    // Define relationships, if needed
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
