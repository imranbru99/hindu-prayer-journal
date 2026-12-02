<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrayerPage extends Model
{
    protected $table = 'prayer_pages';

    protected $fillable = ['page_title', 'prayed_on', 'held_name', 'private', 'minutes', 'watch', 'words'];

    protected $casts = ['prayed_on' => 'date', 'private' => 'boolean'];
}
