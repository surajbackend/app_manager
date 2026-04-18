$(document).ready(function () {

    function clearTransactionForm() {
        let form = $("#add-transaction");

        form.find("input:not([type='hidden'])").val("");
        form.find("textarea").val("");
        form.find("select").prop("selectedIndex", 0);

        form.find("input[type='radio']").prop("checked", false);
        $("#option1").prop("checked", true);

        form.find(".btn-group-toggle .btn").removeClass("active");
        form.find(".btn-group-toggle .btn:first").addClass("active");
        form.find("#transaction-id").val("");
        $('#option1').val('in');
        $('#option2').val('out');
        $('#inputDate').val(new Date().toISOString().split('T')[0]);
    }

    function loadOptionsHtml() {
        $.post(categoryRoute, {
            request_type: 2,
            _token: categoryToken,
            book_id: bookId
        }, function (response) {

            if (response?.status === 1) {

                let optionsHtml = '<option value="">Choose...</option>';
                response.data.forEach(category => {
                    optionsHtml += `
                        <option value="${category._id}">${category.name}</option>
                    `;                    
                });

                $('#inputCategory').html(optionsHtml);
                $('.active-category').html(response.data.length);            
            }

        }).fail((xhr, status, error) => {
            console.error("Error loading options:", error);
        });
    }

    function loadListHtml(page = 1) {
        $.post(categoryRoute, {
            request_type: 2,
            _token: categoryToken,
            book_id: bookId,
            page: page
        }, function (response) {

            if (response?.status === 1) {

                let listHtml = "";
                const categories = response.data || [];
                const pagination = response.pagination || null;

                if (categories.length === 0) {
                    listHtml = `
                        <div class="text-center text-muted py-3">
                            No categories found.
                        </div>
                    `;
                    $(".category-list").html(listHtml);
                    return;
                }

                // Build category list
                categories.forEach(category => {
                    listHtml += `
                        <div class="category-item">
                            <span class="text-dark font-weight-bold">${category.name}</span>
                            <div>
                                <button class="action-btn text-info edit-category" data-id="${category._id}" data-name="${category.name}">
                                    <i class="fas fa-pen fa-xs"></i>
                                </button>
                                <button class="action-btn text-danger delete-category" data-id="${category._id}">
                                    <i class="fas fa-trash fa-xs"></i>
                                </button>
                            </div>
                        </div>
                    `;
                });

                // Append Pagination HTML (if any)
                if (pagination) {
                    listHtml += generatePaginationHtml(pagination);
                }

                // Render to DOM
                $(".category-list").html(listHtml);
            }

        }).fail((xhr, status, error) => {
            console.error("Error loading list:", error);
        });
    }


    function generatePaginationHtml(pagination) {

        let html = `
            <nav aria-label="Page navigation">
                <ul class="pagination">
        `;

        // Previous
        html += `
            <li class="page-item ${pagination.page === 1 ? "disabled" : ""}">
                <a class="page-link pagination-btn" data-page="${pagination.page - 1}">Previous</a>
            </li>
        `;

        // Page numbers
        for (let i = 1; i <= pagination.totalPages; i++) {
            html += `
                <li class="page-item ${i === pagination.page ? "active" : ""}">
                    <a class="page-link pagination-btn" data-page="${i}">${i}</a>
                </li>
            `;
        }

        // Next
        html += `
            <li class="page-item ${pagination.page === pagination.totalPages ? "disabled" : ""}">
                <a class="page-link pagination-btn" data-page="${pagination.page + 1}">Next</a>
            </li>
        `;

        html += `
                </ul>
            </nav>
        `;

        return html;
    }

    function getCategory(page = 1) {
        loadOptionsHtml();
        loadListHtml(page);
    }

    $(document).on("click", ".pagination-btn", function () {
        const page = $(this).data("page");
        if (page && page > 0) {
            localStorage.setItem("category_page", page);
            localStorage.setItem("book_id", bookId);
            loadListHtml(page);
        }
    });

    var transactionForm = $("#add-transaction");
    transactionForm.validate({
        ignore: "input[type=hidden]",
        rules: {
            date: { required: true },
            amount: { required: true, number: true, min: 1 },
            category_id: { required: true },
            remarks: { required: true }
        },

        messages: {
            date: { required: "Please select a date" },
            amount: {
                required: "Please enter amount",
                number: "Enter valid number",
                min: "Amount must be greater than 0"
            },
            category_id: { required: "Please select a category" },
            remarks: { required: "Remarks cannot be empty" }
        },

        highlight: function (element) {
            $(element).closest(".form-group").addClass("has-error");
        },

        unhighlight: function (element) {
            $(element).closest(".form-group").removeClass("has-error");
        },

        errorPlacement: function (error, element) {
            error.addClass("text-danger small d-block mt-1");

            if (element.attr("type") === "radio") {
                error.insertAfter(element.closest(".btn-group-toggle"));
                return;
            }

            if (element.closest(".input-group").length) {
                error.insertAfter(element.closest(".input-group"));
                return;
            }

            error.insertAfter(element);
        }
    });

    transactionForm.on('submit', function (e) {
        e.preventDefault();
        if(transactionForm.valid() === true){
            $.post(categoryRoute, $(this).serialize(), function (response) {
            if (response && response.status == 1) {
                randerTransactions((localStorage.getItem("book_id") == bookId) ? localStorage.getItem("transactions_page") : 1);
                getCategory();
                clearTransactionForm();
                toastr.success(response.message);
            }
            }).fail(function (xhr, status, error) {
                console.error('Form submission failed:', error);
                toastr.error('Form submission failed.');
            });
        }        
    });

    $('.clear-btn').on('click', function () {
        clearTransactionForm();
    });

    var categoryForm = $("#add-category");
    categoryForm.validate({
        ignore: "input[type=hidden]",

        rules: {
            category_name: {
                required: true,
                minlength: 2
            }
        },

        messages: {
            category_name: {
                required: "Please enter a category name",
                minlength: "Category must be at least 2 characters"
            }
        },

        highlight: function (element) {
            $(element).closest(".form-group").addClass("has-error");
        },

        unhighlight: function (element) {
            $(element).closest(".form-group").removeClass("has-error");
        },

        errorPlacement: function (error, element) {
            error.addClass("text-danger small d-block mt-1");

            if (element.closest(".input-group").length) {
                error.insertAfter(element.closest(".input-group"));
                return;
            }

            error.insertAfter(element);
        }
    });

    categoryForm.on('submit', function (e) {
        e.preventDefault();
        if(categoryForm.valid() === true){  
            $.post(categoryRoute, $(this).serialize(), function (response) {
                if (response && response.status == 1) {
                    categoryReset();
                    getCategory();
                    toastr.success(response.message);
                    randerTransactions();
                }else{
                    toastr.error(response.message);
                }
            }).fail(function (xhr, status, error) {
                console.error('Form submission failed:', error);
                toastr.error('Form submission failed.');
            });
        }
    });

    $(document).on('click', '.delete-category', function () {
        const categoryId = $(this).data('id');

        function categoryDelete() {
            try {
                $.post(categoryRoute, {
                    request_type: 4,
                    category_id: categoryId,
                    book_id: bookId,
                    _token: categoryToken
                }, function (response) {
                    if (response.status === 1) {
                        getCategory();
                        const savedTransactionsPage = (localStorage.getItem("book_id") == bookId) ? localStorage.getItem("transactions_page") : 1;
                        randerTransactions(savedTransactionsPage); 
                        toastr.success(response.message);
                    } else {
                        toastr.error(response.message);
                    }
                }).fail(function (xhr, status, error) {
                    console.error('Category deletion failed:', error);
                    toastr.error('Category deletion failed.');
                });
            } catch (error) {
                console.error('Error during category deletion:', error);
                toastr.error('An unexpected error occurred.');
            }
        }

        const object = {
            text: "Are you sure you want to delete this category?",
            type: 'confirm',
            callback: categoryDelete,
            time: 2000
        };

        timesheetPreConfirm(object);
    });

    function categoryReset() {
        $('#category-id').val('');
        $('#category_name').val('');
    }

    $(document).on('click', '.edit-category', function () {
        const categoryId = $(this).data('id');
        const categoryName = $(this).data('name');
        $('#category-id').val(categoryId);
        $('#category_name').val(categoryName);
    });

    function loadBookDetails() {
        let cacheKey = "import_categories_html_" + bookId;
        let cachedHtml = localStorage.getItem(cacheKey);

        if (cachedHtml) {            
            $('.render-import-categories').html(cachedHtml);
            return;
        }else{
            localStorage.removeItem(cacheKey);
        }

        $.post(categoryRoute, {
            request_type: 7,
            book_id: bookId,
            _token: categoryToken
        }, function (html) {
            localStorage.setItem(cacheKey, html);
            $('.render-import-categories').html(html);
        }).fail((xhr, status, error) => {
            console.error("Error loading options:", error);
        });
    }


    function randerTransactions(page = 1, category_id = '') {
        $.post(categoryRoute, { book_id: bookId, request_type: 5, page: page, _token: categoryToken, category_id:category_id }, function (response) {
            $('.rander-transactions').html(response);
            loadOverallTotals();
            loadOptionsHtml();
        });
    }

    $(document).on("click", ".transactions-pagination-btn", function () {
        const page = $(this).data("page");
        if (page && page > 0) {
            localStorage.setItem("transactions_page", page);
            localStorage.setItem("book_id", bookId);
            randerTransactions(page);
        }
    });

    $(document).on('click', '.delete-transaction', function () {
        const transactionId = $(this).data('id');

        function transactionDelete() {
            try {
                $.post(categoryRoute, {
                    request_type: 6,
                    transaction_id: transactionId,
                    book_id: bookId,
                    _token: categoryToken
                }, function (response) {
                    if (response.status === 1) {
                        randerTransactions(savedTransactionsPage);
                        toastr.success(response.message);
                    } else {
                        toastr.error(response.message);
                    }
                }).fail(function (xhr, status, error) {
                    console.error('Transaction deletion failed:', error);
                    toastr.error('Transaction deletion failed.');
                });
            } catch (error) {
                console.error('Error during transaction deletion:', error);
                toastr.error('An unexpected error occurred.');
            }
        }

        const object = {
            text: "Are you sure you want to delete this category?",
            type: 'confirm',
            callback: transactionDelete,
            time: 2000
        };

        timesheetPreConfirm(object);
    });

    $(document).on('click', '.edit-transaction', function () {
        $('.expense-ledger-card').addClass('active');
        let info = $(this).data('info');
        if (!info) return;

        if (info.type === 'in') {
            $("#option1").prop("checked", true).closest(".transaction-type").addClass('active')
            $("#option2").prop("checked", false).closest(".transaction-type").removeClass('active')
        } else {
            $("#option2").prop("checked", true).closest(".transaction-type").addClass('active')
            $("#option1").prop("checked", false).closest(".transaction-type").removeClass('active')
        }

        let safeDate = info.date ? (info.date.includes("T") ? info.date.split("T")[0] : info.date) : "";

        $("#inputDate").val(safeDate);
        $("#inputAmount").val(info.amount || "");
        $("#inputCategory").val(info?.category_id?._id || "").change();
        $("#inputRemarks").val(info.remarks || "");
        $("#transaction-id").val(info._id || "");
    });

    $(document).on('click', '.transaction-type', function () {
        $(this).siblings().removeClass('active');
        $(this).addClass('active');
        $(this).find("input[type='radio']").prop("checked", true);
    });

    $(document).on('click', '.filter-category', function () {
        let categoryId = $(this).data('value');
        randerTransactions(1, categoryId);
    });

    $(document).on('click', '.btn-import-categories', function (e) {
        e.preventDefault();

        let selected = $("input[name='import_category[]']:checked")
            .map(function () {
                return $(this).val();
            }).get();

        if (selected.length === 0) {
            toastr.error("Please select at least one category");
            return;
        }

        $.post(categoryRoute, {
            request_type: 8,
            categories: selected,
            book_id: bookId,
            _token: categoryToken
        }, function (response) {

            if (response && response.status == 1) {
                getCategory();
                toastr.success(response.message);
            } else {
                toastr.error(response.message || "Something went wrong");
            }

        }).fail(function (xhr, status, error) {
            console.error("Form submission failed:", error);
            toastr.error("Form submission failed.");
        });
    });

    $(document).on('click', '.drawer-import-categories', function (e) {
        e.preventDefault();
        loadBookDetails();
    }); 

    const savedCategoryPage = (localStorage.getItem("book_id") == bookId) ? localStorage.getItem("category_page") : 1;
    getCategory(savedCategoryPage);

    const savedTransactionsPage = (localStorage.getItem("book_id") == bookId) ? localStorage.getItem("transactions_page") : 1;
    randerTransactions(savedTransactionsPage); 

});