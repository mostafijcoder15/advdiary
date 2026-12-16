@extends('admin.sub_contents.base')
@section('main')
<style>
    #department .pagination .page-item .page-link {
        padding: 4px 8px !important;
       font-size: 12px !important;
    }
</style>
<div class="col-md-12 d-flex mt-3">
    <div class="col-md-6">
        <h3 class="card-title btn btn2"> Total ({{count($all_case_fileter)}})</h3>
    </div>
    <div class="col-md-6 text-right">
        <a href="{{ route('case-filtering-report-download-pdf', ['mobile_no' => $mobile_no, 'case_no' => $case_no]) }}" class="btn btn-danger btn-sm"  title="Download" >PDF Download</a>
    </div>
</div>
<div class="table-responsive mt-3">
    <table class="table table-bordered list_table"  id="user_table">
        <thead>
            <th style="width:4%;">#</th>
            <th style="width:12%;"> Category/ G.R. Case No </th>
            <th style="width:12%;"> <!--মামলা নাম্বার--> Case No. </th>
            <th style="width:9%;"> <!--মামলা নাম্বার--> Thana/District </th>
            <th style="width:12%;"> <!--কোর্টের নাম-->  Court </th>
            <th style="width:8%;"> <!--তারিখ --> Date  </th>
            <th style="width:10%;"> <!--ক্লায়েন্টের নাম-->  Client </th>
            <th style="width:8%;"> <!--অপর পক্ষ-->  Other side  </th>
            <th style="width:7%;"> <!--মোবাইল নাম্বার-->  Mobile No. </th>
            <th style="width:8%;"> <!--পরবর্তী তারিখ-->  Next Date </th>
            <th style="width:10%;"> <!--স্ট্যাটাস-->  Fixed For/Step </th>

        </thead>

        <tbody>
            @if(count($all_case_fileter) > 0)
                @foreach($all_case_fileter as $key=>$row)
                    <tr>
                        <td>{{ $page_sl->sl($key) }}</td>
                        <td>{{ $row->category->case_category ?? "" }}
                            @if($row->gr_case_no)
                            <br>
                            <br>
                                <span class="label_badge_radius mt-1 tooltips" style="background-color: #175653; color: rgb(244, 252, 244); font-size: 12px;padding: 3px 8px; border-radius: 20px;" title="G.R Case No">{{ $row->gr_case_no }}</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('case.report.details',$row->id) }}" data-toggle="tooltip"  title="Details" >
                            {{ $row->case_number }}
                            </a>
                            <br>
                            <span style="color: #463993; font-weight:600;">{{ optional($row->client)->title ?? '' }}  {{ optional($row->client)->name ?? '' }}</span>
                        </td>
                        <td>
                            @if($row->thana_id && $row->thana)
                                <span class="badge bg-light text-dark mr-1">
                                    Thana: {{ $row->thana->name }}
                                </span>
                            @endif
                            @if($row->district_id && $row->district)
                                <br>
                                <span class="badge bg-light text-dark mb-1 mr-1">
                                    District: {{ $row->district->name }}
                                </span>
                            @endif
                        </td>
                        <td>
                            {{ optional($row->court)->court_name ?? '' }}

                        </td>
                        </td>
                        <td style="font-size: 11px;" >{{ $row->case_date }}</td>
                        <td>{{ $row->client_name }}</td>
                        <td>{{ $row->other_side }}</td>
                        <td style="font-size: 11px;">
                            {{$row->mobile_no}}
                        </td>
                        <td style="font-size: 11px;">@if(!empty($row->next_date)) {{ date('d-m-Y', strtotime($row->next_date))}} @endif </td>
                        <td>
                            @php
                                $nextDateCase = App\Models\CaseNextSchedule::with('fixed_step')
                                        ->where('case_registration_id', $row->id)
                                        ->orderByDesc('next_date')
                                        ->first();
                            @endphp
                            @if($nextDateCase)
                                {{ optional(optional($nextDateCase)->fixed_step)->fixed_for ?? '' }}
                            @endif
                        </td>
                    </tr>
                @endforeach
            @else
                <tr><td colspan="11" class="text-center text-danger">No case found!.</td></tr>
            @endif
        </tbody>

    </table>
</div>


<div class="text-center pagination float-left ml-3" id="case_pagination">
    {{ $all_case_fileter->appends(request()->all())->links() }}
 </div>


@endsection

<script>
    $(function(){
        //$('.page-link').on('click',function(ev) {
        $('[data-toggle="tooltip"]').tooltip();

        $('#case_pagination .page-link').on('click',function(ev) {
            ev.preventDefault();
            $('#all_case_filtering_report').load($(this).attr('href'));
        });

    });
</script>
