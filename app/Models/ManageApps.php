<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManageApps extends Model
{
    use HasFactory;
    protected $table = 'manage_apps';

    protected $fillable = ['id', 'name', 'description', 'status', 'icon'];

    public function user_installed(){
        return $this->hasOne('App\Models\InstalledApp','app_id')->where('user_id',auth()->user()->id);
    }

}
