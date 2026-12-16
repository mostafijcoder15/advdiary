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

                <div class="row">
                     <div class="col-md-12">
                        <div class="mb-3">
                            <label for="client_fixed_for"> <!--Case Number--> Client Fixed For/Step <span style="color:red;"> * </span> </label>
                            <div class="form-icon position-relative">
                                <select class="form-control" aria-label="Default select example" id="client_fixed_for" name="client_fixed_for_id">
                                    <option disabled selected>Select one</option>
                                    @foreach($client_fixed_for as $client)
                                        <option value="{{ $client->id }}">{{ $client->fixed_for }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="admin_fixed_for_id"> <!--Case Number--> Admin Fixed For/Step <span style="color:red;">* </span> </label>
                            <div class="form-icon position-relative">
                                <select class="form-control" aria-label="Default select example" id="admin_fixed_for_id" name="admin_fixed_for_id">
                                    <option disabled selected>Select one</option>
                                    @foreach($admin_fixed_for as $admin)
                                        <option value="{{ $admin->id }}">{{ $admin->fixed_for }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div> 
                     
                    <div class="col-md-12">
                        <div class="mt-2 text-center">
                            <button type="button" class="btn clear-btn" data-dismiss="modal" style="font-size: 13px; height: auto; width: auto; margin: 0px;">
                                Cancel
                            </button>
                            <button type="submit" class="btn btn1" style="padding: 5px 18px;">
                                {{ __('Save') }}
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
    });


    </script>
@endsection
