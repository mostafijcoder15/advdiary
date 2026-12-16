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
                <h3 class="card-title" style="padding-top:7px;">Advocate Edit <small>Information</small></h3>
                <a style="float:right;" class="btn btn-success" href="{{ route('advocate.index') }}"> Back</a>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form  action="{{route('advocate.update',$userinfo->id)}}" method="POST">
             @csrf
              @method('PUT')
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="name">Name</label>
                        <input type="hidden" name="id" value="{{$userinfo->id}}" />
                        <input type="text" name="name" class="form-control" id="name" value="{{$userinfo->name}}">
                        @if($errors->has('name'))
                            <div class="error star text-red">{{ $errors->first('name') }}</div>
                        @endif
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="email">Email</label>
                        <input type="text" name="email" class="form-control" id="email" value="{{$userinfo->email}}">
                        @if($errors->has('email'))
                            <div class="error star text-red">{{ $errors->first('email') }}</div>
                        @endif
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label for="phone">Phone</label>
                        <input type="text" name="phone" class="form-control" id="phone" value="{{$userinfo->phone}}">
                        @if($errors->has('phone'))
                            <div class="error star text-red">{{ $errors->first('phone') }}</div>
                        @endif
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="ref_user">Reference User </label>
                        <select class="form-control" aria-label="Default select example" id="ref_user" name="ref_user">
                          <option selected disabled value="">Select Reference User </option>
                          @foreach($ref_users as $user)
                          <option value="{{$user->id}}" <?php if($userinfo->ref_user == $user->id){echo "selected";} else{} ?>>{{$user->name}}</option>
                          @endforeach
                        </select>
                        @if($errors->has('ref_user'))
                        <div class="error star text-red">{{ $errors->first('ref_user') }}</div>
                        @endif
                      </div>
                    </div>
                      <div class="col-md-6">
                      <div class="form-group">
                        <label for="status"> <!--Complainant--> Status </label>
                        <select class="form-control" name="status">
                          <option disabled selected> Select Status </option>
                             <option value="1" <?php if($userinfo->status == 1){echo "selected";} ?>>Active</option>
                            <option value="0" <?php if($userinfo->status == 0){echo "selected";} ?>>Inactive</option>
                      
                      
                        </select>
                        @if($errors->has('status'))
                            <div class="error star text-red">{{ $errors->first('status') }}</div>
                        @endif
                      </div>
                    </div>
                     <div class="col-md-12">
                      <div class="form-group">
                        <label for="address">Address</label>
                        <textarea class="form-control" name="address" rows="2"> {{$userinfo->address}} </textarea>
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

    {{-- @push('scripts')
<script>
    $(document).ready(function(){
        $('.input-daterange').datepicker({
            todayBtn:'linked',
            format:'dd-mm-yyyy',
            autoclose:true
        });
    });

</script>
@endpush --}}