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
        <div class="col-md-12 p-3">
           <div class="row" id="ajax_upcoming_case_wrapper">
                <div class="table-responsive">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                        <!-- Role Info -->

                        <div class="table-responsive mb-4">
                            <table class="table table-bordered table-hover align-middle mb-0">
                                <tbody>
                                    <tr>
                                        <th class="bg-light text-primary w-25">Role Name</th>
                                        <td class="fw-semibold text-dark">{{ $role->name }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light text-primary">Created At</th>
                                        <td>{{ $role->created_at->format('d M Y') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Permissions -->
                        <h6 class="text-uppercase text-muted fw-bold mb-3">Permissions</h6>
                        <div class="p-3 bg-light rounded border">
                            @if($permissions->count() > 0)
                                @foreach($permissions as $permission)
                                    <span class="badge bg-secondary text-white rounded-pill px-3 py-2 me-1 mb-2 shadow-sm">
                                        <i class="bi bi-check-circle me-1"></i>{{ $permission->name }}
                                    </span>
                                @endforeach
                            @else
                                <span class="text-muted fst-italic">No Permissions Assigned</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="text-center pagination float-left ml-3" id="upcoming_case_pagination">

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

    });


    </script>
@endsection
