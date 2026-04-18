<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\InstalledApp;
use App\Models\ManageApps;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class ManageAppController extends Controller
{
    public function index()
    {
        $list = ManageApps::with('user_installed')->where('status', 1)->get();
        return view('apps.index', compact('list'));
    }

    public function add($id, $status)
    {
        $installed_app = InstalledApp::updateOrCreate(
            [
                'app_id' => $id,
                'user_id' => Auth::id(),
            ],
            [
                'is_install' => $status,
            ]
        );

        if ($installed_app->is_install == '1') {
            Session::flash('toast_message', 'App installed successfully!');
        } else {
            Session::flash('toast_message', 'App uninstalled successfully!');
        }

        return redirect()->back();
    }

    public function addAll($status)
    {
        try {
            $userId = Auth::id();
            $appIds = ManageApps::where('status', 1)->pluck('id');

            if ($appIds->isEmpty()) {
                return response()->json(['status' => false, 'message' => 'No active apps found.']);
            }

            $affectedRows = 0;

            foreach ($appIds as $appId) {
                $app = InstalledApp::updateOrCreate(
                    ['user_id' => $userId, 'app_id' => $appId],
                    ['is_install' => $status]
                );

                if ($app->wasChanged() || $app->wasRecentlyCreated) {
                    $affectedRows++;
                }
            }
            
            if ($affectedRows === 0) {
                $message = $status == 1 
                    ? 'All apps are already installed.' 
                    : 'All apps are already uninstalled.';
            } else {
                $message = $status == 1 
                    ? "Successfully installed $affectedRows new app(s)!" 
                    : "Successfully uninstalled $affectedRows app(s)!";
            }

            return response()->json([
                'status'  => true,
                'message' => $message,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong!',
            ], 500);
        }
    }

    public function updateTour(Request $request){
        $menu = DB::table('tour_menus')->where('menu_name',$request->app)->first();
        if(!$menu) return false;
        
        DB::table('tour_user_status')
        ->updateOrInsert(
            [ 
                'tour_id' => $menu->id,
                'user_id' => auth()->id(),
            ],
            [ 
                'status' => $request->status ?? 0,
                'updated_at' => now(), // Optional, if your table uses timestamps
            ]
        );

        return true;
    }

}
