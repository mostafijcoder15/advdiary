@extends('admin.master')
<style>
    body {
        font-family: 'Quicksand', sans-serif !important;
    }
    .table {
        width: 100%;
        color: black;
    }
    .list_table thead tr th {
        font-size: 12px;
        font-weight: 700;
        background-color: #46399347 !important;
        text-transform: capitalize;
        color: #463993;
    }
    .list_table tbody tr td {
        font-size: 12px;
    }
    .list_table thead tr th {
        padding: 11px 6px 10px!important;
    }
    .list_table .institute_info {
        display: flex !important;
    }
    .list_table .institute_info .left {
        width: 45px;
        align-self: center;
    }
    .list_table .institute_info .left .fa {
        background: #f1f0fb;
        padding: 10px;
        border-radius: 100%;
        font-size: 14px;
        color: #2e1153;
    }
    tbody, td, tfoot, th, thead, tr {
        border-color: inherit;
        border-style: dashed;
        border-width: 0;
    }

    .btn2{
        background-color: #141639c4 !important;
        color:white !important;
        border-radius: 20px;
        box-shadow:none !important;
    }
    .btn2:hover{
        background: #ffff !important;
        color: #141639c4 !important;
        border-radius: 20px;
        border: 1px solid #141639c4;
    }
</style>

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
        <div class="col-md-12 bg-white p-2">                   
            <div class="row d-flex"> 
                <div class="col-md-8 page_title">
                    <h4 class=" mb-3" style="font-weight:bold !important; margin: 0px; color: #141639c4;">Video Tutorial List</h4>
                </div>
                <div class="col-md-4 text-right">
                    @if(\Auth::user()->user_type == 2)
                        <span class="btn btn2 open_modal_page" data-url="{{route('modal-get',['name'=>'add_video_tutorials'])}}" data-title="Add Video" style="font-size: 12px; font-weight: 600;">Add</span>
                    @endif
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                </div>
              </div>
            <div class="container py-4">
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
                        @php
                            function getYoutubeVideoId($url) {
                                preg_match('/(?:https?:\/\/)?(?:www\.)?(?:youtube\.com\/(?:watch\?v=|embed\/)|youtu\.be\/)([^\s&]+)/', $url, $matches);
                                return $matches[1] ?? null;
                            }
                        @endphp
                    @foreach($videos as $video)  
                        @php $videoId = getYoutubeVideoId($video->youtube_link); @endphp
                        <div class="col">
                            <div class="card h-100 shadow-sm border-0">
                                @if($video->video_type === 'uploaded' && $video->uploaded_video)
                                    <div class="position-relative">
                                        <a href="{{ asset('storage/' . $video->uploaded_video) }}" target="_blank">
                                            <div class="ratio ratio-16x9">
                                                <img src="{{ asset('storage/' . $video->thumbnail) }}" class="card-img-top" alt="Video Thumbnail" style="object-fit: cover;">
                                            </div>
                                            <span class="position-absolute top-50 start-50 translate-middle fs-3 text-white">
                                                ▶
                                            </span>
                                        </a>
                                    </div>

                                @elseif($video->video_type === 'youtube_link' && $videoId)
                                    <div class="position-relative">
                                        <a href="https://www.youtube.com/watch?v={{ $videoId }}" target="_blank">
                                            <div class="ratio ratio-16x9">
                                                <img src="https://img.youtube.com/vi/{{ $videoId }}/hqdefault.jpg" class="card-img-top" alt="Thumbnail" style="object-fit: cover;">
                                            </div>
                                            <span class="position-absolute top-50 start-50 translate-middle fs-3 text-white">
                                                ▶
                                            </span>
                                        </a>
                                    </div>

                                @endif
                                <div class="card-body p-2">
                                    <h6 class="card-title text-truncate" title="{{ $video->video_type === 'uploaded' ? ' Uploaded Video' :  'YouTube Link'}}">
                                        @if($video->video_type === 'uploaded')
                                            Uploaded Video
                                        @elseif($video->video_type === 'youtube_link')
                                            YouTube Link
                                        @endif
                                    </h6>
                                </div>
                                @if(\Auth::user()->user_type == 2)
                                    <button class="btn btn-danger confirm-text delete_video mt-1" data-id="{{ $video->id }}">Delete</button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="text-center pagaination float-left">

            </div>
        </div>
      </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    $(function(){
        $('.delete_video').on('click', function(){
            var id = $(this).attr("data-id");
            var form_data={
                _token: "{{ csrf_token() }}",
                delete_id: id,
            }
            Swal.fire({
                title: "Are you sure?",
                text: "You will not be able to recover this data!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                cancelButtonClass: "btn-info",
                confirmButtonText: "Yes, delete!",
                cancelButtonText: "No, cancel!",

            }).then((result) => {

                if(result.isConfirmed){
                    $.post("{{ route('modal-post', ['name'=>'delete_video_tutorial']) }}",form_data
                    ).done(function(res){
                        pop_up_msg(res.msg);
                        window.location.reload();
                    }).fail(function(err){
                        pop_up_msg(err_msg(err), 'error');
                    });
                }
            });

        });
    });
</script>
@endpush
