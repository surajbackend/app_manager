$('.conditionTabs').on('click', function() {
    $('.conditionTabs').removeClass('conditionTabs_act');
    $(this).addClass('conditionTabs_act');
    var dataAttr = $(this).data('cont');
    $('.cont').removeClass('cont_act');
    $('.cont[data-cont="' + dataAttr + '"]').addClass('cont_act');
});

$('.privacyMore').click(function(){
    $('.moreIcon').toggle();
    $('.clseBtn, .listOfContMob').toggle();
    $('body').toggleClass('noScroll');
});
$('.listOfContMob li').click(function(){
    $('body').removeClass('noScroll');
    $('.moreIcon').show();
    $('.clseBtn, .listOfContMob').hide();
})