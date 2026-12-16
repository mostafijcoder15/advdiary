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
                <h3 class="card-title"> <!--Case Update--> Case Update Details </h3>
                <a style="float:right;" class="btn btn-success" href="{{ route('case.index') }}"> Back <!--Back--> </a>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form  action="{{route('case.update',$caseinfo->id)}}" method="POST">
              @csrf
              @method('PUT')
                <div class="card-body">
                  <div class="row">
                     <input type="hidden" name="id" value="{{ $caseinfo->id }}">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="case_number"> <!--Case Number--> Case No. <span style="color:red;">&nbsp;(Ex: 100/2024) * </span> </label>
                        <input type="text" name="case_number" class="form-control" id="case_number" value="{{$caseinfo->case_number}}">
                        @if($errors->has('case_number'))
                            <div class="error star text-red">{{ $errors->first('case_number') }}</div>
                        @endif
                      </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                          <label for="category_id"> <!--Case Number--> Case Category <span style="color:red;">&nbsp; * </span> </label>
                              <select class="form-control" aria-label="Default select example" id="category_id" name="category_id">
                                  <option disabled selected>Select Category</option>
                                  @foreach($categories as $row)
                                      <option value="{{ $row->id }}" @if($row->id ==$caseinfo->category_id) selected @endif>{{ $row->case_category }}</option>
                                  @endforeach
                              </select>
                          @if($errors->has('category_id'))
                              <div class="error star text-red">{{ $errors->first('category_id') }}</div>
                          @endif
                        </div>
                      </div>
                    <div class="col-md-6">
                      <div class="form-group input-daterange">
                        <label for="case_date"> <!--Case Date-->  Date <span style="color:red;">&nbsp; * </span> </label>
                        <input type="text" name="case_date" class="form-control" id="case_date" value="{{$caseinfo->case_date}}" autocomplete="off">
                        @if($errors->has('case_date'))
                            <div class="error star text-red">{{ $errors->first('case_date') }}</div>
                        @endif
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="client_name"> <!--client Name--> Client <span style="color:red;">&nbsp; * </span> </label>
                        <input type="hidden" name="id" value="{{$caseinfo->id}}" />
                        <input type="text" name="client_name" class="form-control" id="client_name" value="{{$caseinfo->client_name}}">
                        @if($errors->has('client_name'))
                            <div class="error star text-red">{{ $errors->first('client_name') }}</div>
                        @endif
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="other_side"> <!--other side--> Other side <span style="color:red;">&nbsp; * </span> </label>
                        <input type="text" name="other_side" class="form-control" id="other_side" value="{{$caseinfo->other_side}}">
                        @if($errors->has('other_side'))
                            <div class="error star text-red">{{ $errors->first('other_side') }}</div>
                        @endif
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="mobile_no"> <!--Mobile No.-->  Mobile No. <span style="color:red;">&nbsp; * </span> </label>
                        <input type="text" name="mobile_no" class="form-control" id="mobile_no" value="{{$caseinfo->mobile_no}}">
                        @if($errors->has('mobile_no'))
                            <div class="error star text-red">{{ $errors->first('mobile_no') }}</div>
                        @endif
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="payment"> <!--Payment.-->  Payment </label>
                        <input type="text" name="payment" class="form-control" id="payment" value="{{$caseinfo->payment}}">
                        @if($errors->has('payment'))
                            <div class="error star text-red">{{ $errors->first('payment') }}</div>
                        @endif
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="cort_name"> <!--cort name.-->  Court <span style="color:red;">&nbsp; * </span> </label>
                        <input type="text" name="cort_name" class="form-control" id="cort_name" value="{{$caseinfo->cort_name}}">
                        @if($errors->has('cort_name'))
                            <div class="error star text-red">{{ $errors->first('cort_name') }}</div>
                        @endif
                      </div>
                    </div>

                  </div>
                  <div class="form-group mb-0">
                    <div class="custom-control custom-checkbox">
                      <!-- <input type="checkbox" name="terms" class="custom-control-input" id="exampleCheck1">
                      <label class="custom-control-label" for="exampleCheck1">I agree to the <a href="#">terms of service</a>.</label> -->
                    </div>
                  </div>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                  <button type="submit" class="btn btn-primary" style="float:right;"> <!--Update--> Update </button>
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

    @push('scripts')
      <script>
          $(document).ready(function(){
              $('.input-daterange').datepicker({
                  todayBtn:'linked',
                  format:'dd-mm-yyyy',
                  autoclose:true
              });
          });

      </script>
    @endpush
