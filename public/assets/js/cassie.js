$(function(){
  'use strict'

  feather.replace();

  // const psSidebarBody = new PerfectScrollbar('#sw-layout-nav-bar', {
  //   suppressScrollX: true
  // });

  $('.nav-sidebar .with-sub').on('click', function(e){
    e.preventDefault()

    // $(this).parent().toggleClass('show');
    // $(this).parent().siblings().removeClass('show');
    var dropDown = $(this).closest('.nav-item').find('.nav-sub');
    $(this).closest('.nav-sidebar').find('.nav-sub').not(dropDown).slideUp();
    if ($(this).parents('.nav-sidebar .nav-item').hasClass('active')) {
       $(this).parents('.nav-sidebar .nav-item').removeClass('active');
    } else {
       $(this).parents('.nav-sidebar').children('.nav-sidebar .nav-item.active').removeClass('active');
       $(this).parents('.nav-sidebar .nav-item').addClass('active');
    }
    dropDown.stop(false, true).slideToggle();
    j.preventDefault();

    // psSidebarBody.update();
  })

  $('.burger-menu:first-child').on('click', function(e){
    e.preventDefault();
    $('body').toggleClass('toggle-sidebar');
  })

  $('.header-search .form-control').on('focusin', function(e){
    $(this).parent().addClass('active');
  })

  $('.header-search .form-control').on('focusout', function(e){
    $(this).parent().removeClass('active');
  })

  $(window).scroll(function() {
    if(!$('#themeSkin').length) {
      var scroll = $(window).scrollTop();

      if (scroll >= 100) {
        $('.content-right-components').addClass('scroll-top');
      } else {
        $('.content-right-components').removeClass('scroll-top');
      }
    }
  });

  // set theme skin if it has been set
  var hasSkin = Cookies.get('theme-skin');
  if(hasSkin) {
    $('head').append('<link id="themeSkin" rel="stylesheet" href="../assets/css/skin.'+hasSkin+'.css">');

    $('.card-theme').each(function(){
      var name = $(this).attr('data-title');
      if(name === hasSkin) {
        $(this).addClass('theme-selected');
      } else {
        $(this).removeClass('theme-selected');
      }
    })
  }
// Filter Toggle Event
  $('#toggleswitch').on('click', function(e){
    $('.search_bar').toggleClass('active-mode');
  });

  $('#overlay').modal('show');

  // setTimeout(function() {
  //     $('#overlay').modal('hide');
  // }, 5000);
})

// star rating start here

// star rating end here