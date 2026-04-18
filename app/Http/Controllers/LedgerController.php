<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Exports\DownloadTransactions;
use Maatwebsite\Excel\Facades\Excel;
use App\Services\LedgerService;
use Illuminate\Http\Request;

class LedgerController extends Controller
{
    protected $ledgerService;

    public function __construct(LedgerService $ledgerService)
    {
        $this->ledgerService = $ledgerService;
    }

    public function listLedgerBooks(Request $request)
    {
        try {
            return view('apps.expense-tracker.index-book');
        } catch (\Throwable $e) {
            return response()->json(['status' => 0]);
        }
    }

    public function getEntries(Request $request)
    {
        try {
            $id = $request->id ?? '69241b855c969bc47db164da';
            $bookData = $this->ledgerService->get("/books/all/{$id}");
            return view('apps.expense-tracker.index', compact('id', 'bookData'));
        } catch (\Throwable $e) {
            return response()->json(['status' => $e]);
        }
    }

    public function getCategories($bookId)
    {
        try {
            $bookId = $bookId ?? '69241b855c969bc47db164da';
            $page = request('page');
            return $this->ledgerService->get("/books/{$bookId}/categories?page={$page}");
        } catch (\Throwable $e) {
            return response()->json(['status' => 0]);
        }
    }

    public function getRequests(Request $request)
    {
        try {
            $bookId = $request->book_id ?? '69241b855c969bc47db164da';
            
            switch ($request->request_type) {

                case 1:
                    $data = [
                        'type'        => $request->options,
                        'date'        => $request->date,
                        'amount'      => $request->amount,
                        'category_id' => $request->category_id,
                        'remarks'     => $request->remarks,
                        'book_id'     => $bookId,
                        'is_deleted'  => false
                    ];

                    return $request->transaction_id
                        ? $this->ledgerService->put("/books/{$bookId}/records/{$request->transaction_id}", $data)
                        : $this->ledgerService->post("/books/{$bookId}/records", $data);

                case 2:
                    return $this->getCategories($bookId);

                case 3:
                    $data = [
                        'name'       => $request->category_name,
                        'book_id'    => $bookId,
                        'status'     => 1,
                        'is_deleted' => false
                    ];

                    return $request->category_id
                        ? $this->ledgerService->put("/books/{$bookId}/categories/{$request->category_id}", $data)
                        : $this->ledgerService->post("/books/{$bookId}/categories", $data);

                case 4:
                    return $this->ledgerService->delete("/books/{$bookId}/categories/{$request->category_id}");

                case 5:
                    $query = http_build_query([
                        'page'        => $request->query('page', 1),
                        'category_id' => $request->category_id ?? ''
                    ]);

                    $data = $this->ledgerService->get("/books/{$bookId}/records?{$query}");
                    $categories = $this->ledgerService->get("/books/{$bookId}/categories");

                    return view('apps.expense-tracker.renderFiles.transactions', compact('data', 'categories'));

                case 6:
                    return $this->ledgerService->delete("/books/{$bookId}/records/{$request->transaction_id}");

                case 7:
                    $data = $this->ledgerService->get("/books/all/");
                    return view('apps.expense-tracker.renderFiles.import-categories', compact('data', 'bookId'));

                case 8:
                    $data = [
                        'categories' => $request->categories,
                        'book_id'    => $bookId,
                        'status'     => 1,
                        'is_deleted' => false
                    ];
                    return $this->ledgerService->post("/books/{$bookId}/categories/bulk", $data);

                default:
                    return response()->json(['status' => 0], 400);
            }

        } catch (\Throwable $e) {
            return response()->json(['status' => 0]);
        }
    }

    public function transactionsDownload()
    {
        // try {
        //     $bookId = request('book_id');
        //     $response = $this->ledgerService->get("/books/{$bookId}/records");
        //     $transactions = $response['data'] ?? [];
        //     $fileName = 'ExpenseTrackerTransactions' . date('YmdHi') . '.xlsx';
        //     return Excel::download(new DownloadTransactions($transactions), $fileName);
        // } catch (\Throwable $e) {
        //     return response()->json(['status' => 0]);
        // }
    }
}