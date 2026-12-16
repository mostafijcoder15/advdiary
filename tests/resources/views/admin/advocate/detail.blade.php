@extends('admin.master')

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

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->
          <div class="col-md-12">
            <!-- jquery validation -->
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title" style="padding-top:7px;">Advocate Details <small>Information</small></h3>
                <a style="float:right;" class="btn btn-success" href="{{ route('advocate.index') }}"> Back</a>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
             
                <div class="card-body">
                
                <table class="table mt-4 table-hover table-striped">
                <thead>
                    <tr class="table-success">
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Reference Name </th>
                    <th scope="col">Phone</th>
                    <th scope="col">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{$user->name}}</td>
                        <td>{{$user->email}}</td>
                        <td>{{$refuser?$refuser->name:'Admin'}}</td>
                        <td>{{$user->phone}}</td>
                        <td>
                            @if($user->status == 1)
                                Active
                            @elseif($user->status == 0)
                                Inactive
                           
                            @endif
                        </td>
                    </tr>
                </tbody>
                </table>
                 
                </div>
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