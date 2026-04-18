document.addEventListener("DOMContentLoaded", function () {
    const tooltips = document.querySelectorAll('.multi_sts_tooltip');

    function updateTooltips() {
        tooltips.forEach(function (tooltip) {
            const singleLine = tooltip.querySelector('.single_line');
            const tooltipText = tooltip.querySelector('.sts_tooltiptext');

            if (singleLine.scrollHeight > singleLine.clientHeight) {
                tooltipText.style.display = 'block';
            } else {
                tooltipText.style.display = 'none';
            }
        });
    }

    // Run tooltip check on page load
    updateTooltips();

    // Run tooltip check on window resize
    window.addEventListener('resize', updateTooltips);


    $('.individualPass').show()
    $('.visitorOption_tab button').click(function(){
      $('.visitorOption_tab button').removeClass('visitor_active')
      $(this).addClass('visitor_active')
      if($('.individualPass_tab').hasClass('visitor_active')){
        $('.individualPass').show()
        $('.groupPass').hide()
      }else if($('.groupPass_tab').hasClass('visitor_active')){
        $('.individualPass').hide()
        $('.groupPass').show()
      }
    })
    $(document).click(function(){
        $('.moreUserList').hide();
        $('.passMoreAction').hide();
    })
    $('.actionIcon').click(function(e){
        e.stopPropagation()
        $('.passMoreAction').hide();
        $(this).closest('.actionBtnSec').find('.passMoreAction').show()
    });
    $('.moreUserCircle').click(function(e){
        e.stopPropagation()
        $('.moreUserList').hide();
        $(this).closest('.gropEmp').find('.moreUserList').show();
    });
    $('.individual_view').click(function(){
        $('.passForIndividual').show()
    });
    $('.deleteVisitor').click(function(){
        $('.passDelePopup').show()
    })
    $('.popupClsBtn').click(function(){
        $('.passDelePopup, .passForGroup, .passForIndividual').hide();
    });
    $('.groupView').click(function(){
        $('.passForGroup').show()
    });

    $('.individualView').click(function(){
        $('.passForIndividual').show()
    });
});