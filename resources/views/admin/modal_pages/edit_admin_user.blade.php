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
                    <input type="text" value="{{ $user->id }}" name="id" hidden>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <div class="form-icon position-relative">
                                <input type="text" class="form-control" placeholder="Enter Name" name="user_name" value="{{ $user->name }}" autocomplete="off">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label"> Email</label>
                            <div class="form-icon position-relative">
                                <input type="email" class="form-control" placeholder="Enter Email" name="email" value="{{ $user->email }}"  autocomplete="off">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label"> Phone</label>
                            <div class="form-icon position-relative">
                                <input type="text" class="form-control" placeholder="Enter Phone" name="phone" value="{{ $user->phone }}"  autocomplete="off">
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
                                        <option value="{{ $role->id }}" {{ $user->user_role_type == $role->id ? 'selected' : '' }}>{{ $role->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    @if(!empty($permission_key_val) && count($permission_key_val) > 0)
                        <div class="container py-3">
                            @foreach($permission_key_val as $parent_id => $parent_val)
                                <!-- Section Start -->
                                <div class="p-3 mb-3 bg-light rounded shadow-sm">
                                    <!-- Parent -->
                                    <div class="form-check mb-2">
                                        <input type="checkbox" class="form-check-input parent_checkbox common_cls_{{$parent_id}} sm_cls" name="permissions[]" value="{{$parent_id}}" data-parent="{{$parent_id}}" @if(in_array($parent_id, $admin_has_permission)) checked="" @endif>
                                        <label class="form-check-label fw-bold fs-2 text-primary">
                                            {{$parent_val}}
                                        </label>
                                    </div>

                                    <!-- Children -->
                                    @if(array_key_exists($parent_id, $permission_arry))
                                        <div class="d-flex flex-wrap ms-4 mt-2">
                                            @foreach($permission_arry[$parent_id] as $child)
                                                <div class="form-check me-4 mb-2 ml-3">
                                                    <input type="checkbox" class="form-check-input child_checkbox common_cls_{{$child->id}} sm_cls" name="permissions[]" value="{{$child->id}}" data-parent="{{$parent_id}}" @if(in_array($child->id, $admin_has_permission)) checked="" @endif>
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

    });

    $(function(){
        // $('.select2').select2();
        $('#modal_page_footer').hide();
    });
</script>
@endsection
