<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;

    // Позволяваме масово попълване на името
    protected $fillable = ['name'];

    // Връзка: Едно населено място може да има много курсове
    public function courses()
    {
        return $this->hasMany(Course::class);
    }
}