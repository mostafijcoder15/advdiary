@extends('admin.master')

    @section('admin')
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
        .btn2{
            background-color: #141639c4 !important;
            color:white !important;
            border-radius: 20px;
            box-shadow:none !important;
        }
        .btn2:hover{
            background: #ffff !important;
            color: #141639c4 !important;

            border: 1px solid #141639c4;
        }
    </style>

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

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->
          <div class="col-md-12">
            <!-- jquery validation -->
            <div class="card card-primary">
              <div class="card-header" style="background-color: #16183f69;">
                <h3 class="card-title" style="padding-top:7px;">User Details <small>Information</small></h3>
                <a style="float:right;" class="btn btn-xl btn2" href="{{ route('user.index') }}"> Back</a>
              </div>
              <!-- /.card-header -->
              <!-- form start -->

                {{-- <div class="card-body"> --}}

                <table class="table table-bordered list_table mt-4"  style="table-layout:fixed;">
                <thead>
                    <tr class="">
                    <th width="35%">Name</th>
                    <th width="35%">Email</th>
                    <th width="15%">Phone</th>
                    <th width="15%">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{$user->name}}</td>
                        <td>{{$user->email}}</td>
                        <td>{{$user->phone}}</td>
                        <td>
                            @if($user->status ==1)
                                <span class="badge badge-pill badge-info" style="font-size:11px; font-weight: 600;">Active</span>
                            @else
                                <span class="badge badge-pill badge-danger" style="font-size:11px; font-weight: 600;">Inactive</span>
                            @endif
                        </td>
                    </tr>
                </tbody>
                </table>

                {{-- </div> --}}
                <!-- /.card-body -->

            </div>
            <!-- /.card -->
          </div>
          <!--/.col (left) -->
          <!-- right column -->
          <div class="col-md-6">

          </div>
          <!--/.col (right) -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>

    @endsection
