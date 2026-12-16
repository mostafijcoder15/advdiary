@extends('admin.master')

    @section('admin')
    <style>
        .btn2{
            background-color: #141639c4 !important;
            color:white !important;
            border-radius: 20px;
            box-shadow:none !important;
        }
        .btn2:hover{
            background: #ffff !important;
            color: #141639c4 !important;

            border: 1px solid #141639c4;
        }
    </style>

    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-12">
             @include('admin.settings_tab.admin_role_tab')
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->
          <div class="col-md-12">
            <div class="content">
                <div class="row">
                    <div class="col-md-10 mx-md-auto">
                        <div class="card">
                            <div class="card-header">
                                <div class="d-flex justify-content-between align-items-center w-100">
                                    <h4 class="card-title fs-3 mb-0" style="font-size: 1.6rem;font-weight: 600;">Role Edit</h4>
                                    <a href="{{ route('role.roles') }}" class="btn btn2 btn-md">
                                        Role List
                                    </a>
                                </div>
                            </div>
                            <div class="card-body fs-5">
                                <form class="role_form" action="{{ route('modal-post',['name'=>'update_role','id'=>$role->id]) }}" method="POST">
                                    {{ csrf_field() }}
                                    <div class="form-group">
                                        <label for="role" class="font-weight-semibold">Role Name <span style="color:red;">&nbsp; * </span> </label>
                                        <input type="text" name="role_name" value="{{$role->name}}" class="form-control  id="role" autocomplete="off" placeholder="Enter Role Name" required>

                                        @if ($errors->has('role_name'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('role_name') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    </div>
                                    @if(!empty($permission_key_val) && count($permission_key_val) > 0)
                                        <div class="container py-3">
                                            @foreach($permission_key_val as $parent_id => $parent_val)
                                                <!-- Section Start -->
                                                <div class="p-3 mb-3 bg-light rounded shadow-sm">
                                                    <!-- Parent -->
                                                    <div class="form-check mb-2">
                                                        <input type="checkbox" class="form-check-input parent_checkbox" name="permissions[]" value="{{$parent_id}}" data-parent="{{$parent_id}}" @if(in_array($parent_id, $rolePermissions)) checked="" @endif>
                                                        <label class="form-check-label fw-bold fs-2 text-primary">
                                                            {{$parent_val}}
                                                        </label>
                                                    </div>

                                                    <!-- Children -->
                                                    @if(array_key_exists($parent_id, $permission_arry))
                                                        <div class="d-flex flex-wrap ms-4 mt-2">
                                                            @foreach($permission_arry[$parent_id] as $child)
                                                                <div class="form-check me-4 mb-2 ml-3">
                                                                    <input type="checkbox" class="form-check-input child_checkbox" name="permissions[]" value="{{$child->id}}" data-parent="{{$parent_id}}" @if(in_array($child->id, $rolePermissions)) checked="" @endif>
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
                                    <div class="card-footer d-flex justify-content-end gap-2">
                                        <a href="{{ route('role.create') }}" class="btn btn-danger mr-2">
                                            Refresh
                                        </a>
                                        <button  class="btn btn-primary">
                                            Submit
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <!-- /.card -->
            </div>
          <!--/.col (left) -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>

@endsection
@push('scripts')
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

        $(".role_form").on('submit', function(event){

            event.preventDefault();
            var self = $(this);
            ajax_form(self, function(res){
                window.location.href = "{{ route('role.roles') }}";
            });
        });
    });

</script>

@endpush
