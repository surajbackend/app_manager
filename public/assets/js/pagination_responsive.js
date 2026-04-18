function updatePagination() {
    $(".pagination").removeClass("justify-content-center");

    if (!$(".pagination").length) {
        return;
    }
    
    var paginationItems = $(".pagination .page-item");
    var totalPages = paginationItems.length - 2;
    var maxVisiblePages = 7;

    // Reset
    paginationItems.css("display", "inline-block");
    $(".pagination .dots").remove();

    var windowWidth = $(window).width();
    if (windowWidth < 430 && totalPages > maxVisiblePages) {
        $(".pagination").addClass("justify-content-center");
        var activeIndex = paginationItems.filter(".active").index();
        var start = 1;
        var end = totalPages;

        // Always show first and last page
        paginationItems.each(function (index) {
            if (index === 0 || index === paginationItems.length - 1) {
                $(this).show(); // prev & next arrows
            } else if (index === 1 || index === paginationItems.length - 2) {
                $(this).show(); // first & last page
            } else {
                $(this).hide();
            }
        });

        if (activeIndex <= 3) {
            // Active page near start
            paginationItems.slice(1, 5).show(); // show pages 1 to 4
            var ellipsis = $(
                '<li class="page-item disabled dots"><span class="page-link">...</span></li>'
            );
            paginationItems.eq(paginationItems.length - 2).before(ellipsis);
        } else if (activeIndex >= totalPages - 1) {
            // Active page near end
            var ellipsis = $(
                '<li class="page-item disabled dots"><span class="page-link">...</span></li>'
            );
            paginationItems.eq(2).after(ellipsis);
            paginationItems.slice(totalPages - 3, totalPages + 1).show(); // show last 3 pages
        } else {
            // Active page in middle
            var ellipsis1 = $(
                '<li class="page-item disabled dots"><span class="page-link">...</span></li>'
            );
            var ellipsis2 = $(
                '<li class="page-item disabled dots"><span class="page-link">...</span></li>'
            );

            paginationItems.eq(2).after(ellipsis1);
            paginationItems.eq(paginationItems.length - 2).before(ellipsis2);

            paginationItems.eq(activeIndex - 1).show();
            paginationItems.eq(activeIndex).show();
            paginationItems.eq(activeIndex + 1).show();
        }
    }
}

updatePagination();

$(window).resize(function () {
    updatePagination();
});
