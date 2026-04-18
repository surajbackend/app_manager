<link rel="stylesheet" href="{{asset('assets/css//loginTime/logintimeSec.css')}}?v={{ CSS_VERSION }}">
<link rel="stylesheet" href="{{asset('assets/css/jquery-ui.css')}}">
<script src="{{asset('assets/js/jquery.min.js')}}"></script>
<script src="{{asset('assets/js/jquery-ui.js')}}"></script>
<style>

  #salary_b{
    background: rgba(0,0,0,.5);
  }
</style>
@php 
    $salaryslip_count = salaryslipCount(Auth::user()->doj_date); 
@endphp

@if($salaryslip_count > 0)
  <div class="modal" id="salary_b" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Salary Breakup</h5>
          <button type="button" id="salaryPopupClose" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="detailsInput">
            <span>Month<strong></strong></span>
            <div class="dropdown-csc w-100 mt-12 input" data-case="" data-first-option="false">
              <div class="dropdown-cs">
                <div class="dropdown-select-selected">Choose one</div>
                <select name="date__" id="date__" class="form-control">
                  @for($i=1; $i <= $salaryslip_count ; $i++)
                  @php
                    // if($i == 0) continue;
                    $date = \Carbon\Carbon::now()->startOfMonth()->subMonths($i);
                  @endphp
                  <option value="{{ $date->format('m-Y') }}">
                    {{ $date->format('M, Y') }}
                   </option>
                  @endfor
                </select>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer salary_bu_cen">            
          <button type="submit" class="button-main mx-auto"  id="salary_bu__" style="color: #ffff; margin-top: unset;">Submit</button>
          <!-- <button type="button" class="btn btn-secondary salaryPopupClsBtn subMitBtn" data-dismiss="modal" style="background-color: #637382; margin-top: unset;">Close</button> -->
        </div>
      </div>
    </div>
  </div>
  <script>
    $('.salary_pu').click(function (e) {
      $('.dropdown-csc .dropdown-select-selected').css('color','#000')
      if ($(window).width() < 1023) {
          $('.sw-nav-bar-container').hide();
      }
        if (1||"{{Auth::user()->email}}"=='dinesh@theswipewire.com') {
            $('#salary_b').modal('toggle');
            e.preventDefault();
            $('.modal-backdrop').attr('style','z-index: 8 !important;')
            return true;
        }
        if (confirm('Salary breakup will be send via mail. Please click ok to proceed.')) {
            $.ajax({
                type: 'POST',
                async: false,
                global: true,
                data: {
                    "date":$('#date__').val(),
                    "_token": "{{ csrf_token() }}",
                },
                url: "/payslip/splits",
                success: function(data) {                   
                    function alertMsg(){return true; }
                    let object = {
                            title:"Success!",
                            text: data.message,
                            callback: alertMsg,
                            type: 'alert',
                    }
                    timesheetPreConfirm(object);
                }
            });
        }
    
    });
    
    $('#salaryPopupClose, .salaryPopupClsBtn, .popuClsIcon').click(function(){
      let path = window.location.pathname;
      if(path !== '/dev-re/timedoctor'){
        location.reload();
      }
    });
    
    $('body').on('click','#salary_bu__',function(){
        showLoader();
        $('#salary_bu__').html('Please wait').attr('disabled','disabled')
            setTimeout(() => {
                $.ajax({
                type: 'POST',
                async: false,
                global: true,
                data: {
                    "date":$('#date__').val(),
                    "_token": "{{ csrf_token() }}",
                },
                url: "/payslip/splits",
                success: function(data) {
                    $('#salary_bu__').html('Submit').removeAttr('disabled');
                    $("#salary_b").modal('hide');                   
                    hideLoader();
                    setTimeout(() => {                        
                        function alertMsg(){
                            // $('.close').click();
                            location.reload();
                        }   
                        // $('#modal2').modal('hide');                        
                        let object = {
                                title:'Success!',
                                text: data.message,
                                callback: alertMsg,
                                type: 'success',
                        }
                        timesheetPreConfirm(object);
                    }, 100);
                }
            });
        }, 500);
    
    })
  </script>
@endif

@php
$payslipPermission = Auth::user()->allow_ps == 1 || Auth::user()->is_notice_period == 1;
@endphp

@if($payslipPermission)
  <!-- <li class="nav-item addeds show selectedyes">
    <a href="javascript:void(0);" class="nav-link show with-sub payslip_salary no-arrow active">
      <div class="time_nav_cont_sc">
        <div class="dashboard_logo">        $('#salary_bu__').html('Please wait').attr('disabled','disabled')

          <img src="/images/dashboard/Policy.svg" alt="" class="img_notActive">
          <img src="/images/dashboard/policy_active.svg" alt="" class="img_Active">
        </div>
        <span>Pay Slip</span> 
      </div>
    </a>
  </li> -->
  {{-- strat payslip --}}
  @php
    $current   = date('Y-m');
    $min_month = date('Y-m', strtotime($current. ' - 12 months'));
    $max_month = date('Y-m', strtotime($current. ' - 1 months'));
  @endphp
  <div class="modal" id="paylsip_modal" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Pay Slip Request</h5>
          <button type="button" id="salaryPopupClose" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <?php $k = 0; ?>
          <div class="detailsInput mb-20">
            <span>Month<strong></strong></span>
            <div class="dropdown-csc w-100 mt-12 input" data-case="" data-first-option="false">
              <div class="dropdown-cs">
                <div class="dropdown-select-selected">Choose one</div>
                  <select  name="date__" id="date__" class="form-control selectedMonth">
                    @for($i=1; $i <= 17   ; $i++)
                      @if(($i != 1 || date('d')>10)&&$k < 17)
                        <?php $k++; ?>
                        <option value="{{date('m_Y', strtotime('last day of ' . -$i . 'month'))}}">{{date('M Y', strtotime('last day of ' . -$i . 'month'))}}</option>
                      @endif
                    @endfor
                  </select>
              </div>
            </div>
          </div>
          <div class="detailsInput">
            <label class="formLabel mb-12" for="">Reason<span class="text-danger">&nbsp;*</span></label>
            <textarea  class="form-control detailsInput_textbox payslip_reason m-0" rows="4" cols="50" style="text-align: justify;"> </textarea>
            <p class="reason-error text-danger"></p>
          </div>
        </div>
        <div class="modal-footer">            
          <button type="button" class="btn commonBtn subMitBtn btn btn-dark"  id="submitPlsiplReg" style="color: #ffff; margin-top: unset;">Submit</button>
          <button type="button" class="btn btn-secondary salaryPopupClsBtn subMitBtn" data-dismiss="modal" style="background-color: #000000; margin-top: unset;">Close</button>
        </div>
      </div>
    </div>
  </div>
  <script>
    // start payslip
    $('.payslip_salary').click(function (e) {
      $('.payslip_reason').val('');
      $('.dropdown-csc .dropdown-select-selected').css('color','#000')
      if ($(window).width() < 1023) {
          $('.sw-nav-bar-container').hide();
      }
        $('#paylsip_modal').modal('toggle');
          e.preventDefault();
          return true;
    });
    
    $('body').on('click','#submitPlsiplReg',function() {
        var monthSelected = $('.selectedMonth').val();
        var reason = $('.payslip_reason').val();
        $('.reason-error').text("");
        if(reason.trim() == ""){
          $('.reason-error').text("Reason field is required.");
          return;
        }
    
        $.ajax({
          type: "post",
          url: "/payslip/pdf",
          data: {
            'month':monthSelected,
            'reason':reason,
            "_token": "{{ csrf_token() }}"},
            success: function (response) {
              $('#paylsip_modal').hide();
              $('#paylsip_modal').modal('toggle');        
              function alertMsg(){return true; }
              let object = {
                      title:"Success!",
                      text: response.message,
                      callback: alertMsg,
                      type: 'alert',
              }
              timesheetPreConfirm(object);
              $('.payslip_reason').val('');
          }
        });
    });  
  </script>
@endif