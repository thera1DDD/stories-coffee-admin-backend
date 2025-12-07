<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MainSliderData extends Model
{
    use HasFactory;


    protected $fillable =

        [
           "first_quote",
           "second_quote",
           "media_file",
           "yellow_quote",
        ];
}
