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

    .input-group-addon {
        background-color: #f6f8fa;
        border-color: rgba(197, 214, 222, .7);
        font-size: 1rem;
        font-weight: 600;
        color: #6c7a86;
        padding: 0.5rem 0.75rem;
        margin-bottom: 0;
        border: 1px solid rgba(0,0,0,.15);
        line-height: 1.25;
        white-space: nowrap;
        vertical-align: middle;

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
          <div class="col-12">
            <form method="GET" action="{{ url()->current() }}" >
                <div class="row" style="padding: 10px; background-color: #16183f69; border-radius: 5px 5px 0px 0px;">
                    <div class="col-md-4">
                        <div class="mb-1">
                                <label class="form-label" for="search_text" style="color: white; font-size:12px;">Name / Mobile or Case No.</label>
                            <div class="form-icon position-relative">
                                <input type="text" for="search_text" name="search_text" value="{{ old('search_text') }}" placeholder="Please search Name/ Mobile or Case No." id="search_text" class="form-control ps-2">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                            <div class="mb-1">
                                <label class="form-label" for="" style="color: white; font-size:12px;">Category</label>
                            <div class="form-icon position-relative">
                                <select name="category_id" id="category_id" class="form-control frm">
                                    <option disabled="" selected="" value="">Choose one</option>
                                    @foreach($categories as $row)
                                    <option value="{{ $row->id }}" @if($row->id ==old('category_id')) selected @endif>{{ $row->case_category }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-1">
                            <label class="form-label" for="" style="color: white; font-size:12px;">Status</label>
                        <div class="form-icon position-relative">
                            <select name="status_id" id="status_id" class="form-control frm">
                                <option disabled="" selected="">Choose one</option>
                                @foreach($statuses as $row)
                                <option value="{{ $row->id }}" @if($row->id ==old('status_id')) selected @endif>{{ $row->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                    <div class="col-md-3">
                        <div class="mb-1">
                                <label class="form-label" style="color: white; font-size:12px;">Date</label>
                            {{-- <div class="form-icon position-relative">
                                <input type="text" class="form-control next_date" name="next_date" id="next_date" placeholder="Date Range"  autocomplete="off" value="{{old('next_date')}}">
                            </div> --}}
                            <div class="input-group input-daterange" style="height: 33px;">
                                <input type="text" name="from" value="{{old('from')}}" placeholder="Select Date.." class="form-control flatpickr flatpickr-input">
                                <div class="input-group-addon">to</div>
                                <input type="text" name="to" value="{{old('to')}}" placeholder="Select Date.." class="form-control" id="secondRangeInput">
                            </div>
                        </div>
                    </div>

                </div>
                <div class="row">
                    <div class="col-md-12" style="background-color:white; border-radius: 0px 0px 5px 5px;">
                        <div class="mb-4" style="margin-top:10px;">
                            <div class="text-right">
                                <a href="{{url('/dashboard/case')}}" class="btn btncl" id="btncl"><i class="fa fa-refresh">Cancel</i></a>
                                <button type="submit" class="btn btn2 submit_button" id="submit_button">search</button>
                            </div>
                        </div>
                    </div>
                </div>

            </form>

            <div class="card">
              <div class="card-header">
                <h3 class="card-title btn btn2"> <!--Case List--> Total Cases ({{count($case_infos)}})</h3>

                <a href="{{url('dashboard/case/create-case')}}" class="btn btn2" style="float:right;"> <!--Add--> Add Case </a>

              </div>

              <!-- /.card-header -->
                {{-- <div class="card-body"> --}}
            <div class="table-responsive mt-3">
                <table class="table table-bordered list_table"  id="order_table">
                    <thead>
                        <th>#</th>
                        <th> <!--মামলা নাম্বার--> Category </th>
                        <th> <!--মামলা নাম্বার--> Case No. </th>
                        <th> <!--তারিখ --> Date  </th>
                        <th> <!--ক্লায়েন্টের নাম-->  Client </th>
                        <th> <!--অপর পক্ষ-->  Other side  </th>
                        <th> <!--কোর্টের নাম-->  Court </th>
                        <th> <!--মোবাইল নাম্বার-->  Mobile No. </th>
                        <th> <!--পরবর্তী তারিখ-->  Next Date </th>
                        <th> <!--স্ট্যাটাস-->  Status </th>
                        <th> <!--একশন-->  Action</th>
                    </thead>
                    <tbody>
                        @if(count($case_infos) > 0)
                        @foreach($case_infos as $key=>$row)
                        <tr>
                        <td>{{ $page_sl->sl($key) }}</td>
                        <td>{{ $row->category->case_category ?? "" }}</td>
                        <td>{{ $row->case_number }}</td>
                        <td style="font-size: 11px; width:8%;" >{{ $row->case_date }}</td>
                        <td>{{ $row->client_name }}</td>
                        <td>{{ $row->other_side }}</td>
                        <td>{{ $row->cort_name }}</td>
                        <td style="font-size: 11px; width:8%;">{{ $row->mobile_no }}</td>
                        <td style="font-size: 11px; width:8%;">@if(!empty($row->next_date)){{ date('d-m-Y', strtotime($row->next_date))}} @endif</td>
                        <td>{{ $row->status_name->name ?? "" }}</td>
                        <td>
                            <a href="{{route('case.edit', $row->id) }}" class="btn btn-info btn-sm" title="Edit Case" style="margin-bottom:3px;"> <i class="fa fa-edit"></i> </a>
                            <a href="{{ route('case.delete',$row->id) }}" class="btn btn-danger btn-sm" id="delete" style="margin-bottom:3px;" title="Delete Case"> <i class="fa fa-trash"></i> </a>

                            @if($row->status == 5 || $row->status == 6 || $row->status == 7 )
                            <a href="{{ route('case.next_date',$row->id) }}" class="btn btn-success btn-sm disabled-link" title="Next Date" style="margin-bottom:3px;"> <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right-circle-fill" viewBox="0 0 16 16">
                                <path d="M8 0a8 8 0 1 1 0 16A8 8 0 0 1 8 0zM4.5 7.5a.5.5 0 0 0 0 1h5.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5H4.5z"/>
                                </svg>
                            </a>
                            @else
                            <a href="{{ route('case.next_date',$row->id) }}" class="btn btn-success btn-sm" title="Next Date" style="margin-bottom:3px;"> <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right-circle-fill" viewBox="0 0 16 16">
                                <path d="M8 0a8 8 0 1 1 0 16A8 8 0 0 1 8 0zM4.5 7.5a.5.5 0 0 0 0 1h5.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5H4.5z"/>
                                </svg>
                            </a>
                            @endif
                            <a href="{{ route('case.details',$row->id) }}" class="btn btn-primary btn-sm"  title="Details" > <i class="fa fa-info-circle" aria-hidden="true"></i>
                            </a>
                            <a href="{{ route('clientreportpdf.download', $row->id) }}" id="pdfdownload" class="btn btn-info btn-sm pdfdownload" style="margin-top:0px;margin-left:7px" title="PDF"> <i class="fa fa-download"></i> </a>
                        </td>

                        </tr>
                        @endforeach
                        @else
                        <tr><td colspan="11" class="text-center text-danger">No data found!.</td></tr>
                        @endif
                    </tbody>
                </table>

                <div class="text-center pagination float-left ml-3">
                    {{ $case_infos->appends(request()->all())->links() }}
                 </div>

            </div>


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
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/rangePlugin.js"></script>
    <script>


        $(document).ready(function(){
            $('.input-daterange input').flatpickr({
                dateFormat:'d-m-Y',
                "plugins": [new rangePlugin({ input: "#secondRangeInput"})]
            });

            // $('.next_date').flatpickr({
            //     dateFormat:'d-m-Y',
            //     mode:'range',
            // });
        });
    </script>

    <script src="{{asset('dist/js/banglafont.js')}}"></script>


<script>
pdfMake.fonts = {
                Roboto: {
                    normal: 'Roboto-Regular.ttf',
                    bold: 'Roboto-Medium.ttf',
                    italics: 'Roboto-Italic.ttf',
                    bolditalics: 'Roboto-MediumItalic.ttf'
                },
                nikosh: {
                    normal: "NikoshBAN.ttf",
                    bold: "NikoshBAN.ttf",
                    italics: "NikoshBAN.ttf",
                    bolditalics: "NikoshBAN.ttf"
                }
            };
</script>

    @endpush
