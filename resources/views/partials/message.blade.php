@if ($message = Session::get('success'))
<div class="alert alert-success alert-block">
    <button type="button" class="close" data-dismiss="alert">
        <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M14 1.73812L12.59 0.328125L7 5.91813L1.41 0.328125L0 1.73812L5.59 7.32812L0 12.9181L1.41 14.3281L7 8.73812L12.59 14.3281L14 12.9181L8.41 7.32812L14 1.73812Z" fill="#058821"/>
        </svg>
    </button>    
    <strong>{{ $message }}</strong>
</div>
@endif
     
@if ($message = Session::get('warning'))
<div class="alert alert-warning alert-block">
    <button type="button" class="close" data-dismiss="alert">×</button>    
    <strong>{{ $message }}</strong>
</div>
@endif
@if ($message = Session::get('error'))
<div class="alert alert-danger alert-block">
    <button type="button" class="close" data-dismiss="alert">×</button>    
    <strong>{{ $message }}</strong>
</div>
@endif
   
@if ($message = Session::get('info'))
<div class="alert alert-info alert-block">
    <button type="button" class="close" data-dismiss="alert">×</button>    
    <strong>{{ $message }}</strong>
</div>
@endif
@if ($message = Session::get('msg'))
<div class="alert alert-info alert-block">
    <button type="button" class="close" data-dismiss="alert">×</button>    
    <strong>{{ $message }}</strong>
</div>
@endif

@if ($message = Session::get('er_message'))
<div class="alert alert-danger alert-block">
    <button type="button" class="close" data-dismiss="alert">
        <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M14 1.73812L12.59 0.328125L7 5.91813L1.41 0.328125L0 1.73812L5.59 7.32812L0 12.9181L1.41 14.3281L7 8.73812L12.59 14.3281L14 12.9181L8.41 7.32812L14 1.73812Z" fill="#FF0000"/>
        </svg>
    </button>    
    <strong>{{ $message }}</strong>
</div>
@endif

@if ($message = Session::get('message'))
<div class="alert alert-success alert-block">
    <button type="button" class="close" data-dismiss="alert">
        <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M14 1.73812L12.59 0.328125L7 5.91813L1.41 0.328125L0 1.73812L5.59 7.32812L0 12.9181L1.41 14.3281L7 8.73812L12.59 14.3281L14 12.9181L8.41 7.32812L14 1.73812Z" fill="#058821"/>
        </svg>
    </button>    
    <strong>{{ $message }}</strong>
</div>
@endif
<script>
    $(document).ready(function(){
        setTimeout(()=>{
            $('.alert-block').hide();
        },3000);
    })
</script>