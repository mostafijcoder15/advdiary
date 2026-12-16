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

    .table th, .table td {
        vertical-align: middle !important;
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
        <div class="col-md-12 bg-white p-2">
            <div class="row d-flex"> 
                <div class="col-md-8 page_title">
                    <h4 class=" mb-3" style="font-weight:bold !important; margin: 0px; color: #141639c4;">Thana List</h4>
                </div>
                <div class="col-md-4 text-right">
                    <span class="btn btn2 open_modal_page" data-url="{{route('modal-get',['name'=>'add_thana'])}}" data-title="Add Thana" style="font-size: 12px; font-weight: 600;">Add</span>
                </div>
              </div>
            <div class="table-responsive mt-3">
                <table class="table table-bordered list_table" style="margin: 0px;">
                    <thead>
                        <tr>
                            <th width="5%">Sl</th>
                            <th class="align-middle text-center">District</th>
                            <th>Thana</th> 
                        </tr>
                    </thead>
                    <tbody>
                        @if($districts->isNotEmpty())
                        
                            @foreach($districts as $index => $district)
                                @php
                                    $rowCount = $district->thanas->count();
                                    $firstRow = true;
                                @endphp

                                @foreach($district->thanas as $thana)
                                    <tr>
                                        @if($firstRow)
                                            <td rowspan="{{ $rowCount }}">{{ ($districts->currentPage() - 1) * $districts->perPage() + $index + 1 }}</td>
                                            <td rowspan="{{ $rowCount }}" class="align-middle text-center fw-bold text-primary" style="font-size:15px;">{{ $district->name }}</td>
                                            @php $firstRow = false; @endphp
                                        @endif
                                        <td class="text-start ps-3">{{ $thana->name }}</td>
                                    </tr>
                                @endforeach
                            @endforeach
                        @else
                        <tr>
                            <td colspan="3" class="text-danger text-center">No data found!</td>
                        </tr>

                        @endif
                    </tbody>
                </table>
            </div>
            <div class="text-center pagaination float-left mt-2">
                    {!! $districts->links() !!}
            </div>
        </div>
      </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    $(function(){
        $('.delete_court').on('click', function(){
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
                    $.post("{{ route('modal-post', ['name'=>'delete_court']) }}",form_data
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
