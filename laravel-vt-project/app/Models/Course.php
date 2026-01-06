<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    // Тук изброявам всички полета, които ще записваме чрез формата
    protected $fillable = [
        'title',            // Име на курса
        'start_date',       // Дата
        'duration',         // Времетраене
        'image_path',       // Път към файл/снимка
        'instructor_id',    // ID на преподавател
        'organization_id',  // ID на организация
        'location_id'       // ID на място
    ];

    // Връзка: Курсът ПРИНАДЛЕЖИ на един преподавател
    public function instructor()
    {
        return $this->belongsTo(Instructor::class);
    }

    // Връзка: Курсът ПРИНАДЛЕЖИ на една организация
    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    // Връзка: Курсът ПРИНАДЛЕЖИ на едно място
    public function location()
    {
        return $this->belongsTo(Location::class);
    }
}