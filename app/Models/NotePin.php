<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotePin extends Model
{
    protected $fillable = ['user_id',  'pin_hash'];

    protected $hidden = ['pin_hash'];
}
