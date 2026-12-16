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
                <h3 class="card-title" style="padding-top:7px;"> <!--Case Next Date--> Next date case info <small> <!--Information--> </small></h3>
                <a style="float:right;" class="btn btn-success" href="{{ route('case.index') }}"> Back <!--Back--> </a>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form  action="{{route('nextcase_update')}}" method="post">
              @csrf

                <div class="card-body">
                  <div class="row">
                    <div class="col-md-4">
                      <input type="hidden" name="id" value="{{$nextdatecase->id}}" />
                      <input type="hidden" name="caseregid" value="{{$nextdatecase->case_registration_id}}" />
                      <div class="form-group input-daterange">
                        <label for="next_date"> <!--Next Date--> Next Date <span style="color:red;">&nbsp; * </span></label>
                        <input type="text" name="next_date" class="form-control" id="next_date" value="@if(!empty($nextdatecase->next_date)){{date('d-m-Y', strtotime($nextdatecase->next_date))}} @endif" autocomplete="off">
                        @if($errors->has('next_date'))
                            <div class="error star text-red">{{ $errors->first('next_date') }}</div>
                        @endif
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="next_date"> <!--Payment--> Payment <span style="color:red;">&nbsp; * </span> </label>
                        <input type="text" name="payment" class="form-control" id="payment" value="{{$nextdatecase->payment}}">
                        @if($errors->has('payment'))
                            <div class="error star text-red">{{ $errors->first('payment') }}</div>
                        @endif
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="status_id"> <!--Select Status-->Select the status </label>
                        <select class="form-control" name="status_id">
                          {{-- <option value="{{$nextdatecase->status}}" selected>{{$nextdatecase->status}}</option> --}}
                          <option selected disabled>Select Status</option>
                          @foreach($status_setting as $row)
                          <option value="{{$row->id}}" @if($row->id ==$nextdatecase->status ) selected @endif>{{$row->name}}</option>
                          @endforeach

                        </select>
                        @if($errors->has('status_id'))
                            <div class="error star text-red">{{ $errors->first('status_id') }}</div>
                        @endif
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="case_rejon"> <!--Cae Rejon--> Fixed For <span style="color:red;">&nbsp; * </span> </label>
                        <textarea type="text" name="case_rejon" class="form-control" id="case_rejon"> {{$nextdatecase->case_rejon}} </textarea>
                        @if($errors->has('case_rejon'))
                            <div class="error star text-red">{{ $errors->first('case_rejon') }}</div>
                        @endif
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="remark"> <!--Remark--> Remarks </label>
                        <textarea type="text" name="remark" class="form-control" id="remark"> {{$nextdatecase->remark}} </textarea>
                        {{-- @if($errors->has('remark'))
                            <div class="error star text-red">{{ $errors->first('remark') }}</div>
                        @endif --}}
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
                  <button type="submit" class="btn btn-primary" style="float:right;"> <!--Save--> Update </button>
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
            $('#next_date').flatpickr({
                dateFormat:'d-m-Y',
            });
        });

    </script>
  @endpush
