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
        @if(\Auth::user()->user_type == 2) @include('admin.settings_tab.setting_tab_list') @endif
      </div>
    </div><!-- /.container-fluid -->
</section>
<section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12 bg-white p-2">
            <div class="row d-flex"> 
                <div class="col-md-8 page_title">
                    <h4 class=" mb-3" style="font-weight:bold !important; margin: 0px; color: #141639c4;">Fixed For/Step List</h4>
                </div>
                <div class="col-md-4 text-right">
                    @if(Auth::user()->user_type == 2)
                        <span class="btn open_modal_page" data-url="{{route('modal-get',['name'=>'change_fixed_for'])}}" data-title="Change Fixed For" style="font-size: 12px; font-weight: 600; background: #dc0606c4 !important; border: 1px solid #d26e22c4 !important; boder-radius: 20px !important; color:#f1f1f1; box-shadow:none !important;">Change Fixed For</span>
                    @endif
                    <span class="btn btn2 open_modal_page" data-url="{{route('modal-get',['name'=>'add_fixed_for'])}}" data-title="Add Fixed For" style="font-size: 12px; font-weight: 600;">Add Fixed For/Step</span>
                </div>
              </div>
            <div class="table-responsive mt-3">
                <table class="table table-bordered list_table" style="margin: 0px;">
                    <thead>
                        <tr>
                            <th width="5%">Sl</th>
                            <th>Fixed For/Step</th>
                            @if(\Auth::user()->user_type == 2)
                            <th class="text-center">Total Used</th>
                            <th>Client</th>
                            @endif
                            <th class="text-center" width="15%">Status</th>
                            <th class="text-center" width="15%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(count($fixed_for_steps) > 0)
                        @foreach($fixed_for_steps as $key=>$row)
                        <tr>
                            <td>{{ $page_sl->sl($key) }}</td>
                            <td>{{ $row->fixed_for }}</td>
                            @if(\Auth::user()->user_type == 2)
                            <td class="text-center">
                                @if($row->fixedForUsed->count() > 0)
                                 <span style="background-color:rgb(38, 34, 91); padding:3px 8px; border-radius: 5px; color:white; font-size: 12px; font-weight: 600;">{{  $row->fixedForUsed->count() }}</span>
                                @endif
                            </td>
                            <td>
                                @if($row->user)
                                  {{ optional($row->user)->title ?? '' }}  {{ optional($row->user)->name ?? '' }}
                                @else
                                  <span class="badge badge-pill badge-success" style="font-size:11px; font-weight: 600;">Admin</span>
                                @endif
                            </td>
                            @endif
                            <td class="text-center">
                                <span class="badge badge-pill badge-info" style="font-size:11px; font-weight: 600;">Active</span>
                            </td>
                            <td class="text-center">
                                <span class="btn btn-sm btn-info open_modal_page" data-url="{{ route('modal-get',['name'=>'edit_fixed_for','id'=>$row->id]) }}" data-title="Edit Fixed For"><i class="fa fa-edit"></i></span>
                                <span class="btn btn-sm btn-danger delete_fixed_for" data-id="{{$row->id }}" 
                                    @if(\Auth::user()->user_type == 2) data-user="{{ optional($row->user)->title ?? '' }}  {{ optional($row->user)->name ?? '' }}" @endif><i class="fa fa-trash"></i></span>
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
            <div class="text-center pagaination float-left mt-2">
                {!! $fixed_for_steps->links() !!}
            </div>
        </div>
      </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    $(function(){
        $('.delete_fixed_for').on('click', function(){
            var id = $(this).attr("data-id");
            var user = $(this).attr("data-user") ?? '';
            var form_data={
                _token: "{{ csrf_token() }}",
                delete_id: id,
            }
            Swal.fire({
                title: "Are you sure?",
                text: `Do you want to delete this ${user}!`,
                icon: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                cancelButtonClass: "btn-info",
                confirmButtonText: "Yes, delete!",
                cancelButtonText: "No, cancel!",

            }).then((result) => {

                if(result.isConfirmed){
                    $.post("{{ route('modal-post', ['name'=>'delete_fixed_for']) }}",form_data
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
