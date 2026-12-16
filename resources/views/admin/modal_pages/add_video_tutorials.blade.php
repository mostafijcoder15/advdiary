@extends('admin.modal_pages.base')
<style>
    .listFlag{
        height: 20px;
        border-radius: 50%;
        width: 20px;
        margin-right: 5px;
    }

    .btn1{
        background-color: #141639c4 !important;
        color:white !important;
        border-radius: 20px;
        box-shadow:none !important;
    }
    .btn1:hover{
        background: #ffff !important;
        color: #141639c4 !important;
        border-radius: 20px;
        border: 1px solid #141639c4;
    }
    .clear-btn{
        border-radius: 18px 18px 18px 18px;
        color: white;
        font-weight: 700;
        height: 34px;
        margin-top: 5.5px;
        width: 5%;
        background-color: #ffbd59 !important;
        border: 1px solid #ffbd59;
    }
    .clear-btn:hover{
        border: 1px solid  #ffbd59;
        width: 5%;
        border-radius: 18px 18px 18px 18px;
        background-color: white !important;
        color: #ffbd59 !important;
        font-weight: 700;
        height: 34px;
        margin-top: 5.5px;
    }
</style>
@section('main')
<div class="container" style="background-color: white; border-radius: 6px;">
    <div class="row">
        <div class="col-md-12 p-3">
            <form class="modal-form" action="{{ url()->current() }}" method="POST" enctype="multipart/form-data">
            {{ csrf_field() }}
                <div class="row">
                    <div class="col-md-12" id="title">
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <div class="form-icon position-relative">
                                <input class="form-control" type="text" name="title" id="title">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12" id="description">
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <div class="form-icon position-relative">
                                <textarea class="form-control" name="description" id="description" row="5"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12" id="time_duration">
                        <div class="mb-3">
                            <label class="form-label">How many time?</label>
                            <div class="form-icon position-relative">
                                <input class="form-control" type="text" name="time_duration" id="time_duration">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label">Video Type</label>
                            <div class="form-icon position-relative">
                                <select class="form-control" name="video_type" id="video_type">
                                    <option selected disabled>Choose One</option>
                                    <option value="uploaded">Upload Video</option>
                                    <option value="youtube_link">YouTube Link</option> 
                                </select>
                            </div>
                        </div>
                    </div> 
                    <div class="col-md-12 d-none" id="video_upload">
                        <div class="mb-3">
                            <label class="form-label">Upload Video * <span class="text-danger">(Max: 50MB, mp4/mov/avi/mkv)</span></label>
                            <div class="form-icon position-relative">
                                <input class="form-control" type="file" name="uploaded_video" id="uploaded_video" accept="video/*">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Upload Thumbnail* <span class="text-danger">(Max: 2MB, jpg/png, 1280x720)</span></label>
                            <div class="form-icon position-relative">
                                <input class="form-control" type="file" name="thumbnail" id="thumbnail" accept="image/*">
                            </div>
                        </div>
                    </div> 
                    <div class="col-md-12 d-none" id="youtube_link">
                        <div class="mb-3">
                            <label class="form-label">Youtube Link*</label>
                            <div class="form-icon position-relative">
                                <input class="form-control" type="url" name="youtube_link" id="youtube_link">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="mt-2 text-center">
                            <button type="button" class="btn clear-btn" data-dismiss="modal" style="font-size: 13px; height: auto; width: auto; margin: 0px;">
                                Cancel
                            </button>
                            <button type="submit" class="btn btn1" style="padding: 5px 18px;">
                                {{ __('Save') }}
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<input type="hidden" value="{{url('/')}}" id="base">
<script>

    $(function(){
        // $('.select2').select2();
        $('#modal_page_footer').hide();

        $(document).ready(function(){
            $('#video_type').on('change', function(){
                var type = $(this).val();
                if(type == 'uploaded'){
                    $('#video_upload').removeClass('d-none');
                    $('#youtube_link').addClass('d-none');
                }else if(type == 'youtube_link'){
                    $('#youtube_link').removeClass('d-none');
                    $('#video_upload').addClass('d-none');
                }
            });
        });
    });


    </script>
@endsection
