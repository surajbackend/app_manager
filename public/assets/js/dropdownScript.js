$('body').on('click', '.listDropDown', function(e){
    e.stopPropagation();
    $(this).closest('.detailDropDown').find('.detailDropDown_ul').toggle();
    $(this).closest('.detailDropDown').find('.borderArrow').toggleClass('borderArrow_act');

  });
  $(document).on('click', function(e) {
    if (!$(e.target).closest('.detailDropDown').length) {
        $('.detailDropDown_ul').hide();
        $('.borderArrow').removeClass('borderArrow_act');
    }
  });
  $('body').on('click', '.detailDropDown_ul li', function(){
    $(this).closest('.detailDropDown').find('.listDropDown').css('color', '#000')
    var selectedOption = $(this).text();
    $(this).closest('.detailDropDown').find('.listDropDown').text(selectedOption);
    $(this).closest('.detailDropDown_ul').toggle();
    $(this).closest('.detailDropDown').find('.borderArrow').hide();
  });


// Date picker
  // var mindate = new Date();
  //   mindate.setDate(mindate.getDate() - 8);
  //   var maxdate = new Date();
  //   maxdate.setDate(maxdate.getDate() - 1);
  //   $('.datePickercus').datepicker({
  //       language: 'en',
  //       range: false,
  //       autoClose: true,
  //   });