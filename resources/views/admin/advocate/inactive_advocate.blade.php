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
                    <div class="col-md-4">
                        <div class="mb-1">
                                <label class="form-label" for="search_text" style="color: white; font-size:12px;">Name / Email or Mobile</label>
                            <div class="form-icon position-relative">
                                <input type="text" for="search_text" name="search_text" value="{{ old('search_text') }}" placeholder="Please seach Name / Email or Phone" id="search_text" class="form-control ps-2">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                            <div class="mb-1">
                                <label class="form-label" for="" style="color: white; font-size:12px;">Category</label>
                            <div class="form-icon position-relative">
                                <select name="category_id" id="category_id" class="form-control frm">
                                    <option disabled="" selected="" value="">Choose one</option>
                                    @foreach($categories as $row)
                                    <option value="{{ $row->id }}" @if($row->id ==old('category_id')) selected @endif>{{ $row->client_category }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-1 dateNicon">
                            <label class="form-label" style="color: white; font-size:12px;">Date</label>
                            {{-- <div class="form-icon position-relative">
                                <input type="text" class="form-control reg_date" name="reg_date" id="reg_date" placeholder="Date Range"  autocomplete="off" value="{{old('reg_date')}}">
                            </div> --}}
                            <div class="input-group input-daterange" style="height: 33px;">
                                <input type="text" name="from" value="{{old('from')}}" placeholder="Select Date.." class="form-control flatpickr flatpickr-input">
                                <div class="input-group-addon">to</div>
                                <input type="text" name="to" value="{{old('to')}}" placeholder="Select Date.." class="form-control" id="secondRangeInput">
                            </div>
                        </div>
                    </div>

                </div>
                <div class="row">
                    <div class="col-md-12" style="background-color:white; border-radius: 0px 0px 5px 5px;">
                        <div class="mb-4" style="margin-top:10px;">
                            <div class="text-right">
                                <a href="{{url('/dashboard/advocate')}}" class="btn btncl" id="btncl"><i class="fa fa-refresh">Cancel</i></a>
                                <button type="submit" class="btn btn2 submit_button" id="submit_button">search</button>
                            </div>
                        </div>
                    </div>
                </div>

            </form>


            <div class="card">
              <div class="card-header">
                <h3 class="card-title btn btn2">Advocate List ({{count($advocates)}})</h3>
                    <a href="{{route('advocate.create')}}" class="btn btn2 btn-sm" style="float:right;">Add Client</a>
              </div>

              <!-- /.card-header -->
              {{-- <div class="card-body"> --}}
                <div class="table-responsive mt-3">
                    <table class="table table-bordered list_table"  id="advocate_table">
                        <thead>
                            <th>#</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Register Date</th>
                            <th>Image</th>
                            <th>Status</th>
                            <th style="width:20%">Action</th>
                        </thead>
                        <tbody>
                            @if(count($advocates) > 0)
                            @foreach($advocates as $key=>$row)
                            <tr>
                            <td>{{ $page_sl->sl($key) }}</td>
                            <td>{{ $row->name }}</td>
                            <td>{{ $row->category->client_category ?? "" }}</td>
                            <td>{{ $row->phone }}</td>
                            <td style="font-size: 11px; width:8%;" >{{ $row->email }}</td>
                            <td>{{ date('d-m-Y', strtotime($row->reg_date)) }}</td>
                            <td>
                                <img src="{{url('/')}}/{{$row->user_image }}"  onerror="this.src='{{ asset('uploads/img/default.png') }}'" style="width: 25px; height: 25px; border-radius:50%;" >
                            </td>
                            <td style="font-size:15px; font-weight: 700; width:8%;">
                                @if($row->status ==1)
                                    <span class="badge badge-pill badge-success p-1">Active</span>
                                @else
                                    <span class="badge badge-pill badge-danger p-1">Inactive</span>
                                @endif

                            </td>

                            <td>
                                <a href="{{ route('advocate.edit', $row->id) }}" class="btn btn-info btn-sm" title="Edit User"> <i class="fa fa-edit"></i> </a> &nbsp;
                                <a href="{{ route('advocate.delete',$row->id) }}" class="btn btn-danger btn-sm" id="userdelete" title="Delete User"> <i class="fa fa-trash"></i> </a> &nbsp;
                                <a href="{{ route('advocate.details',$row->id) }}" class="btn btn-primary btn-sm"  title="Details"> <i class="fa fa-info-circle" aria-hidden="true"></i>
                                </a>'

                            </td>

                            </tr>
                            @endforeach
                            @else
                            <tr><td colspan="9" class="text-center text-danger">No data found!.</td></tr>
                            @endif
                        </tbody>
                    </table>

                    <div class="text-center pagaination float-left ml-3">
                        {{ $advocates->appends(request()->all())->links() }}
                    </div>
                </div>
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
        $(document).ready(function(){
            $('.input-daterange input').flatpickr({
                dateFormat:'d-m-Y',
                "plugins": [new rangePlugin({ input: "#secondRangeInput"})]
            });


        $("#reg_date").flatpickr({
            dateFormat:'d-m-Y',
            mode:'range'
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


