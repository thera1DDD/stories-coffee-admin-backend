<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlueLineHeader extends Model
{
    use HasFactory;

    protected $fillable =
        [

            "first_phrase",
            "company_phone_number",
            "work_time",
        ];
}
