<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class Project extends Model

{
    protected $fillable = [
        'title',
        'description',
        'technologie',
    ];
    protected $casts = [
    'technologie' => 'array', 
    'created_at' => 'datetime',
    'update_at' => 'datetime',
 ];

 public function tasks()
{
    return $this->hasMany(Task::class);
}
}



