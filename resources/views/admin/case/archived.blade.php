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

    /*Bkash Payment */
    .bkash-btn {
        background-color: #e2136e;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        font-size: 18px;
        cursor: pointer;
        display: inline-block;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .bkash-btn:hover {
        background-color: #c10f5d;
    }

    .bkash-btn img {
        vertical-align: middle;
        width: 24px;
        margin-right: 8px;
    }

    .label_badge_radius {
        border-radius: 20px;
        padding: 1px 10px;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.3;
        letter-spacing: .2px;
        display: inline-block;
    }

    .list_counters {
        display: flex;
        width: fit-content;
        flex-flow: wrap;
        margin-bottom: 15px;
    }

    .list_counters .item {
        background: #2449a9;
        color: #fff;
        font-size: 1rem;
        border-radius: 0.25rem;
        padding: 0 .95rem;
        font-weight: 700;
        margin: 0 1rem 0 0;
        display: flex;
        align-items: center;
        width: max-content;
        padding-right: 0;
        border: 1px solid #8b83cf4d;
    }

    .list_counters .item .count {
        background: #e5e4f2;
        border-radius: 0.25rem;
        padding: 0.43rem 0.98rem;
        font-size: 1rem;
        font-weight: 600;
        line-height: 1.1rem;
        display: inline-block;
        margin-left: .5rem;
    }



    .list_counters .item .count.red
    {
        background: #fceaea;
        color: #ea5455;
    }


    .package_counters {
        display: flex;
        width: fit-content;
        flex-flow: wrap;
        margin-bottom: 15px;
    }

    .package_counters .item {
        background: #366da0;
        color: #fff;
        font-size: 1rem;
        border-radius: 0.25rem;
        padding: 0 .95rem;
        font-weight: 700;
        margin: 0 1rem 0 0;
        display: flex;
        align-items: center;
        width: max-content;
        padding-right: 0;
        border: 1px solid #8b83cf4d;
    }

    .package_counters .item .count {
        background: #e5e4f2;
        border-radius: 0.25rem;
        padding: 0.43rem 0.98rem;
        font-size: 1rem;
        font-weight: 600;
        line-height: 1.1rem;
        display: inline-block;
        margin-left: .5rem;
    }



    .package_counters .item .count.red
    {
        background: #fceaea;
        color: #ea5455;
    }


    .cusror{
        cursor: pointer;
    }

    .custom-badge {
        background-color: #3c4a97;
        color: #f4fcf4;
        padding: 3px 10px;
        font-size: 12px;
        border-radius: 20px;
        display: inline-block;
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
            {{-- <h5 class="text-dark">Case Filtering</h2> --}}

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
                            <label class="form-label" style="color: white; font-size:12px;">Next Date</label>
                            <div class="input-group input-daterange" style="height: 33px;">
                                <input type="text" name="from" value="{{old('from')}}" placeholder="Select Date.." class="form-control flatpickr flatpickr-input">
                                <div class="input-group-addon">to</div>
                                <input type="text" name="to" value="{{old('to')}}" placeholder="Select Date.." class="form-control" id="secondRangeInput">
                            </div>
                        </div>
                    </div>

                </div>
                <div class="row">
                    <div class="col-md-12" style="background-color:#eaeded; border-radius: 0px 0px 5px 5px;">
                        <div class="mb-4" style="margin-top:10px;">
                            <div class="text-right">
                                <a href="{{url('/dashboard/case')}}" class="btn btncl" id="btncl"><i class="fa fa-refresh">Cancel</i></a>
                                <button type="submit" class="btn btn2 submit_button" id="submit_button">search</button>
                            </div>
                        </div>
                    </div>
                </div>

            </form>

            <div class="col-md-12 mt-2 d-flex">
                <div class="col-md-5 page_title">
                    <h4 class=" mb-3" style="font-weight:bold !important; margin: 0px; color: #141639c4;">Total Case <span style="border-radius: 5px; padding: 5px 10px; background-color: #6b6f6d; color: #ffffff; font-weight: 500; font-size: 14px; margin-left: 10px;">{{count($case_infos)}}</span></h4>
                </div>
                <div class="col-md-7 list_counters" style="margin-left:8% !important;">
                </div>
            </div>

            <div class="card">
              <div class="card-header">
                <div class="col-md-12">
                    <div class="col-md-6">
                        <a class="card-title btn2 ml-2 label_badge_radius" href="{{ route('archived-case-list-pdf'). '?' . http_build_query(request()->query()) }}" data-toggle="tooltip" title="Download" style="font-size: 15px;padding: 6px 14px; background-color:#4a91aa !important;">PDF</a>
                        <a class="card-title btn2 ml-2 label_badge_radius" href="{{ route('archived-case-list-excel'). '?' . http_build_query(request()->query()) }}" data-toggle="tooltip" title="Download" style="font-size: 15px;padding: 6px 14px; background-color:#49a6c7 !important">Excel</a>
                    </div>
                    <div class="col-md-6 package_counters">

                    </div>
                </div>

              </div>
                <div class="table-responsive mt-3">
                <table class="table table-bordered list_table"  style="table-layout:fixed;">
                    <thead>
                        <th style="width:4%;">#</th>
                        <th style="width:10%;"> <!--মামলা নাম্বার--> Category/ G.R. Case No </th>
                        <th style="width:8%;"> <!--মামলা নাম্বার--> Case No. </th>
                        <th style="width:8%;"> <!--মামলা নাম্বার--> Thana/District </th>
                        <th style="width:9%;"> <!--কোর্টের নাম-->  Court </th>
                        <th style="width:8%;"> <!--তারিখ --> Date  </th>
                        <th style="width:8%;"> <!--ক্লায়েন্টের নাম-->  Client </th>
                        <th style="width:8%;"> <!--অপর পক্ষ-->  Other side  </th>
                        <th style="width:9%;"> <!--মোবাইল নাম্বার-->  Mobile No. </th>
                        <th style="width:8%;"> <!--পরবর্তী তারিখ-->  Next Date </th>
                        <th style="width:8%;"> <!--স্ট্যাটাস-->  Fixed For/Step </th>
                        <th style="width:8%;"> <!--একশন-->  Action</th>
                    </thead>
                    <tbody>
                        @if(count($case_infos) > 0)
                        @foreach($case_infos as $key=>$row)
                        <tr>
                        <td class="text-center">
                            {{ $page_sl->sl($key) }}

                        </td>
                        <td>
                            <div class="fw-semibold">
                                {{ $row->category->case_category ?? '' }}
                            </div>

                            @if($row->gr_case_no)
                                <span
                                    class="custom-badge mt-2"
                                    title="G.R Case No"
                                    style="font-size: 12px;"
                                >
                                    {{ $row->gr_case_no }}
                                </span>
                            @endif
                        </td>

                        <td>{{ $row->case_number }}</td>
                       <td>
                            @if($row->thana_id && $row->thana)
                                <div class="mb-1">
                                    <i class="fas fa-user-shield text-primary me-1"></i>
                                    <strong>Thana:</strong> {{ $row->thana->name }}
                                </div>
                            @endif

                            @if($row->district_id && $row->district)
                                <div>
                                    <i class="fas fa-map-marker-alt text-danger me-1"></i>
                                    <strong>District:</strong> {{ $row->district->name }}
                                </div>
                            @endif
                        </td>

                        <td>
                            {{ optional($row->court)->court_name ?? '' }}
                        </td>
                        <td style="font-size: 11px; width:8%;" >{{ $row->case_date }}</td>
                        <td>{{ $row->client_name }}</td>
                        <td>{{ $row->other_side }}</td>

                        <td style="font-size: 11px; width:9%;">
                            {{ $row->mobile_no }}
                        </td>
                        <td style="font-size: 11px; width:8%;">@if(!empty($row->next_date)){{ date('d-m-Y', strtotime($row->next_date))}} @endif</td>

                        <td>
                            @php
                                $nextDateCase = App\Models\CaseNextSchedule::with('fixed_step')->where('case_registration_id', $row->id)
                                        ->orderByDesc('next_date')
                                        ->first();
                            @endphp
                            @if($nextDateCase)
                                {{ optional(optional($nextDateCase)->fixed_step)->fixed_for ?? '' }}
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('case.details',$row->id) }}" data-toggle="tooltip" class="btn btn-primary btn-sm"  title="Details" > <i class="fa fa-info-circle" aria-hidden="true"></i>
                            </a>
                            <a href="{{ route('clientreportpdf.download', $row->id) }}" id="pdfdownload" class="btn btn-info btn-sm pdfdownload" style="margin-top:0px;margin-left:7px" data-toggle="tooltip" title="PDF"> <i class="fa fa-download"></i> </a>
                        </td>

                        </tr>
                        @endforeach
                        @else
                            <tr><td colspan="12" class="text-center text-danger">No data found!.</td></tr>
                        @endif
                    </tbody>
                </table>

                <div class="text-center pagination float-left ml-3">
                    {{ $case_infos->appends(request()->all())->links() }}
                 </div>

                </div>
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
        $(function(){
            $('[data-toggle="tooltip"]').tooltip();
        });

        $(document).ready(function(){
            $('.input-daterange input').flatpickr({
                dateFormat:'d-m-Y',
                disableMobile: "true",
                "plugins": [new rangePlugin({ input: "#secondRangeInput"})]
            });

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
