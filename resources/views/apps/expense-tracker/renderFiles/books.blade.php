@if(!empty($data['data']))
<div class="row">
    @foreach ($data['data'] as $book)
        <div class="col-md-6 col-xl-3 mb-4 book-card-row" data-id="{{ $book['_id'] }}">
            <div class="card book-card">
                <div class="card-body">

                    <h5 class="card-title-book mb-1">{{ $book['title'] }}</h5>
                    <p class="card-text-description">{{ $book['description'] }}</p>

                    <hr class="my-2">

                    <div class="d-flex justify-content-end btn-action-group">

                        <a href="{{ route('apps.ledger.entries.list', $book['_id']) }}">
                            <button class="btn btn-open">
                                <i class="fas fa-folder-open"></i> Open
                            </button>
                        </a>

                        <button class="btn btn-edit"
                                data-id="{{ $book['_id'] }}"
                                data-title="{{ $book['title'] }}"
                                data-description="{{ $book['description'] }}">
                            <i class="fas fa-edit"></i> Edit
                        </button>

                        <button class="btn btn-delete"
                                data-id="{{ $book['_id'] }}">
                            <i class="fas fa-trash-alt"></i> Delete
                        </button>

                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>


<!-- Pagination Area -->
@if(isset($data['pagination']))
    <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
        @php
            $p = $data['pagination'];
            $current = $p['page'];
            $totalPages = $p['totalPages'];
        @endphp

        <nav aria-label="Book Pagination">
            <ul class="pagination pagination-sm mb-0" id="booksPagination">

                {{-- Previous --}}
                <li class="page-item {{ $current == 1 ? 'disabled' : '' }}">
                    <a class="page-link" href="?page={{ $current - 1 }}">Prev</a>
                </li>

                {{-- Page Numbers --}}
                @for($i = 1; $i <= $totalPages; $i++)
                    <li class="page-item {{ $current == $i ? 'active' : '' }}">
                        <a class="page-link" href="?page={{ $i }}">{{ $i }}</a>
                    </li>
                @endfor

                {{-- Next --}}
                <li class="page-item {{ $current == $totalPages ? 'disabled' : '' }}">
                    <a class="page-link" href="?page={{ $current + 1 }}">Next</a>
                </li>

            </ul>
        </nav>

        <small class="text-muted">
            Showing page {{ $current }} of {{ $totalPages }}
        </small>

    </div>
@endif
@else
    <div class="col-12">
        <div class="no-data-box">
            <i class="fas fa-folder-open"></i>
            <h4>Your Ledger is Empty</h4>
            <p>There are no expense books available in your account. Click the button below to create your first ledger and start tracking your financial data.</p>
            <!-- <button class="btn btn-dark mb-4 btnAnimate mt-3" id="create_book" data-mode="create"><i class="fas fa-plus mr-1"></i> Create Book</button> -->
        </div>
    </div>

@endif