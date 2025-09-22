<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Note extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['note_type_id', 'record_id', 'note', 'active', 'created_by', 'updated_by'];

    /**
     * Get the member that owns the email.
     */
    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * Get the note type that owns the note.
     */
    public function noteType()  // This method name should be singular
    {
        return $this->belongsTo(NoteType::class);
    }
}
