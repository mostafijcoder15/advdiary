<!DOCTYPE html>
<html lang="en">

<head>
    <title>AB Diary</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/css/custom.css')}}">
    <style>
        .error {
            color: red;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="box-shadow">
                <div class="col-sm-4 offset-4 mt-4 loginform">
                    <h5 class="text-center mb-4" style="background:#47A965;padding:7px 0px;border-color:#198754;border-radius:4px;color:#fff;"> Reset Password</h5>
                    @if (\Session::has('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert" style="padding:10px!important" id="success-alert">
                        <li style="list-style-type:none;">{!! \Session::get('success') !!}</li>
                    </div>
                    @endif

                     @if (\Session::has('info'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert" style="padding:10px!important" id="info-alert">
                        <li style="list-style-type:none;">{!! \Session::get('info') !!}</li>
                    </div>
                    @endif
                   
                    @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert" style="padding:10px!important" id="alert-warning">
                        <ul style="margin-bottom:0px;">
                        @foreach ($errors->all() as $error)
                            <li style="list-style-type:none;">{{ $error }}</li>
                        @endforeach
                        </ul>
                    </div>
                    @endif 
                    <form method="POST" action="{{ route('update.resetpassword') }}" id="userLoginForm" name="userLoginForm">
                   
                        @csrf
                        <div class="form-group mb-4">
                            <input type="hidden" name="reset_code" value="{{$reset_code}}" />
                            <label class="info-title" for="password"> Password  <span class="star">*</span></label>
                            <input type="password" class="form-control" id="password" name="password" autocomplete="off">
                             @if($errors->has('password'))
                            <div class="error star text-red">{{ $errors->first('password') }}</div>
                        @endif
                        </div>

                        <div class="form-group mb-4">
                            <label class="info-title" for="password_confirmation"> Confirm Password  <span class="star">*</span></label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" autocomplete="off">
                             @if($errors->has('password_confirmation'))
                            <div class="error star text-red">{{ $errors->first('password_confirmation') }}</div>
                        @endif
                        </div>

                        
                        <div class="form-group mt-4 mb-4">
                        <button type="submit" class="btn btn-success mt-2 mb-4" style="float:right;">Reset Password
                            </button>
                        
                            <br>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</body>


<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
<script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{asset('jqueryvalidation/forgetpassword.js')}}"> </script>

</html>
