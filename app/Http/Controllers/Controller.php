<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

use App\Services\LedgerService;
use App\Models\InstalledApp;
use App\Models\ManageApps;


class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    protected $ledgerService;

    public function __construct(LedgerService $ledgerService)
    {
        $this->ledgerService = $ledgerService;
    }

    public function dashboard()
    {
        $user = auth()->user();
        
        $totalApps = ManageApps::where('status', 1)->count();

        $installed = InstalledApp::where('user_id', $user->id)
            ->where('is_install', 1)
            ->count();

        $newApps = ManageApps::where('status', 1)
            ->where('created_at', '>=', now()->subDays(10))
            ->count();

        $latestBook = $this->ledgerService->get("/books/latest");

        return view('dashboard', compact('totalApps', 'installed', 'newApps', 'latestBook'));
    }
}
