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
                    <h4 class=" mb-3" style="font-weight:bold !important; margin: 0px; color: #141639c4;"> Token List</h4>
                </div>
                @if($user->user_type == 1)
                    <div class="col-md-4 text-right">
                        <span class="btn btn2 open_modal_page" data-url="{{route('modal-get',['name'=>'add_support_token'])}}" data-title="Add Support Token" style="font-size: 12px; font-weight: 600;">Add Support Token</span>
                    </div>
                @endif
              </div>
            <div class="table-responsive mt-3">
                <table class="table table-bordered list_table" style="margin: 0px;">
                    <thead>
                        <tr>
                            <th width="5%">Sl</th>
                            <th>Token No</th>
                            @if($user->user_type == 2)
                                <th>Client Name</th>
                                <th>Mobile No</th>
                            @endif
                            <th>Description</th>
                            <th class="text-center">Attatchment</th>
                            <th>Created At</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($support_token->isNotEmpty())
                        @foreach($support_token as $key=>$row)
                        <tr>
                            <td>{{ $page_sl->sl($key) }}</td>
                            <td>#{{ $row->token_no }}</td>
                            @if($user->user_type == 2)
                                <td>{{ optional($row->added_by)->name ?? '' }}</td>
                                <td>{{ optional($row->added_by)->phone ?? '' }}</td>
                            @endif
                            <td>{{ $row->token }}</td>
                            <td class="text-center">
                                @if($row->attatchment_id)
                                    <a href="{{ route('support-token.download_media',['id'=>$row->attatchment_id,'suffix'=>'support_token']) }}" download="download" class="btn btn-success btn-xs" ><i class="fa fa-download" aria-hidden="true"></i>
                                    </a>
                                @endif
                            </td>
                            <td>{{ \Carbon\Carbon::parse($row->created_at)->timezone('Asia/Dhaka')->format('d-m-Y h:i A') }}</td>
                            <td class="text-center">

                                <a href="{{ route('client.support-token-details',['id'=>$row->id]) }}" style="position: relative; display: inline-block; cursor: pointer;" class="read_at_update" data-id="{{ $row->id }}">
                                    {{-- Comment icon --}}
                                    <i class="fa fa-comment" style="font-size:20px; color: #1131bf;"></i>

                                    {{-- Count badge on top-right --}}
                                    @if(auth()->user()->user_type == 1)
                                        @if($row->comments->whereNull('admin_read_at')->where('type','admin')->count() > 0)
                                            <span style="
                                                position: absolute;
                                                top: -8px;
                                                right: -10px;
                                                background-color: #dc3e3e;
                                                color: #fff;
                                                font-size: 11px;
                                                padding: 2px 6px;
                                                border-radius: 10px;
                                            ">

                                            {{ $row->comments->whereNull('admin_read_at')->where('type','admin')->count()  }}

                                            </span>
                                        @endif
                                    @elseif(auth()->user()->user_type == 2)
                                        @if($row->comments->whereNull('client_read_at')->where('type','client')->count() > 0)
                                            <span style="
                                                position: absolute;
                                                top: -8px;
                                                right: -10px;
                                                background-color: #dc3e3e;
                                                color: #fff;
                                                font-size: 11px;
                                                padding: 2px 6px;
                                                border-radius: 10px;
                                            ">

                                                {{ $row->comments->whereNull('client_read_at')->where('type','client')->count()  }}

                                            </span>
                                        @endif
                                    @endif
                                </a>
                            </td>
                        </tr>
                        @endforeach
                        @else
                        <tr>
                            <td colspan="@if($user->user_type == 2) 7 @else 5 @endif" class="text-danger text-center">No data found!</td>
                        </tr>

                        @endif
                    </tbody>
                </table>
            </div>
           <div class="text-center pagination float-left ml-3 mt-2">
                {{ $support_token->appends(request()->all())->links() }}
             </div>
        </div>
      </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    $(function(){
        $(".read_at_update").click(function(){

            var id = $(this).data('id');

            var form_data = {
                _token: "{{ csrf_token() }}",
                'id': id,
            };

            if(id){
                $.post("{{ route('modal-post', ['name'=>'token_read_at_update']) }}", form_data, function(res){
                    // pop_up_msg(res.msg);

                }).fail(function(err){
                    pop_up_msg(err_msg(err), 'error');
                });
            }

        });
    });
</script>
@endpush
