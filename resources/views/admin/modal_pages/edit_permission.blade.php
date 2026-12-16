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
            <input type="text" name="id" value="{{$permission->id}}" hidden>
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label">Permission Name <span class="text-danger">*</span></label>
                            <div class="form-icon position-relative">
                                <input type="text" class="form-control" placeholder="Enter Permission Name" name="permission_name" value="{{$permission->name}}" placeholder="Enter Permission Name" required autocomplete="off">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label">Select Parent</label>
                            <div class="form-icon position-relative">
                                <select name="has_parent" id="has_parent" class="form-control frm">
                                    <option disabled="" selected="" value="">No Parent</option>
                                    @foreach($parent as $row)
                                        <option value="{{ $row->id }}" @if($permission->parent_id == $row->id) selected @endif>{{ $row->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
							<label class="d-block font-weight-semibold">Assign Roles</label>
							@foreach($roles as $row)
							<div class="custom-control custom-checkbox custom-control-inline mb-3">
								<input type="checkbox" class="custom-control-input" id="check-{{$row->id}}" name="roles[]" value="{{$row->name}}" @if(in_array($row->id, $rolePermissions)) checked="" @endif>
								<label class="custom-control-label" for="check-{{$row->id}}">{{$row->name}}</label>
							</div>
							@endforeach
						</div>
                    </div>

                    <div class="col-md-12">
                        <div class="mt-2 text-center">
                            <button type="button" class="btn clear-btn" data-dismiss="modal" style="font-size: 13px; height: auto; width: auto; margin: 0px;">
                                Cancel
                            </button>
                            <button type="submit" class="btn btn1" style="padding: 5px 18px;">
                                {{ __('Update') }}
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

    $(function(){
        // $('.select2').select2();
        $('#modal_page_footer').hide();

    });


    </script>
@endsection
