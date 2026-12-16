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
            <form class="modal-form" action="{{ url()->current() }}" method="POST" enctype="multipart/form-data">
            {{ csrf_field() }}
            <input type="hidden" name="id" value="{{ $next_date_case->id }}">
            <input type="hidden" name="case_id" value="{{ $next_date_case->case_registration_id }}">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label"> Next Date <span style="color:red;"> &nbsp; * </span></label>
                            <div class="form-icon position-relative">
                                <input type="text" name="next_date" value="{{ date('d-m-Y h:i', strtotime($next_date_case->next_date ))}}" class="form-control" id="next_date" placeholder="dd-mm-yyyy" autocomplete="off">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label"> Payment <span style="color:red;"> &nbsp;</span></label>
                            <div class="form-icon position-relative">
                                <input type="number" name="payment" value="{{ $next_date_case->payment }}" class="form-control" id="payment" placeholder="00" autocomplete="off">
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Status <span style="color:red;"> &nbsp; * </span></label>
                            <div class="form-icon position-relative">
                                <select class="form-control" name="status_id">
                                    <option selected disabled>Select Status</option>
                                    @foreach($status_setting as $row)
                                        <option value="{{ $row->id }}" @if($row->id == $next_date_case->status) selected @endif>{{ $row->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Fixed For/Step <span style="color:red;"> &nbsp; * </span></label>
                            <div class="form-icon position-relative">
                                <select class="form-control" name="fixed_for_id">
                                    <option selected disabled>Select step</option>
                                    @foreach($fixed_for_steps as $row)
                                        <option value="{{ $row->id }}" @if($row->id == $next_date_case->fixed_for_id) selected @endif>{{ $row->fixed_for }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    {{-- <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label">Fixed For/Step <span style="color:red;"> &nbsp; * </span></label>
                            <div class="form-icon position-relative">
                                <textarea type="text" name="case_rejon" rows="2" class="form-control" id="case_rejon">{{ $next_date_case->case_rejon }} </textarea>
                            </div>
                        </div>
                    </div> --}}
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label"> Remarks</label>
                            <div class="form-icon position-relative">
                                <textarea type="text" name="remark" rows="2" class="form-control" id="remark">{{ $next_date_case->remark }} </textarea>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="mb-3">

                            <label class="form-label"> Order Sheet/Award <span class="text-danger">(png,jpg,jpeg,csv,xlsx,docx,pdf) Max:20Mb</span></label>
                            <div class="form-icon position-relative">
                                <input type="file" name="case_document" class="form-control" id="case_document" placeholder="Upload File">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="mt-2 text-center">
                            <button type="button" class="btn clear-btn" data-dismiss="modal" style="font-size: 13px; height: auto; width: auto; margin: 0px;">
                                Cancel
                            </button>
                            <button type="submit" class="btn btn1" style="padding: 5px 18px;">
                                {{ __('Update') }}
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<input type="hidden" value="{{url('/')}}" id="base">
<script>

    $(function(){
         //$('.select2').select2();
        $('#modal_page_footer').hide();

        $('#next_date').flatpickr({
            //enableTime: true,
            disableMobile: "true",
            dateFormat:'d-m-Y',
        });
    });


    </script>
@endsection
