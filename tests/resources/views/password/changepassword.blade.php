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
                <h3 class="card-title" style="padding-top:7px;"> <!--Case Registration--> Change Password <small><!--Information--> </small></h3>

              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form  action="{{route('update.password')}}" method="post">
              @csrf
                <div class="card-body">
                  <div class="row">
                   
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="password"> <!--Case Number--> Password <span style="color:red;">&nbsp; * </span> </label>
                        <input type="password" name="password" value="{{ old('password') }}" class="form-control" id="password" placeholder="Write password" autocomplete="off">
                        @if($errors->has('password'))
                            <div class="error star text-red">{{ $errors->first('password') }}</div>
                        @endif
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group input-daterange">
                        <label for="password_confirmation"> <!--Case Date-->  Confirm Password <span style="color:red;">&nbsp; * </span> </label>
                        <input type="password" name="password_confirmation" value="{{ old('password_confirmation') }}" class="form-control" id="password_confirmation" placeholder="Write confirma password" autocomplete="off">
                        @if($errors->has('password_confirmation'))
                            <div class="error star text-red">{{ $errors->first('password_confirmation') }}</div>
                        @endif
                      </div>
                    </div>
                    
                
                    
                  </div>
                  <div class="form-group mb-4 mt-4">
                    <div class="custom-control custom-checkbox">
                      <!-- <input type="checkbox" name="terms" class="custom-control-input" id="exampleCheck1">
                      <label class="custom-control-label" for="exampleCheck1">I agree to the <a href="#">terms of service</a>.</label> -->
                    </div>
                  </div>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                  <button type="submit" class="btn btn-primary" style="float:right;"><!--Save--> Change Password</button>
                </div>
              </form>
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

