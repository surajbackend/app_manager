<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InstalledApp extends Model
{
    use HasFactory;
    protected $table = 'installed_apps';
    protected $fillable = [
        'app_id', 
        'user_id',
        'is_install',
    ];

}
