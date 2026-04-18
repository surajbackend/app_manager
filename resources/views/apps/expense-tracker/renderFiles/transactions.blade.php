<div class="col-12">
    <div class="categories-card p-0">
        <div class="card-header py-3 bg-white border-bottom-0 rounded-pill">

            <div class="d-flex flex-row align-items-center justify-content-between">
                <h5 class="m-0 font-weight-bold">Recent Transactions</h5>

                <div class="d-xl-flex d-none align-items-center inline-summary-stat">
                    <div class="income d-flex align-items-center">
                        <h6 class="text-success font-weight-bold mb-0 mr-1">Income :</h6>
                        <span class="text-success">₹ {{ $data['totals']['totalIncome'] ?? 0 }}</span>
                    </div>

                    <div class="expense d-flex align-items-center">
                        <h6 class="text-danger font-weight-bold mb-0 mr-1">Expense :</h6>
                        <span class="text-danger">₹ {{ $data['totals']['totalExpense'] ?? 0 }}</span>
                    </div>

                    <div class="balance d-flex align-items-center">
                        <h6 class="text-primary font-weight-bold mb-0 mr-1">Balance :</h6>
                        <span class="text-primary">₹ {{ $data['totals']['netBalance'] ?? 0 }}</span>
                    </div>
                </div>

                <div class="dropdown no-arrow">
                    <button class="btn btn-sm btn-outline-dark dropdown-toggle" type="button" data-toggle="dropdown">
                        Filter
                    </button>
                    <div class="dropdown-menu dropdown-menu-right shadow-none table-filter" style="border: 1px solid #ddd;">
                        <a class="dropdown-item filter-category" href="javascript:void(0);">All</a>
                        @foreach($categories['data'] as $category)
                        <a class="dropdown-item filter-category" href="javascript:void(0);" data-value="{{$category['_id']}}">{{$category['name']}}</a>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="d-xl-none d-flex align-items-center justify-content-center flex-wrap inline-summary-stat mt-3">
                <div class="income d-flex align-items-center">
                    <h6 class="text-success font-weight-bold mb-0 mr-1">Income :</h6>
                    <span class="text-success">₹ {{ $data['totals']['totalIncome'] ?? 0 }}</span>
                </div>

                <div class="expense d-flex align-items-center">
                    <h6 class="text-danger font-weight-bold mb-0 mr-1">Expense :</h6>
                    <span class="text-danger">₹ {{ $data['totals']['totalExpense'] ?? 0 }}</span>
                </div>

                <div class="balance d-flex align-items-center">
                    <h6 class="text-primary font-weight-bold mb-0 mr-1">Balance :</h6>
                    <span class="text-primary">₹ {{ $data['totals']['netBalance'] ?? 0 }}</span>
                </div>
            </div>

        </div>



        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="pl-4">Date</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Category</th>
                        <th>Remarks</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($data['data'] as $transaction)
                    <tr>
                        <td class="pl-4 text-muted">{{ _d($transaction['date'] ?? '') }}</td>

                        @if(($transaction['type'] ?? '') === 'in')
                        <td><span class="transactions-badge income">Income</span></td>
                        <td class="font-weight-bold text-success">₹ {{ $transaction['amount'] ?? 0 }}</td>
                        @else
                        <td><span class="transactions-badge expense">Expense</span></td>
                        <td class="font-weight-bold text-danger">₹ {{ $transaction['amount'] ?? 0 }}</td>
                        @endif

                        <td>{{ $transaction['category_id']['name'] ?? '-' }}</td>
                        <td class="remarks text-muted" title="{{ $transaction['remarks'] ?? '-' }}">{{ \Illuminate\Support\Str::limit($transaction['remarks'], 60) }}</td>

                        <td class="text-center">
                            <button class="action-btn text-info edit-transaction"
                                data-info="{{ json_encode($transaction) }}">
                                <i class="fas fa-pen"></i>
                            </button>

                            <button class="action-btn text-danger delete-transaction"
                                data-id="{{ $transaction['_id'] }}">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-3">No transactions found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    @if(isset($data['pagination']))
    @php
    $p = $data['pagination'];
    $current = $p['page'] ?? 1;
    $totalPages = $p['totalPages'] ?? 1;
    @endphp

    <nav aria-label="Page navigation" class="mt-3">
        <ul class="pagination">

            {{-- Previous --}}
            <li class="page-item {{ $current == 1 ? 'disabled' : '' }}">
                <a class="page-link transactions-pagination-btn"
                    href="#"
                    data-page="{{ $current > 1 ? $current - 1 : '' }}">
                    Previous
                </a>
            </li>

            {{-- Page Numbers --}}
            @for($i = 1; $i <= $totalPages; $i++)
                <li class="page-item {{ $current == $i ? 'active' : '' }}">
                <a class="page-link transactions-pagination-btn"
                    href="#"
                    data-page="{{ $i }}">
                    {{ $i }}
                </a>
                </li>
                @endfor

                {{-- Next --}}
                <li class="page-item {{ $current == $totalPages ? 'disabled' : '' }}">
                    <a class="page-link transactions-pagination-btn"
                        href="#"
                        data-page="{{ $current < $totalPages ? $current + 1 : '' }}">
                        Next
                    </a>
                </li>

        </ul>
    </nav>
    @endif
</div>
<script>
    function loadOverallTotals() {
        $('.OverallTotalIncome').text('₹ ' + "{{ $data['overallTotals']['overallIncome'] ?? 0 }}");
        $('.OverallTotalExpenses').text('₹ ' + "{{ $data['overallTotals']['overallExpense'] ?? 0 }}");
        $('.OverallNetBalance').text('₹ ' + "{{ $data['overallTotals']['overallNetBalance'] ?? 0 }}");
    }
</script>