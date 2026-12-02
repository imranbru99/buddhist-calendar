<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UposathaDay extends Model
{
    protected $table = 'uposatha_days';

    protected $fillable = ['observance', 'falls_on', 'tradition', 'gather', 'country', 'lunar_label', 'note'];

    protected $casts = ['falls_on' => 'date', 'gather' => 'boolean'];
}
