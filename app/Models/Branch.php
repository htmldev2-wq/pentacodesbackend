<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    protected $fillable = [
        'country',
        'flag_icon_path',
        'company_line',
        'address',
        'sort_order',
    ];
}
