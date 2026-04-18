<?php

namespace App\Services;

use App\Models\InstalledApp;
use App\Models\ManageApps;

class UserService
{
   
    protected $installApp = null;    

    public function installedApp(){
        if($this->installApp === null){
            $installAppIds = InstalledApp::where('user_id',auth()->user()->id)->where('is_install',1)->pluck('app_id')->toArray();
            $this->installApp = ManageApps::whereIn('id',$installAppIds)->where('status',1)->pluck('id')->toArray();
        }
        return $this->installApp;
    }
}
