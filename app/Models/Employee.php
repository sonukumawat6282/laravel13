<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
    'name',
    'email',
];


protected $hidden = [
    'created_at',
    'updated_at',
];


public function details()
{
    return $this->hasOne(EmployeeDetail::class);
}
}
