<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

use App\Models\InstalledApp;
use App\Models\ManageApps;


class ManageAppAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public $installApp = null;

    public function handle(Request $request, Closure $next)
    {   
        if($request->app_id !== null){

            $installApp = $this->installedApp();  
            
            if(in_array($request->app_id, $installApp)){
                return $next($request);

            }else{
                session()->flash('err_message', 'App is not active.');
                return redirect()->route('apps.manage');
                $app = ManageApps::where('id',$request->app_id)->first();
                if($app){
                    if($app->status === 0){
                            session()->flash('err_message', 'App is not active.');
                            return redirect()->route('apps.manage');

                    }else{
                        session()->flash('err_message', 'Please install the app from Manage Apps.');
                        return redirect()->route('apps.manage');
                    }
                }else{
                    session()->flash('err_message', 'Invalid App.');
                    return redirect()->route('apps.manage');
                }

            }   
        }
        
        return $next($request);
    }

    public function installedApp(){
        if($this->installApp === null){
            $installAppIds = InstalledApp::where('user_id',auth()->user()->id)->where('is_install',1)->pluck('app_id')->toArray();
            $this->installApp = ManageApps::whereIn('id',$installAppIds)->where('status',1)->pluck('id')->toArray();
        }
        return $this->installApp;
    }
}
