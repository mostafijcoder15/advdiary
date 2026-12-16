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
            <input type="hidden" name="id" value="{{ $caseinfo->id }}">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="category"> <!--Case Number--> Case Category <span style="color:red;">&nbsp; * </span> </label>
                            <div class="form-icon position-relative">
                                <select class="form-control" aria-label="Default select example" id="category" name="category_id">
                                    <option disabled selected>Select Category</option>
                                    @foreach($categories as $row)
                                    <option value="{{ $row->id }}" @if($row->id ==$caseinfo->category_id) selected @endif>{{ $row->case_category }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                     <div class="col-md-6">
                        <div class="mb-3">
                            <label for="case_number"> <!--Case Number--> Case No. <span class="d-none case_no_required" style="color:red;">*</span> <span style="color:red;">&nbsp; (Ex: 101/2024) * </span> </label>
                            <div class="form-icon position-relative">
                                <input type="text" name="case_number" class="form-control" id="case_number" value="{{$caseinfo->case_number}}" autocomplete="off" placeholder="Ex: 101/2024">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="district_id"> <!--Case Number--> District <span style="color:red;">&nbsp; * </span> </label>
                            <div class="form-icon position-relative">
                                <select class="form-control" aria-label="Default select example" id="district_id" name="district_id">
                                    <option disabled selected>Select District</option>
                                    @foreach($districts as $district)
                                        <option value="{{ $district->id }}" {{ $district->id == $caseinfo->district_id ? 'selected' : ''}}>{{ $district->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="thana_id"> <!--Case Number--> Thana  </label>
                            <div class="form-icon position-relative">
                                <input type="hidden" id="thana_data" value="{{$caseinfo->thana_id}}">
                                <select class="form-control" aria-label="Default select example" id="thana_id" name="thana_id">
                                    <option value="" disabled selected>Choose One</option>
                                </select>
                            </div>
                        </div>
                    </div>


                    <div class="col-md-6 @if(empty($caseinfo->gr_case_no)) d-none @endif" id="sub_category_div">
                        <div class="mb-3">
                            <label for="gr_case_no"> <!--Case Date-->  G.R. Case No <span class="d-none gr_case_required" style="color:red;">*</span>  <span style="color:red;">&nbsp;  </span> </label>
                            <div class="form-icon position-relative">
                                <input type="text" name="gr_case_no" value="{{ $caseinfo->gr_case_no }}" class="form-control" id="gr_case_no" placeholder="Ex: 21(08)25" autocomplete="off">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="court"> <!--cort name.-->  Court <span style="color:red;">&nbsp; * </span> </label>
                            <div class="form-icon position-relative">
                                <select class="form-control" aria-label="Default select example" id="court" name="court_id">
                                    <option disabled selected>Select Court</option>
                                    @foreach($courts as $row)
                                        <option value="{{ $row->id }}" {{ ($row->id == $caseinfo->court_id) ? 'selected' : ''}}>{{ $row->court_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="case_date"> <!--Case Date-->  Date <span style="color:red;">&nbsp; * </span> </label>
                            <div class="form-icon position-relative">
                                <input type="text" name="case_date" class="form-control" id="case_date" value="{{$caseinfo->case_date}}" autocomplete="off">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="client_name"> <!--Plaintiff's Name--> Client <span style="color:red;">&nbsp; * </span> </label>
                            <div class="form-icon position-relative">
                                <input type="text" name="client_name" class="form-control" id="client_name" value="{{$caseinfo->client_name}}" autocomplete="off">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="other_side"> <!--other side--> Other side <span style="color:red;">&nbsp; * </span> </label>
                            <div class="form-icon position-relative">
                                <input type="text" name="other_side" class="form-control" id="other_side" value="{{$caseinfo->other_side}}" autocomplete="off">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="mobile_no"> <!--Mobile No.-->  Mobile No. <span style="color:red;">&nbsp; * </span> </label>
                            <div class="form-icon position-relative">
                                <input type="text" name="mobile_no" class="form-control" id="mobile_no" value="{{$caseinfo->mobile_no}}" autocomplete="off">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="payment"> <!--payment.-->  Payment </label>
                            <div class="form-icon position-relative">
                                <input type="text" name="payment" class="form-control" id="payment" value="{{$caseinfo->payment}}" autocomplete="off">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="remarks">Notes</label>
                            <div class="form-icon position-relative">
                                <textarea class="form-control" placeholder="Write your notes" name="remarks"  autocomplete="off" rows="3" cols="5">{{$caseinfo->remarks}}</textarea>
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

        $('#case_date').flatpickr({
           // enableTime: true,
            disableMobile: "true",
            dateFormat:'d-m-Y',
        });

        $("#category").on('change', function(){
            let category_id = $(this).val();
            if(category_id == 3){
                $(".gr_case_required").removeClass('d-none');
                $(".case_no_required").addClass('d-none');
            }else{
                $(".case_no_required").removeClass('d-none');
                $(".gr_case_required").addClass('d-none');
            }
        });

        $(document).ready(function () {
            $("#category").on('change', function () {
                var category_id = $(this).val();
                if (category_id == 3) {
                    $("#sub_category_div").removeClass('d-none');
                } else {
                    $("#sub_category_div").addClass('d-none');
                }
            });
        });


        $('#district_id').change(function(){
			var district_id = $(this).val();
			if(district_id){
				$.ajax({
					type:"get",
					url:"/dashboard/get-thana/"+district_id,
					success:function(res)
					{
						if(res)
						{
							$("#thana_id").empty();
							$("#thana_id").append('<option>Choose One</option>');
							res.thanas.forEach(value => {
								$("#thana_id").append('<option value="'+value.id+'">'+value.name+'</option>');
							});
						}
					}

				});
			}
		});

        var district_id = $('#district_id').val();
        var thana_data = $('#thana_data').val();

        if (district_id) {
			$.ajax({
				type:"get",
				url:"/dashboard/get-thana/"+district_id,
				success:function(res)
				{
					if(res)
					{
						$("#thana_id").empty();
                        $("#thana_id").append('<option>Choose One</option>');
						var selected = 'selected'
						res.thanas.forEach(value => {
							if (value.id == thana_data) {
								$("#thana_id").append('<option selected="'+selected+'" value="'+value.id+'">'+value.name+'</option>');
							}
                            if (value.id != thana_data) {
                                $("#thana_id").append('<option value="'+value.id+'">'+value.name+'</option>');
                            }
						});
					}
				}

			});
		}

    });


    </script>
@endsection
