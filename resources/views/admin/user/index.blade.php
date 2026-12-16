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

    .input-group-addon {
        background-color: #f6f8fa;
        border-color: rgba(197, 214, 222, .7);
        font-size: 1rem;
        font-weight: 600;
        color: #6c7a86;
        padding: 0.5rem 0.75rem;
        margin-bottom: 0;
        border: 1px solid rgba(0,0,0,.15);
        line-height: 1.25;
        white-space: nowrap;
        vertical-align: middle;

    }
    </style>

    @section('admin')

    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">

          </div>
          <div class="col-sm-6">

          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <form method="GET" action="{{ url()->current() }}" >
                <div class="row" style="padding: 10px; background-color: #16183f69; border-radius: 5px 5px 0px 0px;">
                <div class="col-md-6">
                    <div class="mb-1">
                        <label class="form-label" style="color: white; font-size:12px;">Registration Date</label>
                        <div class="input-group input-daterange" style="height: 33px;">
                            <input type="text" name="from" value="{{old('from')}}" placeholder="From Date.." class="form-control flatpickr flatpickr-input">
                            <div class="input-group-addon">to</div>
                            <input type="text" name="to" value="{{old('to')}}" placeholder="To Date.." class="form-control" id="secondRangeInput">
                        </div>
                    </div>
                </div>

                </div>
                <div class="row">
                    <div class="col-md-12" style="background-color:white; border-radius: 0px 0px 5px 5px;">
                        <div class="mb-4" style="margin-top:10px;">
                            <div class="text-right">
                                <a href="{{url('/dashboard/user')}}" class="btn btncl" id="btncl"><i class="fa fa-refresh">Cancel</i></a>
                                <button type="submit" class="btn btn2 submit_button" id="submit_button">search</button>
                            </div>
                        </div>
                    </div>
                </div>

            </form>

            <div class="card">
              <div class="card-header">
                <div class="col-md-12 d-flex">
                    <div class="col-md-6">
                        {{-- <h3 class="card-title btn btn2">Total User ({{count($users)}})</h3> --}}
                    </div>
                    <div class="col-md-6 text-right">
                        {{-- <a class="btn btn-danger btn-xl mr-2" href="{{ route('client-case-list-pdf.download',$param) }}" title="Download" >PDF Download</a> --}}
                        @if(Auth()->user()->user_type !=4)
                            <a href="{{route('user.create')}}" class="btn btn2 btn-xl" style="float:right;">Add </a>
                        @endif
                    </div>
                </div>

              </div>
              <br>

              <!-- /.card-header -->
              {{-- <div class="card-body mt-2"> --}}
                <table class="table table-bordered list_table"  style="table-layout:fixed;">
                    <thead>
                        <th width="5%">#</th>
                        <th width="20%">Name</th>
                        <th width="20%">Email</th> 
                        <th width="10%">Register Date</th>
                        <th width="10%">Status</th>
                        <th style="width:20%">Action</th>
                    </thead>
                    <tbody>
                        @if(count($users)>0)
                            @foreach($users as $key=>$row)
                            <tr>
                                <td>{{ $key+1 }}</td>
                                <td> {{ $row->title ?? '' }}{{ $row->name }}</td>
                                <td>{{ $row->email }}</td> 
                                <td>{{ date('d-m-Y h:i A', strtotime($row->reg_date)) }}</td>
                                <td>
                                    @if($row->status ==1)
                                       <span class="badge badge-pill badge-info" style="font-size:11px; font-weight: 600;">Active</span>
                                    @else
                                       <span class="badge badge-pill badge-danger" style="font-size:11px; font-weight: 600;">Inactive</span>
                                    @endif

                                </td>
                                <td>
                                    @if(Auth()->user()->user_type == 2)
                                        <a href="{{ route('user.edit', $row->id) }}" class="btn btn-info btn-sm" title="Edit User"> <i class="fa fa-edit"></i> </a>
                                        <a href="{{ route('user.delete',$row->id) }}" class="btn btn-danger btn-sm" id="userdelete" title="Delete User"> <i class="fa fa-trash"></i> </a>
                                    @endif
                                    @if(Auth()->user()->user_type == 2 || Auth()->user()->user_type == 4)
                                        <a href="{{ route('user.details',$row->id) }}" class="btn btn-primary btn-sm"  title="Details"> <i class="fa fa-info-circle" aria-hidden="true"></i>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
              {{-- </div> --}}
              <!-- /.card-body -->
            </div>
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
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/rangePlugin.js"></script>
    <script>
        $(function(){
            $('.input-daterange input').flatpickr({
                dateFormat:'d-m-Y',
                //disableMobile: "true",
                "plugins": [new rangePlugin({ input: "#secondRangeInput"})]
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

    @endpush
