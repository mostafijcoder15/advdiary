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
        background: #ffffff;
    }
    .list_table thead tr th {
        padding: 11px 6px 10px!important;
    }

    tbody, td, tfoot, th, thead, tr {
        border-color: inherit;
        border-style: dashed;
        border-width: 0;
    }
    #submit_button {
        background-color: #141639c4;
        border-width: 1px;
        border-color: #141639c4;
        color: #fff;
        border-radius: 30px;
        padding: 6px 11px;
        height: 28px;
        font-size: 14px;
        line-height: 1;
        font-weight: 600;
    }

    #submit_button:hover {
        background-color: #fff;
        border-color: #141639c4;
        color: #141639c4;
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
    #btncl {
        background-color: #ffd30bc4;
        border-width: 1px;
        border-color: #ffd30bc4;
        color: #fff;
        border-radius: 30px;
        padding: 6px 11px;
        height: 28px;
        font-size: 14px;
        line-height: 1;
        font-weight: 600;
    }
</style>

    @section('admin')

    <section class="content-header">
        <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-12">
            @include('admin.settings_tab.report_tab_list')
        </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">

                {{-- <form method="GET" action="{{ url()->current() }}" > --}}
                    <div class="row" style="padding: 10px; background-color: #16183f69; border-radius: 5px 5px 0px 0px;">
                        <div class="col-md-6">
                                <div class="mb-1">
                                <label class="form-label" for="" style="color: white; font-size:12px;">Mobile No</label>
                                <div class="form-icon position-relative">
                                    <input type="text" class="form-control frm" name="mobile_no" id="mobile_no" value="{{ old('mobile_no') }}" placeholder="Mobile No">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                                <div class="mb-1">
                                <label class="form-label" for="" style="color: white; font-size:12px;">Case No</label>
                                <div class="form-icon position-relative">
                                    <input type="text" class="form-control frm" name="case_no" id="case_no" value="{{ old('case_no') }}" placeholder="Case No (ex: 100/2025)">
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-md-12" style="background-color:white; border-radius: 0px 0px 5px 5px;">
                            <div id="msg_alert" style="color:rgb(255, 0, 0);"></div>
                            <div class="mb-4" style="margin-top:10px;">
                                <div class="text-right">
                                    <a href="{{url('/dashboard/case-filter-report')}}" class="btn btncl" id="btncl"><i class="fa fa-refresh">Cancel</i></a>
                                    <span  class="btn btn2" id="submit_button">search</span>
                                </div>
                            </div>
                        </div>
                    </div>

                {{-- </form> --}}
              <!-- /.card-header -->
              {{-- <div class="card-body"> --}}
                <div id="all_case_filtering_report"></div>

              {{-- </div> --}}
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </section>

    @endsection

    @push('scripts')
    <script>
    $(function(){
        $('#submit_button').on('click', function(){
            var mobile_no = $("#mobile_no").val();
            var case_no = $("#case_no").val();

            var obj ={
                'mobile_no':mobile_no,
                'case_no':case_no,
            }

            var form_data =$.param(obj);
            var url = "{{ route('sub-content', ['name'=>'all_case_filtering_report']) }}?"+form_data;
            if(mobile_no !='' || case_no !=''){
                fetch_sub_content(
                    '#all_case_filtering_report',url
                );

            }

        });
    });
    </script>


    <script src="{{asset('dist/js/banglafont.js')}}"></script>

@endpush
