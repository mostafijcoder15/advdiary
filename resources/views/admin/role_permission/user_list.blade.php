@extends('admin.master')
<style>
    body {
        font-family: 'Quicksand', sans-serif !important;
    }
    .table {
        width: 100%;
        color: black;
    }
    .list_table thead tr th {
        font-size: 12px;
        font-weight: 700;
        background-color: #46399347 !important;
        text-transform: capitalize;
        color: #463993;
    }
    .list_table tbody tr td {
        font-size: 12px;
    }
    .list_table thead tr th {
        padding: 11px 6px 10px!important;
    }
    .list_table .institute_info {
        display: flex !important;
    }
    .list_table .institute_info .left {
        width: 45px;
        align-self: center;
    }
    .list_table .institute_info .left .fa {
        background: #f1f0fb;
        padding: 10px;
        border-radius: 100%;
        font-size: 14px;
        color: #2e1153;
    }
    tbody, td, tfoot, th, thead, tr {
        border-color: inherit;
        border-style: dashed;
        border-width: 0;
    }

    .btn2{
        background-color: #141639c4 !important;
        color:white !important;
        border-radius: 20px;
        box-shadow:none !important;
    }
    .btn2:hover{
        background: #ffff !important;
        color: #141639c4 !important;
        border-radius: 20px;
        border: 1px solid #141639c4;
    }
</style>

@section('admin')
<section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-12">
         @include('admin.settings_tab.admin_role_tab')
      </div>
    </div><!-- /.container-fluid -->
</section>
<section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12 bg-white p-2">
            <div class="row d-flex">
                <div class="col-md-8 page_title">
                    <h4 class="mb-3" style="font-weight:bold !important; margin: 0px; color: #141639c4;"> User Management</h4>
                </div>

                <div class="col-md-4 text-right">
                    <span class="btn btn2 open_modal_page" data-url="{{route('modal-get',['name'=>'add_admin_user'])}}" data-title="Add User" style="font-size: 12px; font-weight: 600;">Add User</span>
                </div>
              </div>
            <div class="table-responsive mt-3">
                <table class="table table-bordered list_table" style="margin: 0px;">
                    <thead>
                        <tr>
                            <th width="5%">Sl</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>User Role Type</th>
                            <th>Reg. Date</th>
                            <th class="text-center" width="15%">Status</th>
                            <th class="text-center" width="15%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($admin_users->isNotEmpty())
                        @foreach($admin_users as $key=>$row)
                        <tr>
                            <td>{{ $key+ 1 }}</td>
                            <td>{{ $row->name }}</td>
                            <td>{{ $row->email }}</td>
                            <td>
                               @if($row->role)
                                    <span style="background-color: #46399347; color: #463993; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600;">
                                        {{ optional($row->role)->name }}
                                    </span>
                                @endif

                            </td>
                            <td>{{ date('d-m-Y h:i A', strtotime($row->reg_date)) }}</td>

                            <td class="text-center">
                                <span class="badge badge-pill badge-info" style="font-size:11px; font-weight: 600;">Active</span>
                            </td>
                            <td class="text-center">
                                <span class="btn btn-sm btn-info open_modal_page" data-url="{{ route('modal-get',['name'=>'edit_admin_user','id'=>$row->id]) }}" data-title="Edit User"><i class="fa fa-edit"></i></span>
                                <span class="btn btn-sm btn-danger delete_user" data-id="{{$row->id }}"><i class="fa fa-trash"></i></span>
                            </td>
                        </tr>
                        @endforeach
                        @else
                        <tr>
                            <td colspan="7" class="text-danger text-center">No data found!</td>
                        </tr>

                        @endif
                    </tbody>
                </table>
            </div>
            <div class="text-center pagaination float-left">

            </div>
        </div>
      </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    $(function(){
        $('.delete_user').on('click', function(){
            var id = $(this).attr("data-id");
            var form_data={
                _token: "{{ csrf_token() }}",
                delete_id: id,
            }
            Swal.fire({
                title: "Are you sure?",
                text: "You will not be able to recover this data!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                cancelButtonClass: "btn-info",
                confirmButtonText: "Yes, delete!",
                cancelButtonText: "No, cancel!",

            }).then((result) => {

                if(result.isConfirmed){
                    $.post("{{ route('modal-post', ['name'=>'delete_admin_user']) }}",form_data
                    ).done(function(res){
                        pop_up_msg(res.msg);
                        window.location.reload();
                    }).fail(function(err){
                        pop_up_msg(err_msg(err), 'error');
                    });
                }
            });

        });
    });
</script>
@endpush
