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
                <h3 class="card-title" style="padding-top:7px;"> <!--Case Next Date--> মামলা পরবর্তী তারিখ তথ্য <small> <!--Information--> </small></h3>
                <a style="float:right;" class="btn btn-success" href="{{ route('case.index') }}"> ব্যাক <!--Back--> </a>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form  action="{{route('nextcase_store')}}" method="post" enctype="multipart/form-data">
              @csrf
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-4">
                      <input type="hidden" name="caseid" value="{{$id}}" />
                      <div class="form-group input-daterange">
                        <label for="next_date"> <!--Next Date--> পরবর্তী তারিখ <span style="color:red;">&nbsp; * </span></label>
                        <input type="text" name="next_date" class="form-control" id="next_date" placeholder="dd-mm-yy" autocomplete="off">
                        @if($errors->has('next_date'))
                            <div class="error star text-red">{{ $errors->first('next_date') }}</div>
                        @endif
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="next_date"> <!--Payment--> পেমেন্ট </label>
                        <input type="text" name="payment" class="form-control" id="payment">
                        @if($errors->has('payment'))
                            <div class="error star text-red">{{ $errors->first('payment') }}</div>
                        @endif
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="next_date"> <!--Select Status-->স্ট্যাটাস নির্বাচন করুন <span style="color:red;">&nbsp; * </span></label>
                        <select class="form-control" name="status">
                          <option value="Stay" <?php if($case->status == "Stay"){echo "selected";} ?>>Stay</option>
                          <option value="Pending" <?php if($case->status == "Pending"){echo "selected";} ?>>Pending</option>
                          <option value="Award" <?php if($case->status == "Judgement"){echo "selected";} ?>>Judgement</option>
                          <option value="Compromise" <?php if($case->status == "Compromise"){echo "selected";} ?>>Compromise</option>
                          <option value="Return" <?php if($case->status == "Return"){echo "selected";} ?>>Return</option>
                          <option value="Rejected" <?php if($case->status == "Rejected"){echo "selected";} ?>>Rejected</option>
                        </select>
                        @if($errors->has('status'))
                            <div class="error star text-red">{{ $errors->first('status') }}</div>
                        @endif
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="case_rejon"> <!--Cae Rejon--> কিসের জন্য <span style="color:red;">&nbsp; * </span> </label>
                        <textarea type="text" name="case_rejon" class="form-control" id="case_rejon"> </textarea>
                        @if($errors->has('case_rejon'))
                            <div class="error star text-red">{{ $errors->first('case_rejon') }}</div>
                        @endif
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="remark"> <!--Remark--> শুনানীর ফলাফল </label>
                        <textarea type="text" name="remark" class="form-control" id="remark"> </textarea>
                        {{-- @if($errors->has('remark'))
                            <div class="error star text-red">{{ $errors->first('remark') }}</div>
                        @endif --}}
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                      <h6> File : (png,jpg,jpeg,csv,xlsx,docx,pdf) Max:20Mb </h6>
                        <label for="case_document">Upload File</label>
                        <input type="file" name="case_document" class="form-control" id="case_document">
                        @if($errors->has('case_document'))
                            <div class="error star text-red">{{ $errors->first('case_document') }}</div>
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
                  <button type="submit" class="btn btn-primary" style="float:right;"> <!--Save--> সংরক্ষণ করুন </button>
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