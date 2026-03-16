<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tenant_unit extends Model
{
    use HasFactory;
    protected $fillable = ['vacate_date','status'];
}
