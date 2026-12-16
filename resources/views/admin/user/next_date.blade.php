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
                <h3 class="card-title" style="padding-top:7px;">Case Next Date <small>Information</small></h3>
                <a style="float:right;" class="btn btn-success" href="{{ route('case.index') }}"> Back</a>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form  action="{{route('nextcase_store')}}" method="post">
              @csrf
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-6">
                      <input type="hidden" name="caseid" value="{{$id}}" />
                      <div class="form-group">
                        <label for="next_date">Next Date</label>
                        <input type="date" name="next_date" class="form-control" id="next_date">
                        @if($errors->has('next_date'))
                            <div class="error star text-red">{{ $errors->first('next_date') }}</div>
                        @endif
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                      
                        <label for="next_date">Select Status</label>
                        <select class="form-control" name="status">
                          <option value="1" selected>Running</option>
                          <option value="2">Pending</option>
                          <option value="3">Solve</option>
                        </select>
                        @if($errors->has('status'))
                            <div class="error star text-red">{{ $errors->first('status') }}</div>
                        @endif
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="case_rejon">Cae Rejon</label>
                        <textarea type="text" name="case_rejon" class="form-control" id="case_rejon"> </textarea>
                        @if($errors->has('case_rejon'))
                            <div class="error star text-red">{{ $errors->first('case_rejon') }}</div>
                        @endif
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="remark">Remark</label>
                        <textarea type="text" name="remark" class="form-control" id="remark"> </textarea>
                        @if($errors->has('remark'))
                            <div class="error star text-red">{{ $errors->first('remark') }}</div>
                        @endif
                      </div>
                    </div>
                    
                  </div>
                  <div class="form-group mb-0">
                    <div class="custom-control custom-checkbox">
                     
                    </div>
                  </div>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                  <button type="submit" class="btn btn-primary" style="float:right;">Save</button>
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