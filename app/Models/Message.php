<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    // Fields that can be mass assigned
    protected $fillable = [
        'name',
        'phone',
        'email',
        'message'
    ];
    public function user() {
        return $this->belongsTo(User::class);
    }

}
