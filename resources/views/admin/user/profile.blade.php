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
                <h3 class="card-title" style="padding-top:7px;">User Profile Update Information</h3>
                <a style="float:right;" class="btn btn2" href="{{ route('user.profile-view') }}"> Back</a>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form  action="{{route('user.update',$user->id)}}" method="post" enctype="multipart/form-data">
              <input type="hidden" name="id" value="{{$user->id}}" />
              @csrf
               @method('PUT')
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="name">Name <span style="color:red;"> &nbsp; * </span></label>
                        <div class="input-group">
                          <select class="form-control" name="title" id="title" style="max-width: 90px;">
                                <option value="Adv.">Adv.</option>
                            </select>
                            <input type="text" name="name" class="form-control" id="name" value="{{$user->name}}" autocomplete="off">
                             @if($errors->has('name'))
                                  <div class="error star text-red">{{ $errors->first('name') }}</div>
                              @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="email">Email <span style="color:red;"> &nbsp; * </span></label>
                        <input type="text" name="email" class="form-control" id="email" value="{{$user->email}}">
                        @if($errors->has('email'))
                            <div class="error star text-red">{{ $errors->first('email') }}</div>
                        @endif
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="phone">Phone <span style="color:red;"> &nbsp; * </span></label>
                        <input type="text" name="phone" class="form-control" id="phone" value="{{$user->phone}}">
                        @if($errors->has('phone'))
                            <div class="error star text-red">{{ $errors->first('phone') }}</div>
                        @endif
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="licence">Bar Council ID No <span style="color:red;"> &nbsp; * </span></label>
                        <input type="text" class="form-control" id="licence" name="licence_no" value="{{$user->licence_no }}" placeholder="Bar Council ID No*" >
                        @if($errors->has('licence'))
                            <div class="error star text-red">{{ $errors->first('licence') }}</div>
                        @endif
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="district_id">District <span style="color:red;"> &nbsp; * </span></label>
                        <select class="form-control form-select select2" aria-label="Default select example" id="district_id" name="district_id" >
                            <option selected disabled>Select District*</option>
                            @foreach($districts as $district)
                                <option value="{{$district->id}}" {{ $user->district_id == $district->id ? 'selected' : ''}}>{{$district->name}}</option>
                            @endforeach
                        </select>
                        @if($errors->has('district_id'))
                            <div class="error star text-red">{{ $errors->first('district_id') }}</div>
                        @endif
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="user_image">Profile Picture(File:1MB) min :100/100 and max : 500/500</label>
                        <input type="file" name="user_image" class="form-control" id="user_image">
                        @if($errors->has('user_image'))
                            <div class="error star text-red">{{ $errors->first('user_image') }}</div>
                        @endif
                      </div>
                    </div>

                    <div class="col-md-12">
                      <div class="form-group">
                        <label for="address">Address</label>
                        <textarea class="form-control" name="address" rows="2"> {{$user->address}} </textarea>
                        @if($errors->has('address'))
                            <div class="error star text-red">{{ $errors->first('address') }}</div>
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
