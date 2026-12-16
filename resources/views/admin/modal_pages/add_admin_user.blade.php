@extends('admin.modal_pages.base')
<style>
    .btn1{
        background-color: #141639c4 !important;
        color:white !important;
        border-radius: 20px;
        box-shadow:none !important;
    }
    .btn1:hover{
        background: #ffff !important;
        color: #141639c4 !important;
        border-radius: 20px;
        border: 1px solid #141639c4;
    }
    .clear-btn{
        border-radius: 18px 18px 18px 18px;
        color: white;
        font-weight: 700;
        height: 34px;
        margin-top: 5.5px;
        width: 5%;
        background-color: #ffbd59 !important;
        border: 1px solid #ffbd59;
    }
    .clear-btn:hover{
        border: 1px solid  #ffbd59;
        width: 5%;
        border-radius: 18px 18px 18px 18px;
        background-color: white !important;
        color: #ffbd59 !important;
        font-weight: 700;
        height: 34px;
        margin-top: 5.5px;
    }
</style>
@section('main')
<div class="container" style="background-color: white; border-radius: 6px;">
    <div class="row">
        <div class="col-md-12 p-3">
            <form class="modal-form" action="{{ url()->current() }}" method="POST" enctype="multipart/form-data">
            {{ csrf_field() }}
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <div class="form-icon position-relative">
                                <input type="text" class="form-control" placeholder="Enter Name" name="user_name"  autocomplete="off">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label"> Email</label>
                            <div class="form-icon position-relative">
                                <input type="email" class="form-control" placeholder="Enter Email" name="email"  autocomplete="off">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label"> Phone</label>
                            <div class="form-icon position-relative">
                                <input type="text" class="form-control" placeholder="Enter Phone" name="phone"  autocomplete="off">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Select Role</label>
                            <div class="form-icon position-relative">
                                <select name="role" id="roleId" class="form-control frm">
                                    <option disabled="" selected="" value="">Choose one</option>
                                    @foreach($roles as $role)
                                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label"> Password</label>
                            <div class="form-icon position-relative">
                                <input type="password" class="form-control" id="password" placeholder="Password" name="password"  autocomplete="off">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Confirm Password</label>
                            <div class="form-icon position-relative">
                                <input type="password" class="form-control" id="password_confirmation" placeholder="Password" name="password_confirmation"  autocomplete="off">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 row mb-3 d-none" id="sugg_div">
                        <span>
                            <span class="text-success character-success">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </span>
                            <span class="text-warning character-warning">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                            </span>
                            At least 8 character long.
                        </span><br>
                        <span>
                            <span class="text-success lower-success">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </span>
                            <span class="text-warning lower-warning">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                            </span>
                            One lowercase character
                        </span><br>
                        <span>
                            <span class="text-success upper-success">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </span>
                            <span class="text-warning upper-warning">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                            </span>
                            One uppercase character
                        </span><br>
                        <span>
                            <span class="text-success number-success">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </span>
                            <span class="text-warning number-warning">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                            </span>
                            One Number
                        </span><br>
                        <span>
                            <span class="text-success special-success">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </span>
                            <span class="text-warning special-warning">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                            </span>
                            One special character
                        </span><br>
                        <span>
                            <span class="text-success confirm-success">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </span>
                            <span class="text-warning confirm-warning">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                            </span>
                            Confirm password not match.
                        </span>
                    </div>

                    @if(!empty($permission_key_val) && count($permission_key_val) > 0)
                        <div class="container py-3">
                            @foreach($permission_key_val as $parent_id => $parent_val)
                                <!-- Section Start -->
                                <div class="p-3 mb-3 bg-light rounded shadow-sm">
                                    <!-- Parent -->
                                    <div class="form-check mb-2">
                                        <input type="checkbox" class="form-check-input parent_checkbox common_cls_{{$parent_id}} sm_cls" name="permissions[]" value="{{$parent_id}}" data-parent="{{$parent_id}}">
                                        <label class="form-check-label fw-bold fs-2 text-primary">
                                            {{$parent_val}}
                                        </label>
                                    </div>

                                    <!-- Children -->
                                    @if(array_key_exists($parent_id, $permission_arry))
                                        <div class="d-flex flex-wrap ms-4 mt-2">
                                            @foreach($permission_arry[$parent_id] as $child)
                                                <div class="form-check me-4 mb-2 ml-3">
                                                    <input type="checkbox" class="form-check-input child_checkbox common_cls_{{$child->id}} sm_cls" name="permissions[]" value="{{$child->id}}" data-parent="{{$parent_id}}">
                                                    <label class="form-check-label fw-semibold">
                                                        {{$child->name}}
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                                <!-- Section End -->
                            @endforeach
                        </div>
                    @endif
                    <div class="col-md-12">
                        <div class="mt-2 text-center">
                            <button type="button" class="btn clear-btn" data-dismiss="modal" style="font-size: 13px; height: auto; width: auto; margin: 0px;">
                                Cancel
                            </button>
                            <button type="submit" class="btn btn1" style="padding: 5px 18px;">
                                {{ __('Save') }}
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<input type="hidden" value="{{url('/')}}" id="base">
<script>

    $(document).ready(function(){
        // Parent checkbox click
        $('.parent_checkbox').on('change', function(){
            var parentId = $(this).data('parent');
            var isChecked = $(this).is(':checked');
            $('.child_checkbox[data-parent="' + parentId + '"]').prop('checked', isChecked);
        });

        // Child checkbox click
        $('.child_checkbox').on('change', function(){
            var parentId = $(this).data('parent');
            var parentCheckbox = $('.parent_checkbox[data-parent="' + parentId + '"]');

            if($('.child_checkbox[data-parent="' + parentId + '"]:checked').length > 0){
                parentCheckbox.prop('checked', true);
            } else {
                parentCheckbox.prop('checked', false);
            }
        }); 

    });

    $(function(){
        // $('.select2').select2();
        $('#roleId').on('change', function () {

            var roleId = $(this).val();

            var urll = "{{ url('dashboard/role-wise-permission') }}/" + roleId;

            $.ajax({
                url: urll,
                type: 'GET',
                success: function (data) {
                    // uncheck everything first
                    $('.sm_cls').prop('checked', false);

                    if (data.rolePermissions && data.rolePermissions.length > 0) {
                        $.each(data.rolePermissions, function (key, val) {
                            $('.common_cls_' + val).prop('checked', true);
                        });
                    }
                },
                error: function () {
                    console.log("Error fetching role permissions");
                }
            });


        });


         $('.character-success').hide();
            $('.lower-success').hide();
            $('.upper-success').hide();
            $('.number-success').hide();
            $('.special-success').hide();
            $('.confirm-success').hide();
            $("#password_confirmation").attr("disabled", true);

            $("#password").on("input", function() {

                $("#sugg_div").removeClass('d-none');

                var pass_val = $('#password').val();
                var pass_confirm_val = $('#password_confirmation').val();

                if(pass_val.length >= 8 ){
                    $('.character-success').show();
                    $('.character-warning').hide();
                }else{
                    $('.character-warning').show();
                    $('.character-success').hide();
                }

                var i=0;
                var character='';
                var upper_chk = 0;
                while (i <= pass_val.length){
                    character = pass_val.charAt(i);
                    if (/^[a-zA-Z0-9- ]*$/.test(character) == false || !isNaN(character * 1)){
                        // alert('character is numeric');
                    }else{
                        if (character == character.toUpperCase() && pass_val.length >= 1) {
                            upper_chk = 1;
                        }
                    }
                    i++;
                }

                if(upper_chk == 1){
                    $('.upper-success').show();
                    $('.upper-warning').hide();
                }else{
                    $('.upper-success').hide();
                    $('.upper-warning').show();
                }

                var k=0;
                var lower_val='';
                var lower_chk = 0;
                while (k <= pass_val.length){
                    lower_val = pass_val.charAt(k);
                    if (/^[a-zA-Z0-9- ]*$/.test(lower_val) == false || !isNaN(lower_val * 1)){

                    }else{
                        if (lower_val == lower_val.toLowerCase() && pass_val.length >= 1){
                            lower_chk = 1;
                        }
                    }

                    k++;
                }

                if(lower_chk == 1){
                    $('.lower-success').show();
                    $('.lower-warning').hide();
                }else{
                    $('.lower-success').hide();
                    $('.lower-warning').show();
                }

                var j=0;
                var number_val='';
                var number_chk = 0;
                while (j <= pass_val.length){
                    number_val = pass_val.charAt(j);

                    if (number_val.match(/^\d+$/)){
                        number_chk = 1;
                    }

                    j++;
                }

                var m=0;
                var special_val='';
                var special_chk = 0;
                while (m <= pass_val.length){
                    special_val = pass_val.charAt(m);

                    if(/^[a-zA-Z0-9- ]*$/.test(special_val) == false) {

                        special_chk = 1;
                    }

                    m++;
                }

                if(number_chk == 1){
                    $('.number-success').show();
                    $('.number-warning').hide();
                }else{
                    $('.number-success').hide();
                    $('.number-warning').show();
                }

                if(special_chk == 1){
                    $('.special-success').show();
                    $('.special-warning').hide();
                }else{
                    $('.special-success').hide();
                    $('.special-warning').show();
                }

                if(pass_val.length == 0){
                    $('.number-success').hide();
                    $('.number-warning').show();
                    $('.special-success').hide();
                    $('.special-warning').show();
                }

                if(pass_val.length >= 1 && upper_chk == 1 && lower_chk == 1 && number_chk == 1 && special_chk == 1){
                    $("#password_confirmation").attr("disabled", false);

                }else{

                }

            });

            $("#password_confirmation").on("input", function() {
                $('.confirm-success').hide();

                var pass_val = $('#password').val();
                var pass_confirm_val = $('#password_confirmation').val();

                if(pass_val.length >= 1 && (pass_val == pass_confirm_val)){
                    $('.confirm-success').show();
                    $('.confirm-warning').hide();

                }else{
                    $('.confirm-success').hide();
                    $('.confirm-warning').show();

                }
            });

    });


    </script>
@endsection
