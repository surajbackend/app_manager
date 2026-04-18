<div class="modal modal-poll" id="poll_form_pop" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false">
      <div class="modal-dialog" role="document"   style="max-width:700px !important">
          <div class="modal-content">
              <div class="modal-header">
                  <h5 class="modal-title">Survey on Accommodation Preference for Employees</h5>
                  <button type="button" id="pollFormPopupClose" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                  </button>
              </div>
              <div class="modal-body">
                  <form action="{{route('poll_feedback')}}" id="poll-popup-form" method="post">
                      @csrf
                      <div>
                          <p>
                                If you are currently utilizing company-provided accommodation and are open to exploring the option of staying outside the accommodation, we invite you to participate in a brief survey. The purpose of this survey is to understand individual preferences and needs, as the company is considering providing a monthly allowance for those who choose to stay outside of company-provided accommodation.
                          </p>
                          <br>
                          <p>
                                Your input is valuable and will play a crucial role in shaping this initiative. Please take a few moments to complete the survey by 15th Dec 2023.             
                          </p>
                          <br>
                          <p>
                          Your responses will be kept confidential, and the collected data will be used solely for the purpose of decision-making related to accommodation policies. We appreciate your cooperation and look forward to hearing your thoughts.
                          </p>
                          <hr>
                      </div>
                      <div>
                          <label for="items" style="font-weight:777" >Are you willing to vacate the Company Provided accommodation?
                              <!--<span class="tx-danger">*</span>-->
                          </label>
                          
                          <label class="form-control" for="yesRadio">
                                <input type="radio" id="yesRadio" name="your_opinion" value="1"> Yes
                          </label>
                          <label class="form-control" for="noRadio">
                                <input type="radio" id="noRadio" name="your_opinion" value="2"> No
                          </label>
                          <!-- <label class="form-control" for="naRadio">
                                <input type="radio" id="naRadio" name="your_opinion" value="3"> NA
                          </label> -->
                          <div id="error_yesRadio"></div>
                      </div>
                      <br>
                      <div>
                          <label for="doubt" style="font-weight:777">Any question? (Optional)</label>
                          <textarea class="ckeditor" name="doubt" id="poll_doubt_value"></textarea>
                      </div>
                      <br>
                      <div>
                          <label for="notes">Important Notes: </label>
                          <div style="padding: 0 20px;">
                                <ol>
                                      <li>This is an <b>Opinion Poll</b>, not the final decision. If you have any questions, please mention them above before submitting. Depending on the poll results, management will take the final decision.</li>
  
                                      <li>Allowance per employee, who is willing to move out of the accommodation is expected to be <b>INR 7,000</b> (Inclusive of accommodation, food, Cab charges)</li>
                                      
                                      <li>Permanent residents of Chennai, who is currently staying in company's accommodation and willing to move out of the Company provided accommodation, a reasonable Travel Allowance will be provided. (T&C apply)</li>
  
                                      <li><b>Dayscholars</b> are prohibited from using office cabs.</li>
  
                                      <li>Only <b>Lunch</b> during working days is provided to all the employees.</li>
  
                                      <li>For Medical emergencies, Hospitality support/arrangements will be made only during office hours for day scholars. Post that, it has to be taken care by the concern employee. While the existing terms and conditions will remain the same for the employees who will reside in company's accommodation.</li>
  
                                      <li>On choosing to shift from the company's accommodation, a Day scholar can't be permitted to avail the company accommodation again at any cost.</li>
  
                                      <li>Other terms and conditions will be communicated once management makes the final decision.</li>
                                </ol>
                          </div>
                      </div>
              </div>
              <div class="modal-footer">
                  <button type="submit" id="stationary_submit" class="btn btn-primary">Submit</button>
                  <button type="button" class="btn btn-danger stationaryPopupClsBtn" data-dismiss="modal">Close</button>
              </div>
              </form>
          </div>
      </div>
  </div>
  
  <script>
        $(document).ready(function() {
              $('#poll_form_pop').modal('toggle');
  
              $('#poll-popup-form').validate({
                    rules: {
                          your_opinion: {
                                required: true
                          }
                    },
                    messages: {
                          your_opinion: {
                                required: 'Please select the your opinion.'
                          }
                    },
                    errorPlacement: function(error, element) {
                          if(element.attr('id') === 'yesRadio'){
                                $('#error_yesRadio').html(error);
                          }else{
                                error.insertAfter(element);
  
                          }
                    }
              });
  
  
              $('.stationaryPopupClsBtn,#pollFormPopupClose').on('click',function(){
                    $.ajax({
                          type: "GET",
                          dataType: "json",
                          url: '/setSession?q=poll_feedback1',
                          success: function(data){
                                console.log(data)
                          }
                    });
              });
  
        });
  </script>