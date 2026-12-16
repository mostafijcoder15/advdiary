<!DOCTYPE html>
<html lang="en">
<head>
  <title>ADV Register</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.8.0/css/bootstrap-datepicker.css" />
 <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css" integrity="sha384-fnmOCqbTlWIlj8LyTjo7mOUStjsKC4pOpQbqyi7RrhN7udi9RwhKkMHpvLbHG9Sr" crossorigin="anonymous" />

  <link rel="stylesheet" href="{{asset('admin/css/custom.css')}}">

  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />


   <style>
        .error {
            color: red;
        }
        .bg-left{
            background-color: #052b83;
            border:none;
            height: auto;
        }

        .bg-left .head-line{
            font-size: 39px !important;
            font-weight: bold;
            line-height: 1.2;
            color:#ffff;
        }

        .sub-line1{
            font-size: 18px !important;
            font-weight: 400;
            color:#ffff !important;
        }

        .select2-container--default .select2-selection--single {
            border: 1px solid #ced4da;
            height: calc(2.25rem + 2px); /* match .form-select height */
            padding: 0.375rem 0.75rem;
        }

        .select2-container {
            flex: 1 1 auto;
            width: 1% !important; /* override Select2 default */
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row poisition-relative">
            <div class="col-md-7 bg-left">
                <a class="logo" href="">
                    <img src="{{ asset('/logo/lawsuit1.png') }}" height="80" class="text-left m-0 pt-3 ms-2 ps-2" alt="">
                </a>
                <h2 class="ps-4 mt-2 pt-4 head-line">Welcome to Advocate's Diary Software!</h2>

                <h6 class="sub-line1 mt-2 pt-4 ps-4">By using Advocate Diary, you agree to these payment terms and to pay all applicable fees associated with your chosen package.</h6>
                <h6 class="sub-line1 mt-2 pt-4 ps-4">Each package includes a defined limit of case registrations or other functionalities. Once the limit is reached, you must upgrade to the next package to continue using the service.</h6>

                <div class="ps-4 pt-2 pt-4">
                @if($packages->isNotEmpty())
                    <table class="table table-bordered table-striped " style="color: #ffffff;">
                        <thead>
                            <tr>
                            <th colspan="4" class="text-center">Monthly Service Charge</th>
                        </tr>
                        <tr>
                            <th scope="col">SL</th>
                            <th scope="col">Package Name</th>
                            <th scope="col" class="text-center">Package Limit (Case)</th>
                            <th scope="col" class="text-right">Package Price</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($packages as $key=>$package)
                            <tr style="color: #ffffff;">
                                <td>{{ $key+1  }}</td>
                                <td>
                                    {{ $package->name  }}
                                    @if ($key != 0)
                                        <span>(Premium)</span>
                                    @else
                                        <span>(Without SMS)</span> 
                                    @endif

                                </td>
                                <td class="text-center">
                                    @if($package->case_limit >= 100000)
                                        Unlimited
                                    @elseif($package->case_limit < 100000)
                                        @if ($key == 0)
                                         Unlimited
                                        @else
                                            {{ $package->case_limit }}
                                        @endif
                                    @endif

                                </td>
                                <td class="text-right">{{ $package->price }} TK </td>
                            </tr>
                         @endforeach
                        </tbody>
                    </table>
                    @endif
                </div>
            </div>
            <div class="col-md-5">
                <div class="box-shadow">
                    <div class="col-sm-10 offset-1 mt-4 registerform">
                        <h4  style="background-color:#1A45AC;border-radius:4px;padding:10px 5px;color:#ffffff;margin-bottom:15px;text-align: center;"> Advocate Diary Registration Form </h4>
                        <!-- backend validation error show -->
                        @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert" style="padding:10px!important" id="alert-warning">
                            <ul style="margin-bottom:0px;">
                            @foreach ($errors->all() as $error)
                                <li style="list-style-type:none;">{{ $error }}</li>
                            @endforeach
                            </ul>
                        </div>
                        @endif
                        <!-- password pattern error show -->
                        <div id="message">
                            <h3>Password must contain the following:</h3>
                            <p id="letter" class="invalid">A <b>lowercase</b> letter</p>
                            <p id="capital" class="invalid">A <b>capital (uppercase)</b> letter</p>
                            <p id="number" class="invalid">A <b>number</b></p>
                            <p id="specila" class="invalid">A <b>special (!@#$%^&)</b> character</p>
                            <p id="length" class="invalid">Minimum <b>8 characters</b></p>
                        </div>
                        <form method="POST" action="{{ route('register.store') }}" name="userRegisterForm" id="userRegisterForm">
                            @csrf

                            <div class="form-group mb-4">
                                <div class="input-group">
                                    <span class="input-group-text" id="basic-addon1">@</span>
                                    <select class="form-select" name="title" id="title" style="max-width: 90px;">
                                        <option value="Adv.">Adv.</option>
                                    </select>

                                    <!-- Name input field -->

                                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" autocomplete="off" placeholder="Full Name*">
                                </div>
                            </div>


                            <div class="form-group mb-4">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa fa-envelope" aria-hidden="true"></i></span>
                                    <input type="email" class="form-control" id="email" name="email" placeholder="Email" value="{{old('email')}}">
                                </div>
                            </div>

                            <div class="form-group mb-4">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa fa-phone" aria-hidden="true"></i></span>
                                    <input type="text" class="form-control" id="phone" name="phone" value="{{old('phone')}}" placeholder="Phone Number*" >
                                </div>
                            </div>

                            <div class="form-group mb-4">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa fa-landmark" aria-hidden="true"></i></span>
                                    <input type="text" class="form-control" id="licence" name="licence_no" value="{{old('licence_no')}}" placeholder="Bar Council ID No" >
                                </div>
                            </div>
                            <div class="form-group mb-4">
                               <div class="input-group">
                                <span class="input-group-text"><i class="fa fa-map-marker" aria-hidden="true"></i></span>
                                <select class="form-select select2" aria-label="Default select example" id="district_id" name="district_id" >
                                    <option selected disabled>Select District*</option>
                                    @foreach($districts as $district)
                                        <option value="{{$district->id}}" {{ old('district_id') == $district->id ? 'selected' : ''}}>{{$district->name}}</option>
                                    @endforeach
                                </select>
                               </div>
                            </div>

                            <div class="form-group mb-4">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa fa-home" aria-hidden="true"></i></span>
                                    <input type="text" class="form-control" id="address" name="address" value="{{old('address')}}" placeholder="Address*" >
                                </div>
                            </div>
                            <div class="form-group mb-4">
                                <div class="input-group">
                                    <label class="input-group-text"><i class="fa fa-user" aria-hidden="true"></i></label>
                                    <select class="form-select" id="user_type" name="user_type">
                                        <option value="1" selected>Advocate</option>
                                    </select>
                                </div>
                            </div>



                            {{-- <div class="form-group mb-4 input-daterange">
                                <div class="input-group">
                                    <label class="input-group-text"><i class="fa fa-calendar" aria-hidden="true"></i></label>
                                    <input type="text" class="form-control" id="reg_date" name="reg_date" value="{{old('reg_date')}}" placeholder="dd-mm-yy*" >

                                </div>
                            </div> --}}
                            {{-- <div class="form-group mb-4 input-daterange">
                                <label for="reg_date"> <!--Case Date-->  Register Date<span class="star">*</span>  </label>
                                <input type="text" name="reg_date" class="form-control" id="reg_date" placeholder="dd-mm-yy" autocomplete="off">
                                @if($errors->has('reg_date'))
                                    <div class="error star text-red">{{ $errors->first('reg_date') }}</div>
                                @endif
                            </div> --}}

                            <div class="form-group mb-4">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input class="form-control" type="password" id="password" name="password" placeholder="Password" value="{{old('password')}}" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[!@#$%^&]).{8,}">
                                    <span class="input-group-text"><i class="fa fa-eye-slash" id="togglePassword"></i></span>
                                </div>
                            </div>

                            <div class="form-group mb-4">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input class="form-control" type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm Password" value="{{old('password_confirmation')}}">
                                    <span class="input-group-text"><i class="fa fa-eye-slash" id="confirm_togglePassword"></i></span>
                                </div>
                            </div>

                            <div class="col-12 mt-4 mb-3">
                                <div class="row">
                                <div class="col-md-5">
                                    <img class="" src="{{url('captcha/math')}}">
                                </div>
                                <div class="col-md-7">
                                    <div class="form-group mb-4">
                                        <div class="input-group">
                                            <span class="input-group-text" id="basic-addon1">@</span>
                                            <input type="text" name="captcha" class="form-control" autocomplete="off" placeholder="Please fill up captcha" required/>
                                        </div>
                                    </div>
                                </div>
                                </div>
                            </div>

                            <div class="form-group" style="margin-top:-23px;">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="terms" name="terms">
                                    <label class="form-check-label" for="terms">
                                        I agree to the <a href="https://lawsuitbd.com/terms-conditions" target="_blank">terms and conditions</a>
                                    </label>
                                </div>
                                {{-- @if ($errors->has('terms'))
                                    <span class="text-danger">{{ $errors->first('terms') }}</span>
                                @endif --}}
                            </div>



                            <div>

                            </div>
                                <button type="submit" class="btn btn-primary btn-block mb-4" id="signup" style="float:right;">Sign Up</button>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
<script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="{{asset('jqueryvalidation/register.js')}}">  </script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.8.0/js/bootstrap-datepicker.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
 <script>
    $(document).ready(function(){
        $('.select2').select2();

        $('.input-daterange').datepicker({
            todayBtn:'linked',
            format:'dd-mm-yyyy',
            autoclose:true
        });
    });

</script>

<script>
    const togglePassword = document
        .querySelector('#togglePassword');
    const password = document.querySelector('#password');
    togglePassword.addEventListener('click', () => {
        // Toggle the type attribute using
        // getAttribure() method

        const type = password
            .getAttribute('type') === 'password' ?
            'text' : 'password';
        password.setAttribute('type', type);
        // Toggle the eye and bi-eye icon
        if(type ==='password'){
            $('#togglePassword').addClass( "fa-eye-slash" );
            $('#togglePassword').removeClass( "fa-eye" );

        }else if(type ==='text'){
           $('#togglePassword').addClass( "fa-eye" );
           $('#togglePassword').removeClass( "fa-eye-slash" );
        }


    });
</script>


<script>
    const confirm_togglePassword = document
        .querySelector('#confirm_togglePassword');
    const confirm_password = document.querySelector('#password_confirmation');
    confirm_togglePassword.addEventListener('click', () => {
        // Toggle the type attribute using
        // getAttribure() method

        const confirm_type = confirm_password
            .getAttribute('type') === 'password' ?
            'text' : 'password';
        confirm_password.setAttribute('type', confirm_type);
        // Toggle the eye and bi-eye icon
        if(confirm_type ==='password'){
            $('#confirm_togglePassword').addClass( "fa-eye-slash" );
            $('#confirm_togglePassword').removeClass( "fa-eye" );

        }else if(confirm_type ==='text'){
           $('#confirm_togglePassword').addClass( "fa-eye" );
           $('#confirm_togglePassword').removeClass( "fa-eye-slash" );
        }


    });
</script>
</html>



