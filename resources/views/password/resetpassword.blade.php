<!DOCTYPE html>
<html lang="en">

<head>
    <title>ADV Diary - Reset Password</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/css/custom.css')}}">
    <style>
        .error {
            color: red;
        }

        .bordered-label {
            color: #1A45AC;
            border: 2px solid #1A45AC;
            padding: 6px 12px;
            border-radius: 4px;
            display: inline-block;
            font-weight: 500;
            margin: 0;
            animation: pulseBorder 2s infinite;
            transition: all 0.3s ease;
        }

        @keyframes pulseBorder {
            0% {
                border-color: #1A45AC;
                box-shadow: 0 0 4px #1A45AC;
            }
            50% {
                border-color: #4e7dea;
                box-shadow: 0 0 10px #4e7dea;
            }
            100% {
                border-color: #1A45AC;
                box-shadow: 0 0 4px #1A45AC;
            }
        }

        .toggle-eye {
            cursor: pointer;
        }
    </style>
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css" integrity="sha384-fnmOCqbTlWIlj8LyTjo7mOUStjsKC4pOpQbqyi7RrhN7udi9RwhKkMHpvLbHG9Sr" crossorigin="anonymous" />

</head>

<body>
    <div class="container">
        <div class="row">
            <div class="box-shadow">
                <div class="col-sm-4 offset-4 mt-4 loginform">

                    <h3 class="text-center" style="background-color:#1A45AC;border-radius:4px;padding:10px;color:#ffffff;"> Advocate's Diary</h3>
                    <div class="col-sm-12 text-center">
                        <img src="{{asset('/logo/lawsuit2.png')}}" alt="logo" class="img-fluid" style="width: 100px;">
                    </div>
                    <div class="text-center" style="margin-bottom: 4px;">
                        <h6 class="bordered-label" style="margin-bottom: 4px;">Web Solution IT Ltd</h6>
                    </div>
                    <p class="" style="color:#1B44AD;text-align:center;font-size:16px; margin-bottom:2px;"> Reset Your Password </p>

                    @if (\Session::has('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert" style="padding:10px!important" id="success-alert">
                        <li style="list-style-type:none;">{!! \Session::get('success') !!}</li>
                    </div>
                    @endif

                     @if (\Session::has('info'))
                    <div class="alert alert-info alert-dismissible fade show" role="alert" style="padding:10px!important" id="info-alert">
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

                    <form method="POST" action="{{ route('update.resetpassword') }}" id="resetPasswordForm" name="resetPasswordForm">
                        @csrf
                        <input type="hidden" name="reset_code" value="{{$reset_code}}" />

                        <div class="form-group mb-4 pformgroup">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input class="form-control" type="password" id="password" name="password" placeholder="New Password" autocomplete="new-password">
                                <span class="input-group-text toggle-eye" data-target="#password"><i class="fa fa-eye-slash"></i></span>
                            </div>
                        </div>

                        <div class="form-group mb-4 pformgroup">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input class="form-control" type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm Password" autocomplete="new-password">
                                <span class="input-group-text toggle-eye" data-target="#password_confirmation"><i class="fa fa-eye-slash"></i></span>
                            </div>
                        </div>

                        <div class="form-group mb-2 pformgroup">
                            <button type="submit" class="btn btn-primary" style="float:right;">Reset Password</button>
                            <a href="{{route('login.show')}}" class="btn btn-success">Back to Login</a>
                            <br>
                        </div>

                    </form>

                    <div class="text-center mb-4">
                        <a href="{{ url('privacy-policy') }}">Privacy & Policy</a>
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
<script src="{{asset('jqueryvalidation/resetpassword.js')}}"> </script>
<script>
    document.querySelectorAll('.toggle-eye').forEach(function (el) {
        el.addEventListener('click', function () {
            var input = document.querySelector(el.getAttribute('data-target'));
            var icon = el.querySelector('i');
            var type = input.getAttribute('type') === 'password' ? 'text' : 'password';
            input.setAttribute('type', type);
            if (type === 'password') {
                icon.classList.add('fa-eye-slash');
                icon.classList.remove('fa-eye');
            } else {
                icon.classList.add('fa-eye');
                icon.classList.remove('fa-eye-slash');
            }
        });
    });
</script>

</html>
