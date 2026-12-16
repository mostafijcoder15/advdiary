@extends('admin.master')
<style>
    body {
        font-family: 'Quicksand', sans-serif !important;
    }

    .book-list {
        font-size: 1.2rem; /* bigger font */
        line-height: 1.6;
    }
    .book-list li::before {
        content: "→ "; /* arrow symbol */
        color: #463993;
        font-weight: bold;
        margin-right: 5px;
    }
    .subchapter-list {
        border-top: 1px solid #ddd;
        border-bottom: 1px solid #ddd;
        padding: 8px 15px;
        margin-top: 5px;
        margin-bottom: 10px;
        background: #f9f9f9;
        border-radius: 6px;
    }
    .subchapter-list li::before {
        content: "↳ "; /* smaller arrow for subchapter */
        color: #555;
        font-weight: bold;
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
                        <h4 class=" mb-3" style="font-weight:bold !important; margin: 0px; color: #141639c4;">Books Details</h4>
                    </div>
                    <div class="col-md-4 text-right">
                        <a href="{{ route('books.index') }}" class="btn btn2" style="font-size: 12px; font-weight: 600;">Back</a>
                    </div>
                </div>
                <div class="card shadow-sm">
                    <div class="card-header text-white" style="background-color: #12385a47 !important;">
                        <h4 class="mb-0" style="color: rgb(32, 9, 136);">Heading : {{ $book->heading }}</h4>
                    </div>
                    <div class="card-body book-list">
                        @if($book->chapters->count())
                            <ul class="list-unstyled">
                                @foreach($book->chapters as $chapter)
                                    <li class="mb-2">
                                        <strong style="color: rgb(32, 9, 136);">Chapter :</strong> <a href="{{ $chapter->url_link ?? '#' }}" target="_blank()">{{ $chapter->title }}</a>

                                        @if($chapter->subchapters->count())
                                            <div class="subchapter-list mt-2 ms-4">
                                                <strong>Sub Chapter :</strong>
                                                <ul class="list-unstyled mt-2">
                                                    @foreach($chapter->subchapters as $sub)
                                                        <li><a href="{{ $sub->url_link ?? '#' }}" target="_blank()">{{ $sub->title }}</a></li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

</section>

@endsection

@push('scripts')
<script>
    $(function(){
        $('.delete_books').on('click', function(){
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
                    $.post("{{ route('modal-post', ['name'=>'delete_books']) }}",form_data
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
