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
        background: #ffffff;
    }
    .list_table thead tr th {
        padding: 11px 6px 10px!important;
    }

    tbody, td, tfoot, th, thead, tr {
        border-color: inherit;
        border-style: dashed;
        border-width: 0;

    }
    #submit_button {
        background-color: #141639c4;
        border-width: 1px;
        border-color: #141639c4;
        color: #fff;
        border-radius: 30px;
        padding: 6px 11px;
        height: 28px;
        font-size: 14px;
        line-height: 1;
        font-weight: 600;
    }

    #submit_button:hover {
        background-color: #fff;
        border-color: #141639c4;
        color: #141639c4;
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
    #btncl {
        background-color: #ffd30bc4;
        border-width: 1px;
        border-color: #ffd30bc4;
        color: #fff;
        border-radius: 30px;
        padding: 6px 11px;
        height: 28px;
        font-size: 14px;
        line-height: 1;
        font-weight: 600;
    }

    .select2-container .select2-selection--single { 
        height: 34px !important; 
    }
</style>



    @section('admin')

    <section class="content-header">
        <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-12"> 
            @include('admin.settings_tab.report_tab_list')
        </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
              {{-- <div class="card-header"> --}}
                {{-- <form method="GET" action="{{ url()->current() }}" > --}}
                    <div class="row" style="padding: 10px; background-color: #16183f69; border-radius: 5px 5px 0px 0px;">
                        <div class="col-md-4">
                            <div class="mb-1">
                                <label class="form-label" for="client_id" style="color: white; font-size:12px;">Client </label>
                                <div class="form-icon position-relative">
                                    <select class="form-control select2" name="client_id" id="client_id" required="">
                                        <option disabled selected value=""> Select the Client </option>
                                        @foreach($clients as $key=>$item)
                                          <option value="{{$item->id}}" @if($item->id == old('client_id')) selected @endif>{{ $item->title }}{{$item->name}}</option>
                                        @endforeach 
                                    </select>
                                </div>
                                {{-- <div id="msg_alert" style="color:blue;"></div> --}}
                            </div>
                        </div>
                        <div class="col-md-4">
                                <div class="mb-1">
                                <label class="form-label" for="" style="color: white; font-size:12px;">Category</label>
                                <div class="form-icon position-relative">
                                    <select name="category_id" id="category_id" class="form-control frm">
                                        <option disabled="" selected="" value="">Choose one</option>
                                        @foreach($categories as $row)
                                        <option value="{{ $row->id }}" @if($row->id ==old('category_id')) selected @endif>{{ $row->case_category }}</option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-1">
                            <label class="form-label" for="" style="color: white; font-size:12px;">Status</label>
                            <div class="form-icon position-relative">
                                <select name="status_id" id="status_id" class="form-control frm">
                                    <option disabled="" selected="" value="">Choose one</option>
                                    @foreach($case_status as $row)
                                    <option value="{{ $row->id }}" @if($row->id ==old('status_id')) selected @endif>{{ $row->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    </div>
                    <div class="row">
                        <div class="col-md-12" style="background-color:white; border-radius: 0px 0px 5px 5px;">
                            <div id="msg_alert" style="color:rgb(255, 0, 0);"></div>
                            <div class="mb-4" style="margin-top:10px;">
                                <div class="text-right">
                                    <a href="{{url('/dashboard/client/report')}}" class="btn btncl" id="btncl"><i class="fa fa-refresh">Cancel</i></a>
                                    <span class="btn btn2 submit_button" id="submit_button">search</span>
                                </div>
                            </div>
                        </div>
                    </div>

                {{-- </form> --}}
              <!-- /.card-header -->
              {{-- <div class="card-body"> --}}
                {{-- <div class="card"> --}}
                    <div id="client_report_load"></div>

              {{-- </div> --}}
              <!-- /.card-body -->
            {{-- </div> --}}
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </section>

    @endsection

    @push('scripts')
    
    <script>
        
        $(document).ready(function() {
            $('.select2').select2();
        });


    $(function(){
        $('#submit_button').on('click', function(){
            var client_id =$("#client_id option:selected").val();
            var category_id =$("#category_id option:selected").val();
            var status_id =$("#status_id option:selected").val();
            var url = "{{ route('sub-content', ['name'=>'client_report_load']) }}?client_id="+client_id+'&category_id='+category_id+'&status_id='+status_id;
            if(client_id){
                fetch_sub_content(
                    '#client_report_load',url
                );
                $("#msg_alert").hide();
            }else{
                $("#msg_alert").html("Please select a client");
            }
        });
    });
    </script>

<script src="{{asset('dist/js/banglafont.js')}}"></script>


<script>
    pdfMake.fonts = {
        Roboto: {
            normal: 'Roboto-Regular.ttf',
            bold: 'Roboto-Medium.ttf',
            italics: 'Roboto-Italic.ttf',
            bolditalics: 'Roboto-MediumItalic.ttf'
        },
        nikosh: {
            normal: "NikoshBAN.ttf",
            bold: "NikoshBAN.ttf",
            italics: "NikoshBAN.ttf",
            bolditalics: "NikoshBAN.ttf"
        }
    };
</script>
<script>
     $(document).on('click', '#downloadpdf', function(e) {
         e.preventDefault();
         var link = $(this).attr("href");
         window.location.href = link

     });
</script>
<script>
     $(document).on('click', '#downloadexcel', function(e) {
         e.preventDefault();
         var link = $(this).attr("href");
         window.location.href = link

     });
</script>

@endpush
