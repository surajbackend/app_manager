@extends('layouts.app')
@section('content')
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/css/todo.css') }}">

<style>
    .hidden {
        display: none;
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

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="content-title">My Expense Books</h4>
            <button class="btn btn-dark mb-4 btnAnimate" id="create_book" data-mode="create"><i class="fas fa-plus mr-1"></i> Create Book</button>
        </div>

    </div>

</div>

<div class="main-content">
    <div class="row">
        <div class="col-12" id="booksListContainer">
            {{-- Books will be loaded here via AJAX --}}
        </div>
    </div>
</div>

<div id="addModal" class="add-details-modal hidden" data-url="{{ route('apps.ledger.book.index') }}">
    <div class="add-details-modal-content">
        <h3 id="habitModalTitle">Add New Books</h3>

        <input type="hidden" id="book_id" value="">
        <input type="text" id="titleName" class="mb-0" placeholder="Book Name" autocomplete="off">
        <span id="titleNameError" class="text-danger mt-1 mb-2"></span>

        <input type="text" id="description" class="mb-0" placeholder="Description" autocomplete="off">
        <span id="descriptionError" class="text-danger mt-1 mb-2"></span>

        <div class="modal-actions d-flex justify-content-end">
            <button id="cancelAddHabitBtn" class="btn-cancel btnAnimate btnAnimate-transperent mr-2">Cancel</button>
            <button id="saveHabitBtn" class="btn-save-habit btnAnimate" data-mode="create">Save</button>
        </div>
    </div>
</div>


<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $('#titleName').on('input', function() {
        $('#titleName').text('');
    });

    $('#description').on('input', function() {
        $('#descriptionError').text('');
    });

    $(document).on('click', '#create_book, .btn-edit', function() {
        const isEdit = $(this).hasClass('btn-edit');

        if (isEdit) {
            $('#habitModalTitle').text('Edit Book');
            $('#book_id').val($(this).data('id'));
            $('#titleName').val($(this).data('title'));
            $('#description').val($(this).data('description'));
            $('#saveHabitBtn').data('mode', 'edit');
        } else {
            $('#habitModalTitle').text('Add New Book');
            $('#book_id').val('');
            $('#titleName').val('');
            $('#description').val('');
            $('#saveHabitBtn').data('mode', 'create');
        }

        $('#addModal').removeClass('hidden');
    });


    $('#cancelAddHabitBtn').on('click', function() {
        $('#addModal').addClass('hidden');
    });


    $('#saveHabitBtn').on('click', function() {
        let mode = $(this).data('mode');
        let url = $('#addModal').data('url');
        let title = $('#titleName').val().trim();
        let description = $('#description').val().trim();
        let id = $('#book_id').val();

        $('#titleNameError').text('');
        $('#descriptionError').text('');

        if (!title && !description) {
            $('#titleNameError').text('Book name is required');
            $('#descriptionError').text('Description is required');
            return;
        }

        if (!title) {
            $('#titleNameError').text('Book name is required');
            return;
        }

        if (!description) {
            $('#descriptionError').text('Description is required');
            return;
        }

        let data = {
            title,
            description,
            type: mode === 'create' ? 2 : 3,
            id: id,
            _token: $('meta[name="csrf-token"]').attr('content')
        };

        $.ajax({
            url: url,
            type: 'GET',
            data: data,
            success: function(res) {
                if (res.status == 1) {
                    $('#addModal').addClass('hidden');
                    loadBooksPage(1);
                    toastr.success(res.message ?? 'Saved');
                } else {
                    toastr.error(res.message ?? 'Error');
                }
            },
            error: function() {
                toastr.error('Request failed');
            }
        });
    });


    $(document).on('click', '.btn-delete', function() {
        const id = $(this).data('id');

        function deleteAjax() {
            $.ajax({
                url: $('#addModal').data('url'),
                type: 'GET',
                data: {
                    type: 4,
                    id: id,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(res) {
                    if (res.status == 1) {
                        loadBooksPage(1);
                        toastr.success(res.message ?? 'Deleted');
                    } else {
                        toastr.error(res.message ?? 'Error');
                    }
                },
                error: function() {
                    toastr.error('Request failed');
                }
            });
        }

        let object = {
            text: "Are you sure, you want to delete it?",
            callback: deleteAjax,
            type: 'confirm',
        }
        timesheetPreConfirm(object);
    });

    function loadBooksPage(page = 1) {
        const url = $('#addModal').data('url') + '?page=' + page + '&type=1';
        $.ajax({
            url: url,
            type: 'GET',
            success: function(res) {
                $('#booksListContainer').html(res);

            },
            error: function() {
                toastr.error('Request failed');
            }
        });
    }

    var page = "{{ request()->get('page', 1) }}";
    loadBooksPage(page);

    function renderPagination(current, last) {

        let pagHtml = '<ul class="pagination pagination-sm">';

        if (current > 1) {
            pagHtml += `
        <li class="page-item">
            <a href="javascript:void(0)" class="page-link" onclick="loadBooksPage(${current - 1})">Prev</a>
        </li>`;
        }

        for (let i = 1; i <= last; i++) {
            pagHtml += `
        <li class="page-item ${i === current ? 'active' : ''}">
            <a href="javascript:void(0)" class="page-link" onclick="loadBooksPage(${i})">${i}</a>
        </li>`;
        }

        if (current < last) {
            pagHtml += `
        <li class="page-item">
            <a href="javascript:void(0)" class="page-link" onclick="loadBooksPage(${current + 1})">Next</a>
        </li>`;
        }

        pagHtml += '</ul>';

        $('#paginationLinks').html(pagHtml);
    }
</script>
@endsection