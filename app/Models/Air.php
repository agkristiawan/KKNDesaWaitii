<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Air extends Model
{
    protected $fillable = ['Location', 'Temp', 'pH', 'ppt', 'mScm', 'saltpercent', 'saltppt', 'saltSG', 'mV'];
}
