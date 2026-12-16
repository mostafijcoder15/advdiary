@extends('admin.modal_pages.base')
<style>
    .listFlag{
        height: 20px;
        border-radius: 50%;
        width: 20px;
        margin-right: 5px;
    }

    .btn1{
        background-color: #141639c4 !important;
        color:white !important;
        border-radius: 20px;
        box-shadow:none !important;
    }
    .btn1:hover{
        background: #ffff !important;
        color: #141639c4 !important;
        border-radius: 20px;
        border: 1px solid #141639c4;
    }
    .clear-btn{
        border-radius: 18px 18px 18px 18px;
        color: white;
        font-weight: 700;
        height: 34px;
        margin-top: 5.5px;
        width: 5%;
        background-color: #ffbd59 !important;
        border: 1px solid #ffbd59;
    }
    .clear-btn:hover{
        border: 1px solid  #ffbd59;
        width: 5%;
        border-radius: 18px 18px 18px 18px;
        background-color: white !important;
        color: #ffbd59 !important;
        font-weight: 700;
        height: 34px;
        margin-top: 5.5px;
    }
</style>
@section('main')
<div class="container" style="background-color: white; border-radius: 6px;">
    <div class="row">
        <div class="col-md-12 text-right">
            
            @if($today_case->count() > 0)
                <a href="{{ route('todayCases.print') }}" title="Download" class="btn btn-primary">
                Download
            </a>
            @endif
        </div>
        <div class="col-md-12 p-3">
           <div class="row" id="ajax_upcoming_case_wrapper">
                <div class="table-responsive">
                    <table class="table table-bordered list_table">
                        <thead>
                            <tr>
                                <th>SL</th>
                                <th>Case No</th>
                                <th>Next Date</th>
                                <th>Court</th>
                                <th>Client Name</th>
                                <th>Mobile</th>
                                <th>Fixed For/Step</th>
                            </tr>
                        </thead>
                        @if($today_case->count() > 0)
                            @foreach($today_case as $key=>$row)
                                <tbody>
                                    <tr>
                                        <td style="font-size: 11px;">{{$page_sl->sl($key)}}</td>
                                        <td style="font-size: 11px;">{{$row->case_number}}</td>
                                        <td style="font-size: 11px;">
                                            @if($row->next_date) {{ date('d-m-Y', strtotime($row->next_date)) }} @endif
                                        </td>
                                        <td style="font-size: 11px;">{{$row->court ? $row->court->court_name : ''}}</td>
                                        <td style="font-size: 11px;">{{$row->client_name}}</td>
                                        <td style="font-size: 11px;">{{$row->mobile_no}}</td>
                                        <td style="font-size: 11px;">
                                            @php
                                                $nextDateCase = App\Models\CaseNextSchedule::with('fixed_step')->where('case_registration_id', $row->id)
                                                        ->orderByDesc('next_date')
                                                        ->first();
                                            @endphp
                                            @if($nextDateCase)
                                                {{ optional(optional($nextDateCase)->fixed_step)->fixed_for ?? '' }}
                                            @endif
                                        </td>
                                    </tr>
                                </tbody>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="7" class="text-center text-danger" style="font-size: 15px; font-weight: 700;">No Data Found</td>
                            </tr>
                        @endif
                    </table>
                </div>
                <div class="text-center pagination float-left ml-3" id="upcoming_case_pagination">
                    {{ $today_case->appends(request()->all())->links() }}
                 </div>
            </div>
        </div>
    </div>
</div>

<input type="hidden" value="{{url('/')}}" id="base">
<script>

    $(function(){
        // $('.select2').select2();
        $('#modal_page_footer').hide();
        $(document).on('click', '#upcoming_case_pagination .page-link', function(ev) {
            ev.preventDefault();
            var url = $(this).attr('href');
            if(url) {
                $.get(url, function(data) {
                    $('#ajax_upcoming_case_wrapper').html(data);
                });
            }
        });
    });


    </script>
@endsection
