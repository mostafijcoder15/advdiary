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
            {{-- <button id="printPendingCase">Print</button>  --}}
            <a href="{{ route('pendingCases.print') }}" title="Download" class="btn btn-primary">
                Download
            </a>
        </div>
        <div class="col-md-12 p-3"> 
           <div class="row" id="ajax_pending_case_wrapper">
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
                                <th>Action</th>
                            </tr>
                        </thead>
                        @foreach($total_pending_next_date as $key=>$row)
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
                                        
                                    <td>
                                        <div class="btn btn-default btn-sm edit_next_date" data-id="{{$row->id}}">
                                            <a href="javascript:void()" data-tooltip="Edit">
                                                <i class="fa fa-plus" style="color: #141639c4"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                 <?php 
                                    $edit_cls_name = "edit_cls_".$row->id;
                                ?>
                                <tr class="edit_data {{$edit_cls_name}} d-none">
                                    <td colspan="8">
                                        <div class="edit_form_load"></div>
                                    </td>
                                </tr>
                            </tbody>
                        @endforeach
                    </table>
                </div>
                <div class="text-center pagination float-left ml-3" id="pending_next_date_case_pagination">
                    {{ $total_pending_next_date->appends(request()->all())->links() }}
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

        $('.edit_next_date').on('click', function(){  

            $('.edit_form_load').empty();
            var self = $(this);
            var id = self.attr("data-id"); 
            var edit_cls = "edit_cls_"+id; 
            $('.edit_data').addClass('d-none'); 
            $("."+edit_cls).removeClass('d-none'); 
            var edit_form_load = self.closest('tbody').find('.edit_form_load');
            fetch_sub_content(
                edit_form_load,
                "{{ route('sub-content', ['name'=>'edit_pending_case_next_date'])}}?edit_id="+id
            );
           
        });

        $(document).on('click', '#pending_next_date_case_pagination .page-link', function(ev) {
            ev.preventDefault();
            var url = $(this).attr('href');
            if(url) {
                $.get(url, function(data) {
                    $('#ajax_pending_case_wrapper').html(data);
                });
            }
        });

        

        // // print page
        // document.getElementById('printPendingCase').addEventListener('click', function () {
        //     let printContent = document.getElementById('ajax_pending_case_wrapper').innerHTML;
        //     let originalContent = document.body.innerHTML;

        //     document.body.innerHTML = printContent;
        //     window.print();
        //     document.body.innerHTML = originalContent;
        // }); 
        
    });


</script>
@endsection
