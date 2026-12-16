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
                    <h4 class=" mb-3" style="font-weight:bold !important; margin: 0px; color: #141639c4;"> Login Logs</h4>
                </div>
              </div>
            <div class="table-responsive mt-3">
                <table class="table table-bordered list_table" style="margin: 0px;">
                    <thead>
                        <tr>
                            <th width="5%">Sl</th>
                            <th>User Details</th>
                            <th>Login At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($logs->isNotEmpty())
                        @foreach($logs as $key=>$row)
                        <tr>
                            <td>{{ $page_sl->sl($key) }}</td>
                            <td>
                                <strong style="color: #555;">{{ optional($row->added_by)->title ?? '' }} {{ optional($row->added_by)->name ?? '' }}</strong>

                                <br>
                                {{ optional($row->added_by)->phone ?? '' }}
                                @if($row->device_check == 'mobile')
                                    <i class="fa fa-mobile tooltips mt-2" title="Mobile App"></i>
                                @else
                                    <i class="fa fa-globe tooltips mt-2" title="Web"></i>
                                @endif
                            </td>
                            <td>{{ \Carbon\Carbon::parse($row->login_at)->timezone('Asia/Dhaka')->format('d-m-Y h:i A') }}</td>
                        </tr>
                        @endforeach
                        @else
                        <tr>
                            <td colspan="3" class="text-danger text-center">No data found!</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
           <div class="text-center pagination float-left ml-3 mt-2">
                {{ $logs->appends(request()->all())->links() }}
             </div>
        </div>
      </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    $(function(){
       
    });
</script>
@endpush
