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
        <h3 class="card-title btn btn2"> <!--Case List--> Total ({{count($case_infos)}})</h3>
    </div>
    <div class="col-md-6 text-right">
        <a href="{{url("dashboard/cort/report/pdf-download-court-report?court_id={$court_id}&category_id={$category_id}&status_id={$status_id}") }}" class="btn btn-danger btn-sm"  title="Download" >PDF Download</a>
    </div>
</div>
<div class="table-responsive mt-3">
    <table class="table table-bordered list_table"  id="user_table">
        <thead>
                <th>#</th>
                <th> Category/G.R. Case No</th>
                <th> Case No.</th>
                <th> Thana/District</th>
                <th> Court </th>
                <th>  Date </th>
                <th> Client </th>
                <th> Other side </th>
                <th> Mobile No. </th>
                <th> Next Date </th>
                <th> Status </th>
        </thead>
        <tbody>
            @if(count($case_infos) > 0)
            @foreach($case_infos as $key=>$row)
            <tr>
                <td>{{ $page_sl->sl($key) }}</td>

                <td>{{ $row->category->case_category ?? "" }}
                    @if($row->gr_case_no)
                        <span class="label_badge_radius mt-1 tooltips" style="background-color: #175653; color: rgb(244, 252, 244); font-size: 12px;padding: 3px 8px; border-radius: 20px;" title="G.R Case No">{{ $row->gr_case_no }}</span>
                    @endif
                </td>
                <td>

                    {{ $row->case_number }}
                   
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
                <td>{{ optional($row->court)->court_name ?? "" }}</td>
                <td style="font-size: 11px; width:8%;" >{{ $row->case_date }}</td>
                <td>{{ $row->client_name }}</td>
                <td>{{ $row->other_side }}</td>
                <td style="font-size: 11px; width:8%;">{{ $row->mobile_no }}</td>
                <td style="font-size: 11px; width:8%;">@if(!empty($row->next_date)) {{ date('d-m-Y', strtotime($row->next_date))}} @endif</td>
                <td>{{ $row->status_name->name ?? "" }}</td>
            </tr>
            @endforeach
            @else
            <tr><td colspan="11" class="text-center text-danger">No data found!.</td></tr>
            @endif
        </tbody>
    </table>
</div>

<div class="text-center pagination float-left ml-3" id="cort_pagination">
    {{ $case_infos->appends(request()->all())->links() }}
 </div>


@endsection

<script>
    $(function(){
        //$('.page-link').on('click',function(ev) {
        $('#cort_pagination .page-link').on('click',function(ev) {
            ev.preventDefault();
            $('#court_report_load').load($(this).attr('href'));
        });
    });
</script>
