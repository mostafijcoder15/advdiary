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
        <div class="col-sm-12"> 
         @include('admin.settings_tab.privacy_policy_tab_list')
      </div>
    </div><!-- /.container-fluid -->
</section>
<section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12 bg-white p-2">
            <div class="row d-flex">
                
                <div class="col-md-8 page_title">
                    <h4 class=" mb-3" style="font-weight:bold !important; margin: 0px; color: #141639c4;"> Terms & Condition</h4>
                </div>
                <div class="col-md-4 text-right">
                    @if(Auth()->user()->user_type == 2)
                        <span class="btn btn2 open_modal_page" data-url="{{route('modal-get',['name'=>'add_edit_terms_condition','id'=>$terms_condition->id ?? ''])}}" data-title="@if(!$terms_condition) Add @else Edit @endif Terms & Condition" style="font-size: 12px; font-weight: 600;">@if(!$terms_condition) Add @else Edit @endif </span>
                    @endif
                </div>
              </div>
            <div class="mt-3">
                @if($terms_condition)
                <iframe src="{{ asset('terms_condition/' . $terms_condition->upload_file)}}" width="100%" height="600" frameborder="0"></iframe>
                @endif
            </div> 
        </div>
      </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    $(function(){
        $('.delete_package').on('click', function(){
            var id = $(this).attr("data-id");
            var form_data={
                _token: "{{ csrf_token() }}",
                delete_id: id,
            }
            Swal.fire({
                title: "Are you sure?",
                text: "You will not be able to recover this data!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                cancelButtonClass: "btn-info",
                confirmButtonText: "Yes, delete!",
                cancelButtonText: "No, cancel!",

            }).then((result) => {

                if(result.isConfirmed){
                    $.post("{{ route('modal-post', ['name'=>'delete_package']) }}",form_data
                    ).done(function(res){
                        pop_up_msg(res.msg);
                        window.location.reload();
                    }).fail(function(err){
                        pop_up_msg(err_msg(err), 'error');
                    });
                }
            });

        });
    });
</script>
@endpush
