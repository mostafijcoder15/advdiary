@extends('admin.master')
@section('admin')

     <!-- Content Header (Page header) -->
     <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0"> <!--Dashboard--> ড্যাশবোর্ড </h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
            
            </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <!-- Small boxes (Stat box) -->
            @if(Auth()->user()->user_type == 1)
                <div class="row">
                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{$total}}</h3>

                            <p> <!--Total Case--> মোট মামলা </p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-bag"></i>
                        </div>
                        <a href="#" class="small-box-footer"> <!--More Info--> অধিক তথ্য <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <!-- ./col -->
                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-success">
                        <div class="inner">
                            <h3>{{$solve}}<sup style="font-size: 20px"></sup></h3>

                            <p> <!--Solve Case--> সমাধানকৃত মামলা </p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-stats-bars"></i>
                        </div>
                        <a href="#" class="small-box-footer"> <!--More info--> অধিক তথ্য <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <!-- ./col -->
                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-warning">
                        <div class="inner">
                            <h3>{{$pending}}</h3>

                            <p><!--Pending Case--> বিচারাধীন মামলা </p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-person-add"></i>
                        </div>
                        <a href="#" class="small-box-footer"> <!--More info--> অধিক তথ্য <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <!-- ./col -->
                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-danger">
                        <div class="inner">
                            <h3>{{$running}}</h3>

                            <p> <!--Running Case--> স্থগিত মামলা </p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-pie-graph"></i>
                        </div>
                        <a href="#" class="small-box-footer"> <!--More info--> অধিক তথ্য <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-primary">
                        <div class="inner">
                            <h3>{{$compromise}}</h3>

                            <p> <!--Running Case--> আপোষকৃত মামলা </p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-pie-graph"></i>
                        </div>
                        <a href="#" class="small-box-footer"> <!--More info--> অধিক তথ্য <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-red">
                        <div class="inner">
                            <h3>{{$return}}</h3>

                            <p> <!--Running Case--> ফেরত মামলা </p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-pie-graph"></i>
                        </div>
                        <a href="#" class="small-box-footer"> <!--More info--> অধিক তথ্য <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    {{-- <div class="col-lg-3 col-6">
                       
                        <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{$reject}}</h3>

                            <p>  বাতিল মামলা </p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-pie-graph"></i>
                        </div>
                        <a href="#" class="small-box-footer">  অধিক তথ্য <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div> --}}
                    <!-- ./col -->
                </div>
            @endif
             @if(Auth()->user()->user_type == 2)
            <div class="row">
                <div class="col-lg-4 col-6">
                    <!-- small box -->
                    <div class="small-box bg-info">
                    <div class="inner">
                        <h3>{{$total_client}}</h3>

                        <p> <!--Total Case--> মোট ক্লায়েন্ট </p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-bag"></i>
                    </div>
                    <a href="#" class="small-box-footer"> <!--More Info--> অধিক তথ্য <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- ./col -->
                <div class="col-lg-4 col-6">
                    <!-- small box -->
                    <div class="small-box bg-success">
                    <div class="inner">
                    
                        <h3>{{$approve_client}}<sup style="font-size: 20px"></sup></h3>

                        <p> <!--Solve Case--> অনুমোদিত ক্লায়েন্ট </p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-stats-bars"></i>
                    </div>
                    <a href="#" class="small-box-footer"> <!--More info--> অধিক তথ্য <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- ./col -->
                <div class="col-lg-4 col-6">
                    <!-- small box -->
                    <div class="small-box bg-warning">
                    <div class="inner">
                        <h3>{{$unapprove_client}}</h3>

                        <p><!--Pending Case--> অপেক্ষমান ক্লায়েন্ট </p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-person-add"></i>
                    </div>
                    <a href="#" class="small-box-footer"> <!--More info--> অধিক তথ্য <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
               
                <!-- ./col -->
            </div>
            @endif

            
            <!-- /.row -->
        
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->

  @endsection

