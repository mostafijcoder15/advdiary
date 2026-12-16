@extends('admin.master')


    @section('admin')
    <style>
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
                <h3 class="card-title" style="padding-top:7px;">Advocate Registration Information</h3>
                <a style="float:right;" class="btn btn2" href="{{ route('advocate.index') }}"> Back</a>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
               @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert" style="padding:10px!important" id="alert-warning">
                        <ul style="margin-bottom:0px;">
                        @foreach ($errors->all() as $error)
                            <li style="list-style-type:none;">{{ $error }}</li>
                        @endforeach
                        </ul>
                    </div>
                    @endif
                    <!-- password pattern error show -->
                    <div id="message">
                        <h3>Password must contain the following:</h3>
                        <p id="letter" class="invalid">A <b>lowercase</b> letter</p>
                        <p id="capital" class="invalid">A <b>capital (uppercase)</b> letter</p>
                        <p id="number" class="invalid">A <b>number</b></p>
                        <p id="specila" class="invalid">A <b>special (!@#$%^&)</b> character</p>
                        <p id="length" class="invalid">Minimum <b>8 characters</b></p>
                    </div>
              <form  action="{{route('advocate.store')}}" method="post" name="userRegisterForm" id="userRegisterForm">
              @csrf
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-4">
                      <div class="form-group mb-4">
                         <label for="name">Name <span style="color:red;">&nbsp; * </span> </label>
                          <div class="input-group">
                              {{-- <span class="input-group-text" id="basic-addon1">@</span> --}}
                              <select class="form-control" name="title" id="title" style="max-width: 90px;">
                                  <option value="Adv.">Adv.</option>
                              </select>

                              <!-- Name input field -->
                              
                              <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" autocomplete="off" placeholder="Full Name*">
                              @if($errors->has('name'))
                                  <div class="error star text-red">{{ $errors->first('name') }}</div>
                              @endif
                          </div>
                      </div>

                      {{-- <div class="form-group">
                       
                        <input type="text" name="name" value="{{ old('name') }}"  class="form-control" id="name" autocomplete="off">
                        @if($errors->has('name'))
                            <div class="error star text-red">{{ $errors->first('name') }}</div>
                        @endif
                      </div> --}}
                    </div>


                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="email">Email <span style="color:red;">&nbsp; * </span></label>
                        <input type="text" name="email" value="{{ old('email') }}"  class="form-control" id="email">
                        @if($errors->has('email'))
                            <div class="error star text-red">{{ $errors->first('email') }}</div>
                        @endif
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="phone">Phone <span style="color:red;">&nbsp; * </span></label>
                        <input type="text" name="phone" value="{{ old('phone') }}"  class="form-control" id="phone">
                        @if($errors->has('phone'))
                            <div class="error star text-red">{{ $errors->first('phone') }}</div>
                        @endif
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="ref_user">Reference User </label>
                        <select class="form-control" aria-label="Default select example" id="ref_user" name="ref_user">
                          <option selected disabled value="">Select Reference User </option>
                          @foreach($ref_users as $item)
                           <option value="{{ $item->id }}" @selected(old('ref_user') == $item->id)>{{ $item->name }}</option>
                          {{-- <option value="{{$user->id}}">{{$user->name}}</option> --}}
                          @endforeach
                        </select>
                        {{-- @if($errors->has('ref_user'))
                        <div class="error star text-red">{{ $errors->first('ref_user') }}</div>
                        @endif --}}
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="category_id">Category<span style="color:red;">&nbsp; * </span></label>
                        <select class="form-control" aria-label="Default select example" id="category_id" name="category_id">
                            <option disabled selected>Select Category</option>
                            @foreach($categories as $row)
                                <option value="{{ $row->id }}">{{ $row->client_category }}</option>
                            @endforeach
                        </select>
                        @if($errors->has('category_id'))
                        <div class="error star text-red">{{ $errors->first('category_id') }}</div>
                        @endif
                      </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                          <label for="district_id">District<span style="color:red;">&nbsp; * </span></label>
                          <select name="district_id" id="district_id" class="form-control frm select2">
                              <option disabled="" selected="" value="">Choose one</option>
                              @foreach($districts as $row)
                              <option value="{{ $row->id }}" @if($row->id ==old('district_id')) selected @endif>{{ $row->name }}</option>
                              @endforeach
                          </select>
                          @if($errors->has('district_id'))
                              <div class="error star text-red">{{ $errors->first('district_id') }}</div>
                          @endif
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                          <label for="address">Address</label>
                          <textarea class="form-control" name="address" rows="1"> </textarea>
                          @if($errors->has('address'))
                              <div class="error star text-red">{{ $errors->first('address') }}</div>
                          @endif
                        </div>
                      </div>
                     {{-- <div class="col-md-4">
                      <div class="form-group input-daterange">
                        <label for="reg_date"> <!--Case Date-->  Register Date  </label>
                        <input type="text" name="reg_date" value="{{ old('reg_date') }}"  class="form-control" id="reg_date" placeholder="dd-mm-yy" autocomplete="off">
                        @if($errors->has('reg_date'))
                            <div class="error star text-red">{{ $errors->first('reg_date') }}</div>
                        @endif
                      </div>
                    </div> --}}
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="password">Password <span style="color:red;">&nbsp; * </span></label>
                        <input type="password" class="form-control" name="password"  id="password"  value="{{old('password')}}" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[!@#$%^&]).{8,}">
                        @if($errors->has('password'))
                        <div class="error star text-red">{{ $errors->first('password') }}</div>
                        @endif
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="password_confirmation">Confirm Password <span style="color:red;">&nbsp; * </span></label>
                        <input type="password" class="form-control" name="password_confirmation" id="password_confirmation"  value="{{old('password')}}" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[!@#$%^&]).{8,}">
                        @if($errors->has('password_confirmation'))
                        <div class="error star text-red">{{ $errors->first('password_confirmation') }}</div>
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
                  <button type="submit" class="btn btn2" style="float:right;">Save</button>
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
  {{-- <script src="https://code.jquery.com/jquery-3.5.1.js"></script> --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
<script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="{{asset('jqueryvalidation/register.js')}}">  </script>

@endpush
