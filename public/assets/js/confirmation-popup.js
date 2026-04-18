$(function(){   
   $(".timesheet-alert-content").css("text-align", "center");
});

$('.popup-close').click(function(){
   $('#comPopup').hide();
});

function timesheetPreConfirm(d){

      if(d.type !== 'alert2' && d.type !== 'alert3'){
            $('.timesheet-alert-content').html(d.text);
            $('#comPopup').show();
      }
      
      if(d.type === 'confirm'){  
            $('.yesclikBtn').html(''); 
            $('.yesclikBtn').html('yes');
            $('.comPopupTitle').hide();
            $('.timesheet-button').show();
            $('.popuClsIcon').hide();
            // Remove previously assigned click event handlers
            $('.yesclikBtn').off('click');
            $('.noclikBtn').off('click');

            $('.yesclikBtn').click(function(){
                  d.callback(true);
                  $('#comPopup').hide();
            });
            $('.noclikBtn').click(function(){
                  $('#comPopup').hide();
                  $('.status').removeClass('disabled');
            });
            return true;
      }

      if(d.type === 'success'){ 
            $('.yesclikBtn').html(''); 
            $('.yesclikBtn').html('ok');
            $('.noclikBtn').hide();
            // $('.comPopupTitle').html(d.title);
            $('.comPopupTitle').show(); 
            $('.yesclikBtn').click(function(){
                  d.callback(true);
                  $('#comPopup').hide();
            });
            return true;
      }
      
      if(d.type === 'alert'){
            $('.yesclikBtn').html(''); 
            $('.yesclikBtn').html('ok');
            // $('.comPopupTitle').html(d.title);
            $('.comPopupTitle').show();         
            $('.timesheet-button').hide();
            $('.popuClsIcon').show();
            return true;
      }

      if(d.type === 'alert3'){
            d.callback(true);
      }

      if(d.type === 'alert2' || d.type === 'alert3'){
            switch (d.message_type) {
                  case 'success':
                        toastr.success(d.text)            
                        break;
                  case 'error':
                        toastr.error(d.text)            
                        break;
                  case 'info':
                        toastr.info(d.text)            
                        break;
                  default:
                        toastr.warning(d.text)
                        break;
            }
            let timeout = d.time ? d.time : 1000;
            setTimeout(() => {
                  toastr.clear()
            },timeout);
            
      }

      

      
}

