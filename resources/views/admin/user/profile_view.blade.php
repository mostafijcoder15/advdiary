@extends('admin.master')

    @section('admin')

    <style>
        .fw-800 {
            font-weight: 800 !important;
            font-size: 1.5rem;
        }

        .bg-success {
            background-color: #1A45AC !important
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
            <div class="card">
              <div class="card-header" style="background-color: #16183f69;">
                <h3 class="card-title fw-800" style="padding-top:7px; ">User Profile </h3>
                <a style="float:right;" class="btn btn-danger" href="{{ route('user.profile') }}"> Edit</a>
              </div>
               <div class="d-flex flex-column flex-grow-1 h-100 gap-4 overflow-auto rounded-3 p-4 no-print">
                    <div class="p-4" style="max-width: 80rem;">
                        <!-- Profile Card -->
                        <div class="card shadow-lg rounded-3 overflow-hidden">
                        <!-- Top Banner -->
                        <div class="bg-success" style="height: 8rem;"></div>

                        <!-- Profile Info -->
                        <div class="position-relative px-4 pb-4">
                            <!-- Profile Image -->

                            <div class="position-absolute" style="top: -4rem; left: 1.5rem;">
                            <img src="{{asset($user->user_image ? $user->user_image:'dist/img/user2-160x160.jpg')}}" alt="Profile Photo"
                                class="rounded-circle border border-4 border-white shadow object-fit-cover"
                                style="width: 8rem; height: 8rem;">
                            </div>
                        </div>

                        <!-- Details Grid -->
                        <div class="px-4 pb-4 row g-4 mt-5">
                            <!-- Left Section -->
                            <div class="col-12 col-md-6">
                            <h3 class="h6 fw-800 text-secondary border-bottom pb-2">Personal Information</h3>
                            <p><span class="fw-semibold">Name:</span> {{ $user->name }}</p>
                            <p><span class="fw-semibold">Phone:</span> {{ $user->phone }}</p>
                            <p><span class="fw-semibold">Email:</span> {{ $user->email }}</p>

                            </div>

                            <!-- Right Section -->
                            <div class="col-12 col-md-6">
                            <h3 class="h6 fw-800 text-secondary border-bottom pb-2">Location Details</h3>
                            <p><span class="fw-semibold">Address:</span> {{ $user->address }}</p>
                            {{-- <p><span class="fw-semibold">Joining Date:</span> {{ $user->created_at }}</p> --}}
                            </div>
                        </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-end mt-4 gap-2">
                        @if($user->user_type == 2)
                            <a href="{{ route('advocate.index') }}" class="btn btn-danger px-4">Back</a>
                        @else
                            <a href="{{ route('case.index') }}" class="btn btn-danger px-4">Back</a>
                        @endif
                        </div>
                    </div>
                </div>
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
