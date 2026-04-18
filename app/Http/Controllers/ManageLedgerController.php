<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\LedgerService;

class ManageLedgerController extends Controller
{
    protected $ledgerService;
    public function __construct(LedgerService $ledgerService)
    {
        $this->ledgerService = $ledgerService;
    }
    public function bookMethods(Request $request)
    {
        $data = $request->all();
        $type = $data['type'] ?? 1;
        switch ($type) {
            case 1:
                return $this->getBooks($request);

            case 2:
                return $this->addBook($data);

            case 3:
                return $this->updateBook($data['id'], $request);

            case 4:
                return $this->deleteBook($data['id']);

            default:
                return $this->getBooks($request);
        }    
    }   
    public function getBooks(Request $request)
    {
        $page = $request->get('page', 1);
        $data = $this->ledgerService->get('/books?page=' . $page);

        if ($request->ajax()) {           
            return view('apps.expense-tracker.renderFiles.books', compact('data'));
        }

        return view('apps.expense-tracker.index-book', compact('data'));
    } 

    public function addBook($data)
    {
        $response = $this->ledgerService->post('/books', $data);
        return $response;
    }

    public function updateBook($id, Request $request)
    {
        $data = $request->all();
        $response = $this->ledgerService->put("/books/$id", $data);
        return response()->json($response);
    }

    public function deleteBook($id)
    {
        $response = $this->ledgerService->delete("/books/$id");
        return response()->json($response);
    }
}
