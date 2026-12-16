<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
   <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>Advocat's Diary</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{asset('plugins/fontawesome-free/css/all.min.css')}}">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  {{-- <link rel="stylesheet" href="{{asset('plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css')}}"> --}}
  <!-- iCheck -->
  <link rel="stylesheet" href="{{asset('plugins/icheck-bootstrap/icheck-bootstrap.min.css')}}">

  <!-- Theme style -->
  <link rel="stylesheet" href="{{asset('dist/css/adminlte.min.css')}}">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="{{asset('plugins/overlayScrollbars/css/OverlayScrollbars.min.css')}}">

  <!--datatabel -->

  <link rel="stylesheet" href="{{asset('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css')}}">
  <link rel="stylesheet" href="{{asset('plugins/datatables-responsive/css/responsive.bootstrap4.min.css')}}">
  <link rel="stylesheet" href="{{asset('plugins/datatables-buttons/css/buttons.bootstrap4.min.css')}}">

  <!-- toaster css -->
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css">



    <!--custom -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.8.0/css/bootstrap-datepicker.css" />

    <link rel="stylesheet" href="{{asset('dist/css/custom.css')}}">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <style>
        .error {
            color: red;
        }

        .error_msg {
            background: #e90341;
            padding: 10px 10px;
            font-size: 0.845rem;
            font-weight: 500;
            margin-bottom: 16px;
            line-height: 1.55;
        }

        .error_msg_inner {
            width: fit-content !important;
            margin: 0 auto;
            display: flex;
            width: 100%;
        }

        .error_msg .left {
            flex-shrink: 0;
        }

        .error_msg .right {
            flex-grow: 1;
            padding-left: 15px;
        }

        .btn-group {
            display: flex;
            gap: 10px;
            margin-left: 20px;
        }


        /* .custom-btn {
            background-color: #ffffff;
            color: #d9534f;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            display: flex;
            align-items: center;
            position: relative;
        } */

        .custom-btn {
            background-color: #ffffff;
            color: #d9534f;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            text-align: center;
            width: 163px;
            height: 60px;
            justify-content: center;
        }

        .custom-btn .badge {
            background-color: #f0ad4e;
            color: #fff;
            font-size: 10px;
            font-weight: bold;
            padding: 3px 7px;
            border-radius: 50px;
            margin-left: 8px;
        }

        .bounce {
            animation: spin 2s infinite linear;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }

        .notice-marquee {
          background-color: #141639; /* Navy Blue */
          border: none;
          padding: 6px 12px;
          border-radius: 6px;
          font-weight: 500;
          color: #ffffff;
          overflow: hidden;
          position: relative;
          height: 38px;
      }
      .notice-marquee .label {
          background-color: #ff4136;
          color: white;
          padding: 4px 10px;
          border-radius: 3px;
          margin-right: 10px;
          font-size: 13px;
          white-space: nowrap;
      }
      .notice-marquee .marquee-content {
          display: inline-block;
          white-space: nowrap;
          animation: marquee 50s linear infinite;
          font-size: 14px;
          word-spacing: 2px;
      }
      @keyframes marquee {
          /* 0% { transform: translateX(0%); }
          100% { transform: translateX(-100%); } */
          0%   { transform: translateX(0%); }
          /* 90%  { transform: translateX(-70%); } */
          100% { transform: translateX(-100%); }
      }

      .subscription-alert-box {
          background-color: #141639; /* Navy blue */
          border-left: 6px solid #ff4136;
          color: #ffffff;
          border-radius: 6px;
          padding: 12px 20px;
          display: flex;
          align-items: center;
          justify-content: space-between;
          flex-wrap: wrap;
          box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      }
      .subscription-alert-icon {
          font-size: 30px;
          color: #ffffff;
          margin-right: 15px;
          animation: bounceAnim 1.5s infinite;
      }
      .subscription-alert-message {
          flex: 1;
          font-size: 15px;
          font-weight: 600;
      }
      .subscription-alert-button-group form {
          display: inline-block;
      }
      .subscription-alert-btn {
          background-color: #ff4136;
          color: #fff;
          border: none;
          padding: 6px 14px;
          font-size: 14px;
          font-weight: bold;
          border-radius: 4px;
          cursor: pointer;
          transition: background-color 0.3s ease;
      }
      .subscription-alert-btn:hover {
          background-color: #e63629;
      }
      .subscription-alert-badge {
          background-color: #fff;
          color: #ff4136;
          font-weight: bold;
          padding: 3px 7px;
          border-radius: 10px;
          font-size: 12px;
          margin-left: 5px;
      }
      @keyframes bounceAnim {
          0%, 100% { transform: translateY(0); }
          50% { transform: translateY(-5px); }
      }

    .sidebar-dark-primary {
      background-color: #1c3472 !important;
    }

    .page_title h4 {
        font-size: 1.25rem !important;
        font-weight: 500;
        padding-bottom: .65rem;
        position: relative;
        color: #50519e;
        margin-bottom: 0;
    }

    .page_title h4:before {
        content: "";
        position: absolute;
        left: 0;
        bottom: 0;
        height: 0.313rem;
        width: 4rem;
        background-color: #372580;
    }

    .page_title h4:after {
        content: "";
        position: absolute;
        left: 0;
        bottom: 0.125rem;
        height: 0.063rem;
        width: 80%;
        max-width: 15rem;
        background-color: #372580;
    }

    .bg-box{
      background-color:#2449a9 !important;
    }

    .sidebar-dark-primary .nav-sidebar>.nav-item>.nav-link.active{
        background-color: #5b6291 !important;
    }

    .case-card {
        background: #fff;
        border: 2px solid #ddd;
        border-radius: 14px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        text-align: center;
        padding: 25px 15px;
        margin-bottom: 20px;
        transition: all 0.3s ease-in-out;
        display: block;
        text-decoration: none !important;
        color: inherit;
    }

    .case-card:hover {
        border-color: #1a2a6c; /* navy shade */
        box-shadow: 0 6px 16px rgba(0,0,0,0.1);
        transform: translateY(-3px);
    }

    .case-card .count-badge {
        display: inline-block;
        background: #1a2a6c; /* navy blue */
        color: #fff;
        font-size: 22px;
        font-weight: 800;
        padding: 8px 20px;
        border-radius: 30px;
        margin-bottom: 12px;
    }

    .case-card .label {
        font-size: 18px;
        font-weight: 800;
        color: #1a2a6c; /* navy blue */
    }


    .active-user-card {
        background: #fff;
        border-radius: 12px;
        padding: 14px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    /* Header */
    .active-user-header {
        border-bottom: 1px solid #f1f1f1;
        padding-bottom: 10px;
    }

    /* Count badge */
    .active-count {
        background: #e6f4ea;
        color: #28a745;
        font-weight: 700;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 14px;
    }

    /* Scroll list */
    .active-user-list {
        max-height: 520px;
        overflow-y: auto;
        margin-top: 10px;
    }

    /* User row */
    .user-item {
        border: none;
        border-bottom: 1px solid #f1f1f1;
        padding: 14px 10px;
        transition: background 0.2s ease;
    }

    .user-item:hover {
        background: #f8f9fa;
    }

    /* Active dot */
    .status-indicator {
        width: 14px;
        height: 14px;
        background: #28a745;
        border-radius: 50%;
        box-shadow: 0 0 6px rgba(40, 167, 69, 0.6);
    }

    /* Scrollbar */
    .active-user-list::-webkit-scrollbar {
        width: 6px;
    }
    .active-user-list::-webkit-scrollbar-thumb {
        background-color: #c1c1c1;
        border-radius: 10px;
    }



    .col-name {
        font-weight: 600;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .col-devices {
        display: flex;
        gap: 8px;
    }

    .web-icon {
        color: #0d6efd;
    }

    .mobile-icon {
        color: #198754;
    }

    .active-user-row {
        display: grid;
        grid-template-columns: 180px 90px 30px; /* status column bigger */
        align-items: center;
        padding: 10px 14px;
        column-gap: 12px;
    }

    .col-status {
        display: flex;
        justify-content: flex-end;  /* <-- push to right */
        align-items: center;        /* <-- vertically center */
    }


    .status-dot {
        display: inline-block;          /* VERY IMPORTANT */
        width: 10px;
        height: 10px;
        background-color: #28a745;      /* green */
        border-radius: 50%;
        box-shadow: 0 0 6px rgba(40,167,69,0.9);
    }

    .custom-modal {
        display: none;
        position: fixed;
        z-index: 99999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.7);
    }

    .custom-modal-content {
        background: #fff;
        width: 40%;
        min-width: 350px;
        margin: 10% auto;
        padding: 0;
        border-radius: 12px;
        overflow: hidden;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    }

    .modal-header {
        background: #e74c3c;
        color: white;
        padding: 15px;
        font-size: 18px;
    }

    .modal-body {
        padding: 30px;
        font-size: 16px;
        line-height: 1.6;
    }

    .modal-footer {
        padding: 20px;
        display: flex;
        justify-content: center;
        gap: 10px;
    }

    .btn-subscribe {
        background: #1a2a6c;
        color: white;
        border: none;
        padding: 10px 25px;
        border-radius: 25px;
        cursor: pointer;
        font-weight: bold;
    }

    .btn-cancel {
        background: red;
        color: white;
        border: none;
        padding: 10px 25px;
        border-radius: 25px;
        cursor: pointer;
    }


    </style>
    <link rel="stylesheet" href="{{asset('admin/css/advocate.css')}}">
    <!--new-->
    <link href="{{ asset('admin/noty/lib/noty.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('admin/noty/lib/themes/sunset.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('admin/flatpickr/dist/flatpickr.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('admin/wait-me/waitMe.min.css')}}"  rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="{{ asset('/admin/pretty-checkbox/pretty-checkbox.min.css')  }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.6.15/sweetalert2.min.css">
    <!-- jQuery -->
    <script src="{{asset('plugins/jquery/jquery.min.js')}}"></script>
    <!-- jQuery UI 1.11.4 -->
    <script src="{{asset('plugins/jquery-ui/jquery-ui.min.js')}}"></script>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Preloader -->
  <!-- <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="{{asset('dist/img/AdminLTELogo.png')}}" alt="AdminLTELogo" height="60" width="60">
  </div> -->

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>

    </ul>

    <ul class="navbar-nav">
      <li class="nav-item ms-auto" style="margin-top: -12px;">
        <a class="nav-link" href="https://play.google.com/store/apps/details?id=com.lawsuitbd.advdiary&pcampaignid=web_share" target="_blank">
          <img src="https://play.google.com/intl/en_us/badges/static/images/badges/en_badge_web_generic.png"
              alt="Get it on Google Play"
              style="height: 40px;">
        </a>
      </li>
    </ul>


  @php
     $user_img = Auth()->user()->user_image;
  @endphp
    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
    <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
          @if(Auth()->user()->media_img_id)
            <img src="{{tmp_media_file(Auth()->user()->media_img_id)}}" class="img-circle elevation-2" style="width:30px;height:30px;" alt="User Image">
          @else
            <img src="{{asset($user_img?$user_img:'dist/img/user2-160x160.jpg')}}" class="img-circle elevation-2" style="width:30px;height:30px;" alt="User Image">
          @endif
        {{-- <img src="{{asset($user_img?$user_img:'dist/img/user2-160x160.jpg')}}" class="img-circle elevation-2" style="width:30px;height:30px;" alt="User Image"> --}}
        {{-- <img src="{{asset('dist/img/user2-160x160.jpg')}}" class="img-circle elevation-2" style="width:30px;height:30px;" alt="User Image"> --}}
       @if(Auth()->user()->user_type)
         &nbsp; <span style="color:#000;"> {{Auth()->user()?Auth()->user()->name:''}}</span>
        @else
         &nbsp; <span style="color:#000;"> {{Auth()->user()?Auth()->user()->house_name:''}}</span>
        @endif
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <div class="dropdown-divider"></div>
          <a href="{{route('user.logout')}}" class="dropdown-item">
            <i class="fas fa-envelope mr-2"></i>
            <span class="float-right text-muted text-sm" style="color:#000;">Logout</span>
          </a>
          <a href="{{route('user.profile-view')}}" class="dropdown-item">
            <i class="fas fa-user mr-2"></i>
            <span class="float-right text-muted text-sm" style="color:#000;">Profile</span>
          </a>
          {{-- <a href="{{route('change.password')}}" class="dropdown-item">
            <i class="fas fa-lock mr-2"></i>
            <span class="float-right text-muted text-sm" style="color:#000;">Change Password</span>
          </a> --}}

          <a href="#" class="dropdown-item">
            <i class="fas fa-lock mr-2"></i>
            <span class="float-right text-muted text-sm open_modal_page" data-url="{{ route('modal-get',['name'=>'change_password']) }}" data-title="Change Password" style="color:#000;">Change Password</span>
          </a>

        </div>
      </li>
      <!-- Navbar Search -->
      <li class="nav-item">
        <!-- <a class="nav-link" data-widget="navbar-search" href="#" role="button">
          <i class="fas fa-search"></i>
        </a> -->
        <div class="navbar-search-block">
          <form class="form-inline">
            <div class="input-group input-group-sm">
              <input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">
              <div class="input-group-append">
                <button class="btn btn-navbar" type="submit">
                  <i class="fas fa-search"></i>
                </button>
                <button class="btn btn-navbar" type="button" data-widget="navbar-search">
                  <i class="fas fa-times"></i>
                </button>
              </div>
            </div>
          </form>
        </div>
      </li>


      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>

    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->

  @include('admin.body.sidebar')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    @yield('admin')
  </div>
  <!-- /.content-wrapper -->
 @include('admin.body.footer')
 @include('admin.body.modal')

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->


<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="{{asset('plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>

<!-- Tempusdominus Bootstrap 4 -->
{{-- <script src="{{asset('plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js')}}"></script> --}}

<!-- overlayScrollbars -->
<script src="{{asset('plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js')}}"></script>
<!-- AdminLTE App -->
<script src="{{asset('dist/js/adminlte.js')}}"></script>

<script src="{{asset('dist/js/pages/dashboard.js')}}"></script>

<!--datatable -->
  {{-- <script src="https://code.jquery.com/jquery-3.5.1.js"></script> --}}
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
{{-- <script src="{{asset('plugins/datatables/jquery.dataTables.min.js')}}"></script> --}}
    <script src="{{asset('plugins/datatables-bs4/js/dataTables.bootstrap4.min.js')}}"></script>
    <script src="{{asset('plugins/datatables-responsive/js/dataTables.responsive.min.js')}}"></script>
    <script src="{{asset('plugins/datatables-responsive/js/responsive.bootstrap4.min.js')}}"></script>
    <script src="{{asset('plugins/datatables-buttons/js/dataTables.buttons.min.js')}}"></script>
    <script src="{{asset('plugins/datatables-buttons/js/buttons.bootstrap4.min.js')}}"></script>
    <script src="{{asset('plugins/jszip/jszip.min.js')}}"></script>
    <script src="{{asset('plugins/pdfmake/pdfmake.min.js')}}"></script>
    <script src="{{asset('plugins/pdfmake/vfs_fonts.js')}}"></script>
    <script src="{{asset('plugins/datatables-buttons/js/buttons.html5.min.js')}}"></script>
    <script src="{{asset('plugins/datatables-buttons/js/buttons.print.min.js')}}"></script>
    <script src="{{asset('plugins/datatables-buttons/js/buttons.colVis.min.js')}}"></script>


<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.8.0/js/bootstrap-datepicker.js"></script>

   <!--New-->
    <script src="{{ asset('admin/jquery-form/dist/jquery.form.min.js') }}"></script>
    <script src="{{ asset('admin/noty/lib/noty.min.js') }}"></script>
    <script src="{{ asset('admin/flatpickr/dist/flatpickr.min.js') }}"></script>
    <script src="{{ asset('admin/wait-me/waitMe.min.js')}}"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.6.15/sweetalert2.min.js"></script>

    <!-- <script>
        $(function () {
            $("#example1").DataTable({
            "responsive": true, "lengthChange": false, "autoWidth": false,
            "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
            }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
            $('#example2').DataTable({
            "paging": true,
            "lengthChange": false,
            "searching": false,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
            });
        });
   </script> -->

<!-- toaster js -->
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
    @if(Session::has('message'))
    var type = "{{Session::get('alert-type','info')}}"
    switch(type)
    {
        case 'info':
        toastr.info(" {{Session::get('message')}} ");
        break;

        case 'success':
        toastr.success(" {{Session::get('message')}} ");
        break;

        case 'warning':
        toastr.warning(" {{Session::get('message')}} ");
        break;

        case 'error':
        toastr.error(" {{Session::get('message')}} ");
        break;
    }
    @endif


</script>
<!-- sweet alert --->

<script>
    function fetch_sub_content(selector, url, args=null){

        var config={
        spinner: true
        }

        if(typeof args=='object'){
        config=Object.assign(config, args);
        }

        if(config.spinner){

        $(selector).waitMe({
            effect: 'facebook',
            text: 'Please! Wait ...'
        });

        }

        $(selector).load(url, null, function(){
        $(selector).waitMe('hide');
        if(typeof args=='function') args();
        });

    }

    function wait_me(selector, config=null){

    if(config){

        selector.waitMe(config);

    }else{

        selector.waitMe({
            effect: 'facebook',
            //color: '#000',
            text: 'Please! Wait ...'
        });
    }
    }


    function pop_up_msg(msg='No message specified', type='success', callback=null){
    new Noty({
    theme:'sunset',
    text: msg,
    type: type,
    timeout:1500,
    callbacks:{
        afterClose: callback
    }
    }).show();
    }

    function err_msg(err){

    var msg="Request failed to process, try again later.";

    if(err.responseJSON && err.responseJSON.msg){
    msg=err.responseJSON.msg;
    }

    return msg;

    }

    function ajax_form(form, cllback=null, config={spinner: true}){

    $('.btn-submit').prop('disabled', true);
    var redirect=$(form).data('redirect');

    if(typeof config=='object'){

    if(config.spinner) wait_me($(form));

    }

    $(form).ajaxSubmit({
    success:function(res){

        wait_me($(form), 'hide');

        if(res.msg){

        pop_up_msg(res.msg, 'success', function(){

            $('.btn-submit').prop('disabled', false);

            if(redirect) window.location.replace(redirect);
            else if(typeof cllback=='function'){
            cllback(form, res);
            }

        });

        }

        //$.notify(res.msg, 'success');
    },
    error:function(res){

        wait_me($(form), 'hide');

        var msg="Request failed to process, try again later.";

        if(res.responseJSON && res.responseJSON.msg){
        msg=res.responseJSON.msg;
        }

        pop_up_msg(msg, 'error');
        $('.btn-submit').prop('disabled', false);

    }

    });

    } //End of ajax form definition
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script src="{{asset('customeDelete.js')}}"></script>

@stack('scripts')
</body>
</html>
