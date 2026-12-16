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
        <div class="col-sm-6">

        </div>
        <div class="col-sm-6">

        </div>
      </div>
    </div><!-- /.container-fluid -->
</section>
<section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12 bg-white p-2">
            <div class="row d-flex"> 
                <div class="col-md-8 page_title">
                    <h4 class=" mb-3" style="font-weight:bold !important; margin: 0px; color: #141639c4;"> Package List</h4>
                </div>
                <div class="col-md-4 text-right">
                    <span class="btn btn2 open_modal_page" data-url="{{route('modal-get',['name'=>'add_package'])}}" data-title="Add Package" style="font-size: 12px; font-weight: 600;">Add Package</span>
                </div>
              </div>
            <div class="table-responsive mt-3">
                <table class="table table-bordered list_table" style="margin: 0px;">
                    <thead>
                        <tr>
                            <th width="5%">Sl</th>
                            <th width="20%">Name</th>
                            <th class="text-center" width="20%">Case Limit</th>
                            <th class="text-right" width="20%">Price</th>
                            <th class="text-center" width="15%">Status</th>
                            <th class="text-center" width="20%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(count($packages) > 0)
                        @foreach($packages as $key=>$row)
                        <tr>
                            <td>{{ $key+ 1 }}</td>
                            <td>{{ $row->name }}</td>
                            <td class="text-center">
                                @if($row->case_limit >= 100000)
                                    Unlimited ({{ $row->case_limit }})
                                @elseif($row->case_limit < 100000)
                                    {{ $row->case_limit }}
                                @endif

                            </td>
                            <td class="text-right">
                                 {{ $row->price }}
                            </td>
                            <td class="text-center">
                                <span class="badge badge-pill badge-info" style="font-size:11px; font-weight: 600;">Active</span>
                           </td>
                            <td class="text-center">
                                <span class="btn btn-sm btn-info open_modal_page" data-url="{{ route('modal-get',['name'=>'edit_package','id'=>$row->id]) }}" data-title="Edit Package"><i class="fa fa-edit"></i></span>
                                <span class="btn btn-sm btn-danger delete_package" data-id="{{$row->id }}"><i class="fa fa-trash"></i></span>
                            </td>
                        </tr>
                        @endforeach
                        @else
                        <tr>
                            <td colspan="4" class="text-danger text-center">No data found!</td>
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
        $('.delete_package').on('click', function(){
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
                    $.post("{{ route('modal-post', ['name'=>'delete_package']) }}",form_data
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
