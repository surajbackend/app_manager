<?php
    $office_id = Auth::user()->office_id;
    if ($office_id == 5) {  $office_id = 4; }
    
    $where = ['office_id'=> $office_id, 'is_deleted' => 0, 'status' => 1];
    $items = \DB::table('items')->select('id', 'name')->where($where)->where('name', '!=', null)->where('quantity', '>', 0)->get();
?>
<style>
    .quantity_error{
        color: red;
    }
</style>
<div class="modal modal-stationary" id="stationary" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Stationery</h5>
                <button type="button" id="stationaryPopupClose" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{route('stationary.store')}}" id="stationary-form" method="post">
                    @csrf
                    <div>
                        <label for="items">Items:<span class="tx-danger">&nbsp;*</span></label>
                        <select name="items" id="items" class="form-control">
                            <option value="" disabled selected>Select</option>
                            @foreach($items as $item)
                            <option value="{{$item->id}}">{{$item->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <br>
                    <div>
                        <label for="qunatity">Quantity:
                            <!--<span class="tx-danger">*</span>-->
                        </label>
                        <input type="text" id="quantity" name="quantity" class="form-control" readonly="readonly" max="1" value="1">
                        <label class="quantity_error"></label>
                    </div>

                    <br>
                    <div>
                        <label for="qunatity">Remark (Optional)</label>
                        <textarea name="remark" id="remark" class="form-control"></textarea>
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
    $('.cls_stationary').click(function() {
        $('.modal-stationary').modal('toggle');
    });

    $(document).ready(function() {
        $.validator.addMethod("specialChars", function( value, element ) {
            var regex = /^[.\s\W]+$/;
            return (regex.test(value))?false:true;  
        }, "Please enter the proper description.");

        $('#stationary-form').validate({
            rules: {
                items: {
                    required: true
                },
                quantity: {
                    required: true,
                    max:1,
                },
                remark: {                    
                    specialChars:true,
                    minlength: 5
                },
            },
            messages: {
                items: {
                    required: 'Please select the item.'
                },
                quantity: {
                    required: 'Please enter the quantity.',
                    max: "Only one quantity is allowed."
                },
                // remark: {
                //     required: 'Please enter the remark.'
                // }
            }
        });

        $("#stationary-form").submit(function(e) {
            e.preventDefault();
            if ($(this).valid() == true) {
                $('#stationary_submit').prop('disabled', true);
                $.ajax({
                    type: "post",
                    url: $(this).attr('action'),
                    data: $(this).serialize(),
                    success: function(response) {
                        $('.modal-stationary').modal('hide');
                        function alertMsg(){ console.log('test'); window.location.href = '';}                           
                        let object = {
                                title:'Success!',
                                text: response.message,
                                callback: alertMsg,
                                type: 'success',
                        }
                        timesheetPreConfirm(object);
                    },
                    error: function(xhr, status, error) {
                    let response = JSON.parse(xhr.responseText);
                    if (response.errors && response.errors.quantity) {
                            $('.quantity_error').html(response.errors.quantity[0]).show();
                        }
                        $('#stationary_submit').prop('disabled', false);
                    }
                });
            }
        });
    });

    // $('#stationary_submit').click(function() {
    //     var items = $('#items').val();
    //     var quantity = $('#quantity').val();
    //     var remarks = $('#remark').val();
    //     if (items === null || items.trim() === '') {
    //         alert("Please enter the item.");
    //         return;
    //     }
    //     if (quantity === null || quantity.trim() === '') {
    //         alert("Please enter a quantity");
    //         return;
    //     }
    //     $('#stationary_submit').prop('disabled', true);
    //     $.ajax({
    //         type: "post",
    //         url: "/store/stationary",
    //         data: {
    //             items: items,
    //             quantity: 1,
    //             remarks: remarks,
    //             _token: '{{csrf_token()}}',
    //         },
    //         success: function(response) {
    //             $('.modal-stationary').hide();
    //             $('.modal-stationary').modal('toggle');
    //             alert(response.message);
    //             $('#items').val('');
    //             $('#quantity').val('1');
    //             $('#remark').val('');
    //             location.reload();
    //         }
    //     });
    // });
</script>