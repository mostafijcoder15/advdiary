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

    .ui-state-highlight {
        height: 40px;
        background: #f0f0f0;
        border: 2px dashed #ccc;
    }

    .draggable-row {
        cursor: grab;        /* hand cursor */
    }
    .draggable-row:active {
        cursor: grabbing;    /* when dragging */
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
                    <h4 class=" mb-3" style="font-weight:bold !important; margin: 0px; color: #141639c4;"> Notice Board</h4>
                </div>
                <div class="col-md-4 text-right">
                    <span class="btn btn2 open_modal_page" data-url="{{route('modal-get',['name'=>'add_notice'])}}" data-title="Add Noticer" style="font-size: 12px; font-weight: 600;">Add Notice</span>
                </div>
              </div>
            <div class="table-responsive mt-3">
                <table class="table table-bordered list_table" style="margin: 0px;">
                    <thead>
                        <tr>
                            <th width="5%">Sl</th>
                            <th>Notice</th>
                            <th class="text-center" width="15%">Status</th>
                            <th class="text-center" width="15%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(count($notice_board) > 0)
                        @foreach($notice_board as $key=>$row)
                        <tr data-id="{{ $row->id }}" class="draggable-row">
                            <td>{{ $page_sl->sl($key) }}</td>
                            <td>{{ $row->notice }}</td>
                            <td class="text-center">
                                <div class="pretty p-switch p-fill">
                                    <input type="checkbox" name="notice_published" {{ ($row->status == 1) ? 'checked' : '' }} data-id="{{ $row->id }}" class="notice_published" />
                                    <div class="state p-succes">
                                        <label>&nbsp;</label>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="btn btn-sm btn-info open_modal_page" data-url="{{ route('modal-get',['name'=>'edit_notice','id'=>$row->id]) }}" data-title="Edit Notice"><i class="fa fa-edit"></i></span>
                                <span class="btn btn-sm btn-danger delete_notice" data-id="{{$row->id }}"><i class="fa fa-trash"></i></span>
                            </td>
                        </tr>
                        @endforeach
                        @else
                        <tr>
                            <td colspan="4" class="text-danger text-center">No data found!</td>
                        </tr>

                        @endif
                    </tbody>
                </table>
            </div>
            <div class="text-center pagination float-left ml-3 mt-2">
                {{ $notice_board->appends(request()->all())->links() }}
             </div>
        </div>
      </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    $(function(){
        $("tbody").sortable({
            placeholder: "ui-state-highlight",
            update: function(event, ui) {
                let order = [];
                $("tbody tr").each(function(index, element) {
                    order.push({
                        id: $(this).data("id"),
                        position: index + 1
                    });
                });

                var form_data = {
                    _token: "{{ csrf_token() }}",
                    order: order,
                };

                $.post("{{ route('modal-post', ['name'=>'notice_reorder']) }}", form_data)
                    .done(function (res) {
                        pop_up_msg(res.msg, 'success');   // show your message
                        setTimeout(function () {
                            window.location.reload();
                        }, 1000);
                    })
                    .fail(function (err) {
                        pop_up_msg(err_msg(err), 'error');
                    });
            }
        });

        $('.notice_published').on('click', function () {
            var checkbox = $(this);
            var id = checkbox.attr("data-id");
            var published_status = checkbox.prop('checked');

            // Save the previous state before confirmation
            var previous_status = !published_status;

            var form_data = {
                _token: "{{ csrf_token() }}",
                id: id,
                published_status: published_status
            };

            Swal.fire({
                title: "Are you sure?",
                text: "This notice will be visible to everyone. Do you want to publish it?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                cancelButtonClass: "btn-info",
                confirmButtonText: "Yes!",
                cancelButtonText: "No!"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.post("{{ route('modal-post', ['name'=>'notice_pulished']) }}", form_data)
                        .done(function (res) {
                            pop_up_msg(res.msg);
                            window.location.reload();
                        })
                        .fail(function (err) {
                            pop_up_msg(err_msg(err), 'error');
                        });
                } else {
                    // Revert checkbox to previous state
                    checkbox.prop('checked', previous_status);
                }
            });
        });


        $('.delete_notice').on('click', function(){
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
                    $.post("{{ route('modal-post', ['name'=>'delete_notice']) }}",form_data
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
