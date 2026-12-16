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
        <a href="{{url("dashboard/client/report/pdf-download-admin-client-report?client_id={$client_id}&category_id={$category_id}&status_id={$status_id}") }}" class="btn btn-danger btn-sm"  title="Download" >PDF Download</a>
    </div>
</div>
<div class="table-responsive mt-3">
    <table class="table table-bordered list_table"  id="user_table">
        <thead>
            <th style="width:4%;">#</th>
            <th style="width:10%;"> <!--মামলা নাম্বার-->Case Category/ G.R. Case No </th>
            <th style="width:8%;"> <!--মামলা নাম্বার--> Case No. </th>
            <th style="width:8%;"> <!--মামলা নাম্বার--> Thana/District </th>
            <th style="width:11%;"> <!--কোর্টের নাম-->  Court </th>
            <th style="width:8%;"> <!--তারিখ --> Fixed For/Step  </th>
            <th style="width:10%;"> <!--ক্লায়েন্টের নাম-->  Client </th>
            <th style="width:8%;"> <!--অপর পক্ষ-->  Other side  </th>
            <th style="width:7%;"> <!--মোবাইল নাম্বার-->  Mobile No. </th>
            <th style="width:8%;"> <!--পরবর্তী তারিখ-->  Next Date </th>
            <th style="width:9%;"> <!--স্ট্যাটাস-->  Status </th>
            <th style="width:8%;"> <!--একশন-->  Action</th>
        </thead>

        <tbody>
            @if(count($case_infos) > 0)
            @foreach($case_infos as $key=>$row)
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
            <td>
                {{ optional($row->court)->court_name ?? '' }}

            </td>
            <td style="font-size: 11px;" >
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
            <td>
                {{ $row->client_name }}
                 <br>
                {{-- {{ $row->case_date }} --}}
                Reg: {{ date('d-m-Y', strtotime($row->case_date))}}
            </td>
            <td>{{ $row->other_side }}</td>
            <td style="font-size: 11px;">
                {{$row->mobile_no}}
            </td>
            <td style="font-size: 11px;">@if(!empty($row->next_date)) {{ date('d-m-Y', strtotime($row->next_date))}} @endif </td>
            <td>
                @if(Auth()->user()->user_type == 2)
                <select class="form-control form-control-sm case_status" name="case_status" id="assigned_to" data-id="{{$row->id}}" >
                    <option value="" selected="" disabled="">Select</option>
                    @foreach($case_status as $cs)
                    <option value="{{ $cs->id }}"  @if($cs->id ==$row->status){{'selected'}}@endif >{{ $cs->name }}</option>
                    @endforeach
                </select>
                @else
                {{ $row->status_name->name ?? "" }}
                @endif
            </td>
            <td>
                <a href="{{ route('clientreportpdf.download', $row->id) }}" id="pdfdownload" class="btn btn-info btn-sm pdfdownload" title="PDF"> <i class="fa fa-download"></i> </a>
            </td>
            </tr>
            @endforeach
            @else
            <tr><td colspan="11" class="text-center text-danger">No data found!.</td></tr>
            @endif
        </tbody>

    </table>
</div>


<div class="text-center pagination float-left ml-3" id="client_pagination">
    {{ $case_infos->appends(request()->all())->links() }}
 </div>


@endsection

<script>
    $(function(){
        //$('.page-link').on('click',function(ev) {
        $('[data-toggle="tooltip"]').tooltip();

        $('#client_pagination .page-link').on('click',function(ev) {
            ev.preventDefault();
            $('#client_report_load').load($(this).attr('href'));
        });


        $('.case_status').on('change', function(){
            var id = $(this).attr("data-id");
            var case_status =$(this).val();

            var form_data={
                _token: "{{ csrf_token() }}",
                id: id,
                case_status: case_status,
            }
            Swal.fire({
                title: "Are you sure?",
                text: "Do you want to change this status",
                icon: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                cancelButtonClass: "btn-info",
                confirmButtonText: "Yes",
                cancelButtonText: "No",

            }).then((result) => {

                if(result.isConfirmed){
                    $.post("{{ route('modal-post', ['name'=>'case_status_update']) }}",form_data
                    ).done(function(res){
                        pop_up_msg(res.msg);
                        //window.location.reload();
                    }).fail(function(err){
                        pop_up_msg(err_msg(err), 'error');
                    });
                }
            });

        });

    });
</script>
