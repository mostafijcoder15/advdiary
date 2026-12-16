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
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
             

            <div class="card">
              <div class="card-header">
                 <h3> SMS Send 
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                 <div class="row">
                    <div class="col-sm-6">
                        <form  action="{{route('send.sms')}}" method="post">
                          @csrf
                          <input type="hidden" name="sms" value="day">

                        <div class="">
                          <button type="submit" class="btn btn-primary" style="float:right;"><!--Save--> EveryDay </button>
                        </div>
                      </form>
                      
                    </div>
                    <div class="col-sm-6">
                      <form  action="{{route('send.sms')}}" method="post">
                          @csrf
                          <input type="hidden" name="sms" value="days">
                        <div class="">
                          <button type="submit" class="btn btn-primary" style="float:right;"> 3Days </button>
                        </div>
                      </form>
                    </div>
                  </div>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </section>

    @endsection


