@php
    $prefix = Request::route()->getPrefix();
    $route = Route::current()->getName();
    $convertroute = explode('.',$route);
 
    
@endphp

<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{url('/dashboard')}}" class="brand-link">
      {{-- <img src="{{asset('dist/img/AdminLTELogo.png')}}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8"> --}}
      <span class="brand-text font-weight-light" style="padding-left:20px;">Advocate's Dairy</span>
    </a>
 @php 
     $user_img = Auth()->user()->user_image;
  @endphp
    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="{{asset($user_img?$user_img:'dist/img/user2-160x160.jpg')}}" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="{{url('/dashboard')}}" class="d-block">
            @if(Auth()->user()->user_type)
         &nbsp; <span> {{Auth()->user()?Auth()->user()->name:''}}</span>
        @else 
         &nbsp; <span> {{Auth()->user()?Auth()->user()->house_name:''}}</span>
        @endif
          </a>
        </div>
      </div>

      <!-- SidebarSearch Form -->
      <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="সার্চ করুন" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
            @if(Auth()->user()->user_type == 1 || Auth()->user()->user_type == 2)
            <li class="nav-item menu-open">
              <a href="{{url('/dashboard')}}" class="nav-link {{$convertroute[0] == 'dashboard' ? 'active' : '' }}">
                <i class="nav-icon fas fa-tachometer-alt"></i>
                <p>
                  <!--Dashboard--> ড্যাশবোর্ড
                </p>
              </a>
            </li>
            @endif
         
          @if(Auth()->user()->user_type == 1)
            <li class="nav-item">
            <a href="{{route('case.index')}}" class="nav-link {{$convertroute[0] == 'case' ? 'active' : '' }}">
                <i class="nav-icon fas fa-edit"></i>
                <p>
                  <!--Case--> মামলা
                </p>
              </a>
            </li>
            <li class="nav-item">
            <a href="{{route('cort.report')}}" class="nav-link {{$route == 'cort.report' ? 'active' : '' }}">
                <i class="nav-icon fas fa-edit"></i>
                <p>
                  <!--Case-->  রিপোর্ট (কোর্ট)
                </p>
              </a>
            
            </li>
         
          @endif


          @if(Auth()->user()->user_type == 2)
          <li class="nav-item">
          <a href="{{route('advocate.index')}}" class="nav-link {{$convertroute[0] == 'advocate' ? 'active' : '' }}">
              <i class="nav-icon fas fa-edit"></i>
              <p>
                <!--Advocate--> ক্লায়েন্ট
              </p>
            </a>
           
          </li>
           <li class="nav-item">
          <a href="{{route('user.index')}}" class="nav-link {{$convertroute[0] == 'user' ? 'active' : '' }}">
              <i class="nav-icon fas fa-edit"></i>
              <p>
                <!--Advocate--> রেফারেন্স ইউজার
              </p>
            </a>
           
          </li>

          <li class="nav-item">
            <a href="{{route('cort.report')}}" class="nav-link {{$route == 'cort.report' ? 'active' : '' }}">
                <i class="nav-icon fas fa-edit"></i>
                <p>
                  <!--Case-->  রিপোর্ট (কোর্ট)
                </p>
              </a>
            
          </li>
          <li class="nav-item">
            <a href="{{route('referenceuser.report')}}" class="nav-link {{$route == 'referenceuser.report' ? 'active' : '' }}">
                <i class="nav-icon fas fa-edit"></i>
                <p>
                  <!--Case-->  রিপোর্ট (রেফারেন্স ইউজার)
                </p>
              </a>
            
          </li>
          
        @endif

        @if(Auth()->user()->user_type == 4)
             <li class="nav-item">
          <a href="{{route('user.index')}}" class="nav-link {{$convertroute[0] == 'user' ? 'active' : '' }}">
              <i class="nav-icon fas fa-edit"></i>
              <p>
                <!--Advocate--> ক্লায়েন্ট
              </p>
            </a>
           
          </li>
        @endif
        
          <!-- <li class="nav-item">
            <a href="#" class="nav-link {{$convertroute[0] == 'case' ? 'active' : '' }}">
              <i class="nav-icon fas fa-edit"></i>
              <p>
                Case
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview menu_open">
             
              <li class="nav-item">
                <a href="{{route('case.index')}}" class="nav-link {{$convertroute[0] == 'case' ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Case</p>
                </a>
              </li>
            </ul>
          </li> -->
         
         
        
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>