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

    <!-- Notice Board End -->
    @if(Auth::user()->user_type == 1)
      @if(Auth::user()->new_subscriber_status == 0)

        <div class="col-md-12 my-2">
            <div class="subscription-alert-box">
                <div class="d-flex align-items-center me-3">
                <i class="fa fa-cog subscription-alert-icon"></i>
                </div>
                <div class="subscription-alert-message">
                   New Subscription Alert - You haven't subscribed yet. Please subscribe to access the service.
                </div>
                <div class="subscription-alert-button-group ms-3">
                <form id="package-form4343" action="{{ route('bkash-subscriber-payment') }}" method="GET" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <input type="hidden" name="subscriber_fees" value="1000">
                    <button type="submit" class="subscription-alert-btn">👉 Subscribe Now <span class="subscription-alert-badge">1000 TK</span></button>
                </form>
                </div>
            </div>
        </div>

      @endif

      @if(Auth::user()->banner_status == 1)
        <div class="col-md-12 my-2">
            <div class="subscription-alert-box">
                <div class="d-flex align-items-center me-3">
                <i class="fa fa-cog subscription-alert-icon"></i>
                </div>
                <div class="subscription-alert-message">
                    @php
                        $auth_user = Auth::user();
                        $current_package_price = optional($auth_user->user_current_package)->price ?? 0;
                    @endphp
                    Monthly Service Charge Alert - To keep your service running, make a payment of Tk {{ $current_package_price }}
                </div>
                <div class="subscription-alert-button-group ms-3">
                <form id="package-form4343" action="{{ route('bkash-monthly-payment') }}" method="GET" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <input type="hidden" name="monthly_fees" value="{{ $current_package_price }}">
                    <button type="submit" class="subscription-alert-btn">👉 Pay Now <span class="subscription-alert-badge">{{ $current_package_price }} TK</span></button>
                </form>
                </div>
            </div>
        </div>

      @endif

      @if(Auth::user()->yearly_payment_status == 1)

        <div class="col-md-12 my-2">
            <div class="subscription-alert-box">
                <div class="d-flex align-items-center me-3">
                <i class="fa fa-cog subscription-alert-icon"></i>
                </div>
                <div class="subscription-alert-message">
                   Yearly Subscription Renewal Alert - Your yearly subscription has expired. Please subscribe to continue enjoying the service.
                </div>
                <div class="subscription-alert-button-group ms-3">
                <form id="package-form4343" action="{{ route('bkash-yearly-payment') }}" method="GET" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <input type="hidden" name="yearly_fees" value="1000">
                    <button type="submit" class="subscription-alert-btn">👉 Pay Now <span class="subscription-alert-badge">1000 TK</span></button>
                </form>
                </div>
            </div>
        </div>

      @endif
    @endif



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
                    {{-- @if($total_upcoming_case > 0) --}}
                        <div class="item open_modal_page cusror" data-url="{{ route('modal-get',['name'=>'upcomming_case_list','user_id'=>$user_id]) }}" data-title="Upcoming Case List">
                            Total Upcoming Case
                            <span class="count red">
                                {{$total_upcoming_case ?? 0}}
                            </span>
                        </div>
                    {{-- @endif --}}

                    {{-- @if($total_pending_next_date > 0) --}}
                        <div class="item open_modal_page cusror" data-url="{{ route('modal-get',['name'=>'pending_next_date_case_list','user_id'=>$user_id]) }}" data-title="Pending Next Date Case List">
                            Total Pending Next Date
                            <span class="count red">
                                {{$total_pending_next_date ?? 0}}
                            </span>
                        </div>
                    {{-- @endif --}}
                    {{-- @if($today_case > 0) --}}
                        <div class="item open_modal_page cusror" data-url="{{ route('modal-get',['name'=>'today_case_list','user_id'=>$user_id]) }}" data-title="Taday Case List">
                            Today Cases
                            <span class="count red">
                                {{$today_case ?? 0}}
                            </span>
                        </div>
                    {{-- @endif --}}

                </div>
            </div>

            <div class="card">
              <div class="card-header">
                <div class="col-md-12">
                    <div class="col-md-4">
                        {{-- <h3 class="card-title btn2 label_badge_radius" style="font-size: 12px;padding: 4px 10px;">Total Cases ({{count($case_infos)}})</h3> --}}
                        <span class="card-title btn2 label_badge_radius open_modal_page" style="background-color:#2449a9 !important; padding: 6px 14px; cursor: pointer;" data-url="{{ route('modal-get',['name'=>'add_case']) }}" data-title="Add Case Entry Details" data-toggle="tooltip" title="Add Case" >Add Case</span>

                        <a class="card-title btn2 ml-2 label_badge_radius" href="{{ route('client-case-list-pdf.download'). '?' . http_build_query(request()->query()) }}" data-toggle="tooltip" title="Download" style="font-size: 15px;padding: 6px 14px; background-color:#4a91aa !important;">PDF</a>
                        <a class="card-title btn2 ml-2 label_badge_radius" href="{{ route('client-case-list-excel.download'). '?' . http_build_query(request()->query()) }}" data-toggle="tooltip" title="Download" style="font-size: 15px;padding: 6px 14px; background-color:#49a6c7 !important">Excel</a>
                    </div>
                    <div class="col-md-8 package_counters">
                        @php
                            $currentURL = \Request::fullUrl();
                            $parameters = [];
                            $parameters = (explode("?",$currentURL));

                            if(isset($parameters[1]) != null){
                                $param = $parameters[1];
                            }else{
                                $param ='';
                            }
                        @endphp
                        {{-- <a class="btn-warning mr-2 label_badge_radius" href="{{ route('client-case-list-pdf.download',$param) }}" data-toggle="tooltip" title="Download" style="font-size: 12px;padding: 4px 10px;">PDF Download</a> --}}
                        {{-- <a class="btn-warning mr-2 label_badge_radius" href="{{ route('client-case-list-pdf.download'). '?' . http_build_query(request()->query()) }}" data-toggle="tooltip" title="Download" style="font-size: 12px;padding: 4px 10px;">PDF Download</a> --}}
                        <div class="item">
                        Package
                            <span class="count red">
                                {{ $packageName ?? 'Free Trial' }}
                            </span>
                        </div>
                        {{-- <span class="label_badge_radius" style="background-color: #175653; color: rgb(244, 252, 244); font-size: 11px;padding: 4px 10px; margin-left: 10px;border-radius: 20px;">Package: {{ $packageName ?? 'Free Trial' }}</span> --}}
                        <div class="item">
                        Applications Limit
                            <span class="count red">
                                {{ $caseCount ?? '0' }}/{{ $packageLimit ?? '3' }}
                            </span>
                        </div>
                        {{-- <span class="label_badge_radius" style="background-color: #463993; color: rgb(244, 252, 244); font-size: 11px;padding: 4px 10px; margin-left: 10px;border-radius: 20px;">Applications Limit : {{ $caseCount ?? '0' }}/{{ $packageLimit ?? '3' }} </span> --}}
                         <span class="card-title btn2 label_badge_radius open_modal_page ml-2" data-url="{{ route('modal-get',['name'=>'upgrade_package']) }}" data-title="Upgrade your package" style="background-color:#9b143f !important; padding: 6px 14px; cursor: pointer;">Upgrade Package</span>
                    </div>

                    {{-- <div class="col-md-3 text-right">
                        @php
                            $currentURL = \Request::fullUrl();
                            $parameters = [];
                            $parameters = (explode("?",$currentURL));

                            if(isset($parameters[1]) != null){
                                $param = $parameters[1];
                            }else{
                                $param ='';
                            }
                        @endphp
                        <a class="btn btn-danger btn-xl mr-2" href="{{ route('client-case-list-pdf.download',$param) }}" data-toggle="tooltip" title="Download" >PDF Download</a>
                        <span class="btn btm-sm btn2 open_modal_page" data-url="{{ route('modal-get',['name'=>'add_case']) }}" data-title="Add Case Entry Details" data-toggle="tooltip" title="Add Case" style="float:right;">Add Case</span>

                    </div> --}}
                </div>
                {{-- <a href="{{url('dashboard/case/create-case')}}" class="btn btn2" style="float:right;"> <!--Add--> Add Case </a> --}}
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
                            @if(Auth::user()->current_user_pkg_id != 1)
                                <br>
                                <div class="pretty p-switch p-fill mt-2 text-center ml-1 tooltips" title="SMS Active/Inactive">
                                    <input type="checkbox"  class="sms_status" data-id="{{ $row->id }}" {{$row->sms_status == 1 ? 'checked' : ''}}/>
                                    <div class="state p-danger">
                                        <label>SMS</label>
                                    </div>
                                </div>
                                @if($row->sms_status == 1)
                                <br>
                                    <div class="tooltips" style="font-size: 11px; margin-top:5px; font-weight: bold;display:inline-block;cursor: pointer; color:#ea2727;" title="SMS Block">SMS Block</div>
                                @endif
                            @endif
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

                            <span class="btn btn-info btn-sm open_modal_page" data-url="{{ route('modal-get',['name'=>'edit_case','id'=>$row->id]) }}" data-title="Edit Case" style="margin-bottom:3px;" data-toggle="tooltip" title="Edit Case"><i class="fa fa-edit"></i></span>
                            <a href="{{ route('case.delete',$row->id) }}" data-toggle="tooltip" title="Delete Case" class="btn btn-danger btn-sm" id="delete" style="margin-bottom:3px;" title="Delete Case"> <i class="fa fa-trash"></i> </a>


                            @if(
                                // $row->status == 5 ||
                                // $row->status == 6 ||
                                // $row->status == 7 ||
                                Auth::user()->monthly_payment_status == 0 ||

                                (
                                    Auth::user()->current_user_pkg_id != 1 && $caseCount > $packageLimit

                                ) ||

                                (
                                    Auth::user()->yearly_payment_status == 1 && now()->day >= 5
                                ) ||

                                (
                                    $caseCount >= 3 && Auth::user()->new_subscriber_status == 0
                                )
                            )

                                <a href="{{ route('case.next_date',$row->id) }}" data-toggle="tooltip" class="btn btn-success btn-sm disabled-link" title="Next Date" style="margin-bottom:3px;"> <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right-circle-fill" viewBox="0 0 16 16">
                                    <path d="M8 0a8 8 0 1 1 0 16A8 8 0 0 1 8 0zM4.5 7.5a.5.5 0 0 0 0 1h5.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5H4.5z"/>
                                    </svg>
                                </a>

                            @else

                                <span  class="btn btn-success btn-sm open_modal_page" data-url="{{ route('modal-get',['name'=>'add_next_date','id'=>$row->id]) }}" data-title="Add Case Next Date" style="margin-bottom:3px;" data-toggle="tooltip" title="Next Date"> <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right-circle-fill" viewBox="0 0 16 16">
                                    <path d="M8 0a8 8 0 1 1 0 16A8 8 0 0 1 8 0zM4.5 7.5a.5.5 0 0 0 0 1h5.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5H4.5z"/>
                                    </svg>
                                </span>
                            @endif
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

            // $('.next_date').flatpickr({
            //     dateFormat:'d-m-Y',
            //     mode:'range',
            // });

           $(".sms_status").on('change', function(){
                var self = $(this);
                var case_id = self.data('id');
                var current_val = self.prop('checked'); // true or false
                var checked_val = current_val ? 1 : 0;

                var form_data = {
                    _token: "{{ csrf_token() }}",
                    'case_id': case_id,
                    'checked_val': checked_val
                };

                Swal.fire({
                    title: 'Are you sure?',
                    text: "Do you want to change SMS status?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes!',
                    cancelButtonText: 'Cancel!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.post("{{ route('modal-post', ['name'=>'sms_status_change']) }}", form_data, function(res){
                            pop_up_msg(res.msg);
                            window.location.reload();
                        }).fail(function(err){
                            pop_up_msg(err_msg(err), 'error');
                        });
                    } else {
                        // Restore previous checked state
                        self.prop('checked', !current_val);
                    }
                });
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
