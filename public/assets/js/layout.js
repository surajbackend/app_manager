$(document).ready(function () {
    //jquery for toggle sub menus
    $('.sub-btn').click(function () {
       $(this).next('.sub-menu').slideToggle();
       $(this).find('.dropdown').toggleClass('rotate');
    });
    //jquery for expand and collapse the sidebar
    $('.menu-btn').click(function () {
       $('.side-bar').addClass('active');
       $('.menu-btn').css("visibility", "hidden");
    });
    $('.close-btn').click(function () {
       $('.side-bar').removeClass('active');
       $('.menu-btn').css("visibility", "visible");
    });


 });



//  $('.date_select').click(function () {
//     $(this).closest('li').siblings().find('button').removeClass('active');
//     $(this).addClass('active');
//  });

//  $('body').on('click', '.checkbox_sc label', function() {
//     $(this).parents('.checkbox_sc').children('.date_select_btn_sc').toggleClass('active');
//     var slotbook = $(this).attr('date-id');
//     $('.cabin_booking_slot_sc').hide();
//     $('#' + slotbook).fadeToggle();
//  });

//  $('#checkbox_office1').click(function () {
//     $(this).addClass('active')
//     if ($(this).find("input").prop('checked', false)) {
//        $(this).find("input").prop('checked', true)
//     }

//     $(this).closest('li').siblings().find('.date_select').removeClass('active');
//     $(this).find('button').addClass('active');
//  });


 const js_details = ".js-faq-details";
 const js_summary = ".js-faq-question";
 const js_content = ".js-faq-answer";

 document.addEventListener("DOMContentLoaded", () => {
    setUpAccordion();
 });


 const setUpAccordion = () => {
    const details = document.querySelectorAll(js_details);
    const RUNNING_VALUE = "running";
    const IS_OPENED_CLASS = "is-opened";

    details.forEach((element) => {
       const summary = element.querySelector(js_summary);
       const content = element.querySelector(js_content);

       summary.addEventListener("click", (event) => {
          event.preventDefault();

          if (element.dataset.animStatus === RUNNING_VALUE) {
             return;
          }

          if (element.open) {
             element.classList.toggle(IS_OPENED_CLASS);

             const closingAnim = content.animate(closingAnimKeyframes(content), animTiming);
             element.dataset.animStatus = RUNNING_VALUE;

             closingAnim.onfinish = () => {
                element.removeAttribute("open");
                element.dataset.animStatus = "";
             };
          } else {
             element.setAttribute("open", "true");

             element.classList.toggle(IS_OPENED_CLASS);

             const openingAnim = content.animate(openingAnimKeyframes(content), animTiming);
             element.dataset.animStatus = RUNNING_VALUE;

             openingAnim.onfinish = () => {
                element.dataset.animStatus = "";
             };
          }
       });
    });
 }


 const animTiming = {
    duration: 200,
    easing: "ease-out"
 };


 const closingAnimKeyframes = (content) => [
    {
       height: content.offsetHeight + 'px',
       opacity: 1,
    }, {
       height: 0,
       opacity: 0,
    }
 ];


 const openingAnimKeyframes = (content) => [
    {
       height: 0,
       opacity: 0,
    }, {
       height: content.offsetHeight + 'px',
       opacity: 1,
    }
 ];

 $(function () {
    $(".ddl-select").each(function () {
       $(this).hide();
       var $select = $(this);
       var _id = $(this).attr("id");
       var wrapper = document.createElement("div");
       wrapper.setAttribute("class", "ddl ddl_" + _id);

       var input = document.createElement("input");
       input.setAttribute("type", "text");
       input.setAttribute("class", "ddl-input");
       input.setAttribute("id", "ddl_" + _id);
       input.setAttribute("readonly", "readonly");
       input.setAttribute(
          "placeholder",
          $(this)[0].options[$(this)[0].selectedIndex].innerText
       );

       $(this).before(wrapper);
       var $ddl = $(".ddl_" + _id);
       $ddl.append(input);
       $ddl.append("<div class='ddl-options ddl-options-" + _id + "'></div>");
       var $ddl_input = $("#ddl_" + _id);
       var $ops_list = $(".ddl-options-" + _id);
       var $ops = $(this)[0].options;
       for (var i = 0; i < $ops.length; i++) {
          $ops_list.append(
             "<div data-value='" +
             $ops[i].value +
             "'>" +
             $ops[i].innerText +
             "</div>"
          );
       }

       $ddl_input.click(function () {
          $ddl.toggleClass("active");
       });
       $ddl_input.blur(function () {
          $ddl.removeClass("active");
       });
       $ops_list.find("div").click(function () {
          $select.val($(this).data("value")).trigger("change");
          $ddl_input.val($(this).text());
          $ddl.removeClass("active");
       });
    });
 });


 // Hide body scroll

 function hideScroll() {
    $('body').css('overflow-y', 'hidden');
 }

 function autoScroll() {
    $('body').css('overflow-y', 'auto');
 }

 $('.nav-sidebar_nb .with-sub').on('click', function (e) {
    e.preventDefault()

    if ($(this).hasClass('single-menu')) {

       $(this).parent().addClass('show');
       return;
    }
    $('.nav-item').removeClass('blk');
    $(this).parent().addClass('blk');

    $(this).parent().siblings().removeClass('show');
 })

 $(window).on('load', function(){
    var $this = $('.cls_tmp.nav-sub-link-act');
    if($this.hasClass('nav-sub-link-act')){
        $this.parents('.nav-item').addClass('active');
    }
});


 $("ul.nav.nav-sidebar_nb li a").click(function () {
    $(this).parent().addClass('selectedyes').siblings().removeClass('selectedyes');
 });




 $('li.nav-item').on('click', function () {
    $('li.nav-item.addeds').removeClass('testing');
 });

 $('li.nav-item.addeds').on('click', function () {
    $(this).addClass('testing');
 });



 // profile button click function







 $('body').on('click','.nav-sidebar_nb .nav-link',function(j) {
    var dropDown = $(this).closest('.nav-item').find('.nav-sub');
    $(this).closest('.nav-sidebar_nb').find('.nav-sub').not(dropDown).slideUp();
    if ($(this).parents('.nav-sidebar_nb .nav-item').hasClass('active')) {
       $(this).parents('.nav-sidebar_nb .nav-item').removeClass('active');
    } else {
       $(this).parents('.nav-sidebar_nb').children('.nav-sidebar_nb .nav-item.active').removeClass('active');
       $(this).parents('.nav-sidebar_nb .nav-item').addClass('active');
       $(".nav-item").find(".dashboard_red_circle").removeClass("dashboard_red_circle_black")
    }
    dropDown.stop(false, true).slideToggle();
    j.preventDefault();
 });

 $('body').on('click', '.choose_off_drop_contnr_sc span', function() {
    $('.choose_off_drop_contnr_sc').slideUp();
    $('.choose_off_drop_btn_sc').removeClass('active');
    var exdptext = $(this).text();
    $('.choose_off_drop_btn_sc').children('span').text(exdptext);
 });

 $('body').on('click', '.choose_off_drop_btn_sc', function(e) {
    e.stopPropagation();
    $('.choose_off_drop_contnr_sc').slideToggle();
    $(this).toggleClass('active');
 });
 $('body').on('click', function() {
    $('.choose_off_drop_btn_sc').removeClass('active');
    $('.choose_off_drop_contnr_sc').slideUp();
 });


 // --------this page----------------

//  $( function() {
//     $( "#datepicker" ).datepicker({
//        dateFormat: "dd-mm-yy",
//        duration: "fast",
//        beforeShow: function (input) {
//           $('#ui-datepicker-div').parent('.datepicker_mobile').addClass('date_show_mob');
//        },
//        onClose: function () {
//           $('#ui-datepicker-div').parent('.datepicker_mobile').removeClass('date_show_mob');
//        },
//     });
//     $('body').on('click', '#datepicker', function() {
//        $('#ui-datepicker-div').css('display', 'block');
//        $('#ui-datepicker-div').parent('.datepicker_mobile').addClass('date_show_mob');
//     });
//     $('body').on('click', '.select-back', function() {
//        $('#ui-datepicker-div').css('display', 'none');
//        $('#ui-datepicker-div').parent('.datepicker_mobile').removeClass('date_show_mob');
//     });

//     $('#ui-datepicker-div').appendTo('.ulofchoosedate_list');
//     $('#ui-datepicker-div').wrap("<div class='datepicker_mobile'></div>");
//  });


 function worktimehide() {
    if (document.getElementById('working_time_wrpr').style.display == 'none') {
       document.getElementById("feedback_desktop").style.height = "93%";
       document.getElementById("feedback_desktop").style.marginTop = "35px";
    }
 }


//  $('.side_bar').on('click', function () {

//    $('.sidebar').toggle();
//    $('body').toggleClass('side_over')
//    $('.sidebar').toggleClass('sames');
//    $('.dashboard__wrapper').toggleClass('move_right');
// });

 /* Toggle Nav Bar */

 var navBarToggleBtn =  $('.side_bar');
 var navBarSection = $('.sidebar_nb');
 var navBody = $('body');
//  navBarToggleBtn.on('click', function () {
//    alert('sdfs');
//    // navBarToggleBtn.css("position", "absolute")
//    // navBarToggleBtn.css("left", "70%")
//    // navBarSection.css("position", "absolute")

//    navBarSection.toggle("slide", { direction: "left" }, 150);
//  });

//to scroll to the sepcific active menu item in the sidebar (mobile view)
function scrollToActiveMenu() {
   var $active = $('.sidebar-body li .mainMenu_act');
   if ($active.length) {
       var listHeight = $active.innerHeight();
       var activeIndex = $active.closest('li').index();
       var initialScroll = activeIndex * listHeight;

       $('.sidebar-body').scrollTop(initialScroll);
   }
}

navBarToggleBtn.on('click', function() {
    $('.sw-nav-bar-container').show('slide', {direction: 'left'}, 600);
    $('.sw-nav-bar-container').addClass('sw-nav-bar-overlay', 1);
    $('body').addClass('body_hidden');
    scrollToActiveMenu();
 });
 var closeBtn =  $('.into');
 closeBtn.on('click', function() {
    $('.sw-nav-bar-container').removeClass('sw-nav-bar-overlay');
    $('.sw-nav-bar-container').hide('slide', {direction: 'left'}, 600);
    $('body').removeClass('body_hidden');
 });

//  $('.side_bar').on('click', function () {
//    $('.sidebar1').toggle();
//    $('body').toggleClass('side_over')
//    $('.sidebar1').toggleClass('sames');
//    $('.dashboard__wrapper').toggleClass('move_right');
// });

/* Toggle Nav Bar */


// var url = window.location;
//    $('.nav-sidebar_nb .nav-item .with-sub[href="' + url + '"]').addClass('blk');
//    $('.nav-sidebar_nb .nav-item .with-sub').filter(function() {
//    return this.href == url;
// }).addClass('blk');
// $("body").on("click",".nav-item",function(){
//    $(".nav-item").removeClass("blk")
//    $(this).addClass("blk")
// })
if ($("#working_time_wrpr").is(':visible')){
    $("#feedback_desktop").removeClass("about_highlight");
 } else {
    $("#feedback_desktop").addClass("about_highlight");
 }
 if($('.working_time_wrpr').is(':visible')){
    $('.img_medi_noraml').show();
    $('.img_medi_hide, .img_ring').hide();
    $('#feedback_desktop').css('margin-top', '0px');
 }else{
    $('.img_medi_noraml').hide();
    $('.img_medi_hide, .img_ring').show();
    $('#feedback_desktop').css('margin-top', '37px');
 }
 
//  Scroll the field into view on focus
//  document.querySelectorAll("input, textarea").forEach(el => {
//    el.addEventListener("focus", () => {
//      setTimeout(() => {
//        el.scrollIntoView({ behavior: "smooth", block: "center" });
//      }, 300);
//    });
//  });