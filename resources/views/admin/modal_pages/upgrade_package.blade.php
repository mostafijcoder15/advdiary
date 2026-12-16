@extends('admin.modal_pages.base')
<style>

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
    <form id="package-form4343" action="{{ route('bkash-create-payment') }}" method="GET" enctype="multipart/form-data">
    {{ csrf_field() }}

    <div class="row">
        <div class="col ms-3" style="padding: 8px 15px 10px 0px;">
            <h6 class="label_badge_radius" style="font-weight: bold; font-size: 12px !important; background-image: linear-gradient(90deg,rgba(46,17,83,.19),#f5f4fd);">
                You can switch between the Basic and Premium packages at any time. Please select a suitable package from below
            </h6>
            <div class="row pl-3" >
                @foreach($packages as $key => $package)
                    <div class="col-md-12 d-flex align-items-center justify-content-between mt-2 package-item" data-id="{{ $package->id}}" id="package-item_{{ $package->id}}"
                        data-price="{{ $package->price }}"
                        style="padding: 15px; border-radius: 10px; background-color: #d4daed; cursor: pointer;">


                        <input type="hidden" class="pkg_id" id="pkg_id_{{ $package->id }}" name="package_id" value="">
                        <input type="hidden" name="user_id" value="{{ $userId }}">
                        <input type="hidden" class="pkg_price" id="pkg_price_{{ $package->id }}" name="price" value="">

                        <div>
                            <p style="font-size: 14px; font-weight: bold; margin-bottom: 0;">
                                @if($key == 0)
                                  {{ $package->name}} (Without SMS)
                                @else
                                    {{ $package->name}} (Premium -With SMS)
                                @endif
                            </p>
                            <p style="font-size: 14px; font-weight: 500; margin-top: -5px;">Limit:
                                @if($package->case_limit >= 100000 || $package->case_limit === 0)
                                    Unlimited
                                @elseif($package->case_limit < 100000)
                                    {{ $package->case_limit }}
                                @endif
                                Cases
                            </p>
                        </div>
                        <div class="d-flex align-items-center" style="margin-top:-15px;">
                            <span class="label_badge_radius me-2"
                                    style="font-weight: bold; font-size: 12px !important; background-color: white; color: #463993;">
                                {{ intval($package->price) }} TK.
                            </span>
                            <div class="pretty p-default p-curve p-fill" style="margin-left: -40px;">

                                <input type="radio" name="package_amount" data-pId = "{{$package->id  }}"
                                    value="{{ $package->price }}"
                                    class="package-radio_{{ $package->id }}"
                                    {{ $packageSelect == $package->price ? 'checked' : '' }}>
                                <div class="state p-danger">
                                    <label></label>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-md-12">
        <div class="mt-2 text-center">
            <button type="button" class="btn clear-btn" data-dismiss="modal" style="font-size: 13px; height: auto; width: auto; margin: 0px;">
                Cancel
            </button>
            <button type="submit" class="btn btn1" style="padding: 5px 18px;">
                {{ __('Upgrade Now') }}
            </button>
        </div>
    </div>

    </form>
</div>

<input type="hidden" value="{{url('/')}}" id="base">

<script>
    $(function(){
         //$('.select2').select2();
        $('#modal_page_footer').hide();

        var checkedRadio = $('input[name="package_amount"]:checked');
        var unpackage_pricke = {{ $packageSelect }}
        if (checkedRadio.length > 0) {
            var basicPackage = checkedRadio.val(); // Get the checked radio button's value
            var basicPackageId = checkedRadio.data('pid');

            if(basicPackage == unpackage_pricke){
                $('#package-item_' + basicPackageId).css({
                    "background-color": "#463993",
                    "color" : "white"
                });

                $("#pkg_id_"+ basicPackageId).val(basicPackageId);
                $("#pkg_price_"+ basicPackageId).val(basicPackage);

            }else{
                $('#package-item_' + basicPackageId).css({
                    "background-color": "#463993",
                    "color" : "white"
                });
            }
        }






       $(document).on('click', '.package-item', function() {
            $('.package-item').css({
                "background-color": "#d4edda", // Default background color
                "color": "black"  // Default text color
            });

            var selected_id = $(this).data('id');
            var selected_price = $(this).data('price');

            $("input[name='package_id']").val('');
            $("input[name='price']").val('');

            // $("#pkg_id_"+ selected_id).val(selected_id);
            // $("#pkg_price_"+ selected_id).val(selected_price);

            $("input[name='package_id']").val(selected_id);
            $("input[name='price']").val(selected_price);

            $(".package-radio_" + selected_id).prop('checked', true);

            $('#package-item_' + selected_id).css({
                "background-color": "#463993",
                "color" : "white"
            });
        });



        var user_id = $("input[name='user_id']").val();

         $("#package-form2").on('submit', function(ev){

             var v=$("input[name='validation']").val();
             var self =$(this);

             if(v=='invalid'){
                 ev.preventDefault();

                 var package_amount = $("input[name='package_amount']:checked").val();
                 var id = user_id;

                 var form_data ={
                     'package_amount':package_amount,
                     'user_id':id,
                 }

                 $.post("{{route('ajax-post',['name'=>'package_form_validation'])}}", form_data, function(res){
                     $("input[name='validation']").val('valid');
                     self.submit();
                 }).fail(function(err){
                     pop_up_msg(err_msg(err), 'error');

                 });

             }

         });





    });


</script>
@endsection
