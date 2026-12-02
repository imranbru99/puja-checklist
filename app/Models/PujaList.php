<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PujaList extends Model
{
    protected $table = 'puja_lists';

    protected $fillable = ['puja_name', 'offered_on', 'thali_items', 'leader_name', 'sankalpa', 'home', 'steps'];

    protected $casts = ['offered_on' => 'date', 'sankalpa' => 'boolean', 'home' => 'boolean'];
}
