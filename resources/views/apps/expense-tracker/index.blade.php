@extends('layouts.app')
@section('content')
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/todo.css') }}">
    <style>
        .remarks{
            max-width: 10rem;
        }
    </style>
    <div class="content-header innerPage">
        <div style="width: 100%">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Apps</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Expense Ledger</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="expense-ledger-wrapper">
        <!-- Section Header -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 font-weight-bold">Book: {{ $bookData['data'][0]['title'] ?? 'Personal Expenses' }}</h1>
            <a href="{{ route('apps.ledger.entries.download') }}?book_id={{$id}}" class="d-none d-sm-inline-block btn btn-primary-custom btn-sm shadow-sm download-report-btn">
                <i class="fas fa-download fa-sm mr-2"></i>Report
            </a>
        </div>
        @include('partials.message')
        <!-- Stats Cards Row -->
        <div class="row">
            <!-- Cash In Card -->
            <div class="col-xl-4 col-md-6">
                <div class="expense-ledger-card stat-card">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs text-success">Total Income</div>
                            <div class="h5 mb-0 OverallTotalIncome">₹ 0</div>
                            <!-- <p class="small text-muted">
                                <span class="mr-2"><i class="fa fa-arrow-up"></i> 3.48%</span>
                                <span>Since last month</span>
                            </p> -->
                        </div>
                        <div class="col-auto">
                            <div class="icon-bg income"><i class="fas fa-arrow-down"></i></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cash Out Card -->
            <div class="col-xl-4 col-md-6">
                <div class="expense-ledger-card stat-card">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs text-danger">Total Expenses</div>
                            <div class="h5 mb-0 OverallTotalExpenses">₹ 0</div>
                            <!-- <p class="small text-muted"><span class="mr-2"><i class="fa fa-arrow-up"></i> 12%</span>
                                <span>Higher than usual</span>
                            </p> -->
                        </div>
                        <div class="col-auto">
                            <div class="icon-bg expenses"><i class="fas fa-arrow-up"></i></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Net Balance Card -->
            <div class="col-xl-4 col-md-6">
                <div class="expense-ledger-card stat-card">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs text-info">Net Balance</div>
                            <div class="h5 mb-0 OverallNetBalance">₹ 0</div>
                            <!-- <p class="small text-muted">
                                <span class="mr-2"><i class="fas fa-wallet"></i> Current</span>
                                <span>Available funds</span>
                            </p> -->
                        </div>
                        <div class="col-auto">
                            <div class="icon-bg total"><i class="fas fa-wallet"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8 mb-4">
                <div class="expense-ledger-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="m-0 font-weight-bold">Add Transaction</h5>
                    </div>

                    <form id="add-transaction" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="request_type" value="1">
                        <input type="hidden" name="book_id" value="{{ $id }}">
                        <input type="hidden" name="transaction_id" id="transaction-id">
                        <div class="form-row">
                            <div class="form-group col-xl-3 col-md-6">
                                <label class="small font-weight-bold text-muted">Transaction Type</label>
                                <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
                                    <label class="btn btn-outline-success transaction-type transaction-type-in active">
                                        <input type="radio" name="options" id="option1" value="in" autocomplete="off" checked> Income
                                    </label>

                                    <label class="btn btn-outline-danger transaction-type transaction-type-ex">
                                        <input type="radio" name="options" id="option2" value="out" autocomplete="off"> Expense
                                    </label>
                                    
                                </div>
                            </div>

                            <div class="form-group col-xl-3 col-md-6">
                                <label for="inputDate" class="small font-weight-bold text-muted">Date</label>
                                <input type="date" class="form-control" id="inputDate" name="date" value="{{ date('Y-m-d') }}">
                            </div>

                            <div class="form-group col-xl-3 col-md-6">
                                <label for="inputAmount" class="small font-weight-bold text-muted">Amount (₹)</label>
                                <div class="input-group p-0">
                                    <span class="input-group-text border-0">₹</span>
                                    <input type="number" name="amount" class="form-control border-0" id="inputAmount" placeholder="0.00" style="border-left: none;">
                                </div>
                            </div>

                            <div class="form-group col-xl-3 col-md-6">
                                <label for="inputCategory" class="small font-weight-bold text-muted">Category</label>
                                <select id="inputCategory" name="category_id" class="custom-select"></select>
                            </div>

                            <div class="form-group col-md-12 col-md-12">
                                <label for="inputRemarks" class="small font-weight-bold text-muted">Remarks</label> <br>
                                <textarea name="remarks" class="form-control" id="inputRemarks" placeholder="Short description..."></textarea>
                            </div>

                        </div>

                        <div class="mt-3 text-right">
                            <button type="button" class="btn btn-danger-custom mr-2 clear-btn">
                                Clear
                            </button>
                            <button type="submit" class="btn btn-primary-custom px-4">
                                Save Record
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Categories Management (Right Column) -->
            <div class="col-lg-4 mb-4">
                <div class="categories-card pb-5 h-100 overflow-hidden">
                    <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                        <h5 class="m-0 font-weight-bold">Categories</h5>
                        <button href="#" class="d-sm-inline-block btn btn-primary-custom drawer-import-categories" id="openDrawer">
                            <i class="fas fa-download fa-sm mr-2"></i>Import Categories
                        </button>
                    </div>

                    <div class="p-3 border-bottom bg-white">
                        <form id="add-category" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="input-group p-0">
                                <input type="text" name="category_name" id="category_name" class="form-control border-0" placeholder="New category..." style="border-right:none;">
                                <input type="hidden" name="request_type" value="3">
                                <input type="hidden" name="book_id" value="{{ $id }}">
                                <input type="hidden" name="category_id" id="category-id">
                                <button class="btn btn-dark" type="submit">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- List -->
                    <div class="category-list overflow-hidden" style="max-height: 280px;"></div>
                </div>
            </div>
        </div>

        <aside class="right-panel" id="rightPanel" role="dialog" aria-modal="true" aria-hidden="true">
            <div class="overlay"></div>
            <div class="right-panel-header d-flex align-items-start justify-content-between">
                <div>
                    <h4>Import Categories</h4>
                    <div class="text-muted mt-2" style="font-size:14px">Select categories you want to import from any <strong class="text-dark">Books</strong></div>
                </div>
                <button id="closeDrawer" class="close-ico" aria-label="Close">&times;</button>
            </div>

            <div class="right-panel-body">
                <div id="accordion" class="render-import-categories"></div>
            </div>

            <div class="right-panel-footer">
                <button class="d-sm-inline-block btn btn-primary-custom btn-import-categories" id="openDrawer"><i class="fas fa-download fa-sm mr-2"></i>Import Categories</button>
            </div>

        </aside>
        <!-- Transaction Table Row -->
        <div class="row rander-transactions"></div>
    </div>

    <script>
        const   openDrawer = document.getElementById('openDrawer'),
                rightPanel = document.getElementById('rightPanel'),
                closeDrawer = document.getElementById('closeDrawer'),
                dropdownMenuButton = document.getElementById('dropdownMenuButton'),
                dropdownMenuBox = document.querySelector('.dropdown-menu-box'),
                cancelFilter = document.querySelector('.cancel-filter');

        openDrawer.addEventListener('click', () => {
            rightPanel.classList.add('show')
        })

        closeDrawer.addEventListener('click', () => {
            rightPanel.classList.remove('show')
        })

        dropdownMenuButton.addEventListener('click', () => {
            dropdownMenuBox.classList.toggle('show');
        })

        cancelFilter.addEventListener('click', () => {
            dropdownMenuBox.classList.remove('show');
        })
    </script>
    <script>
        var categoryRoute = "{{ route('apps.ledger.entries.requests') }}";
        var categoryToken = "{{ csrf_token() }}";
        var bookId = "{{ $id }}";
    </script>
    <script src="{{ asset('assets/js/manage-app-ledger-entries.js') }}"></script>
@endsection