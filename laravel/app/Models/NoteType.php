<?php

namespace App\Models;

class NoteType extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['name', 'active'];

    /**
     * Get the notes associated with this type.
     */
    public function notes()
    {
        return $this->hasMany(Note::class, 'note_type_id');
    }
}
