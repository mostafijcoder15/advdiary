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
                <h2 class="card-title" style="padding-top:7px; font-size: 20px !important;">Create Book</h2>
                <a style="float:right;" class="btn btn2" href="{{ route('books.index') }}"> Back</a>
              </div>
                <!-- /.card-header -->
                <form  action="{{route('modal-post',['name'=>'store_book'])}}" method="post" class="create_form">
                    @csrf
                    <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                        <div class="mb-3">
                                <label class="form-label fw-bold">Book Heading</label>
                                <input type="text" name="heading" class="form-control" placeholder="Enter book heading" required>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div id="chaptersWrapper">
                                <!-- Chapter Template -->
                                <div id="chapterTemplate_0" class="mb-4 p-3 border rounded bg-light">

                                    <!-- Chapter Row -->
                                    <div class="row g-2 align-items-center mb-2">
                                        <div class="col">
                                            <input type="text" name="chapter[0][title]" class="form-control" placeholder="Chapter title">
                                        </div>
                                        <div class="col">
                                            <input type="text" name="chapter[0][url]" class="form-control" placeholder="Chapter URL">
                                        </div>
                                        <div class="col-auto">
                                            <!-- প্রথম chapter এ remove থাকবে না -->
                                        </div>
                                    </div>

                                    <!-- Subchapter List -->
                                    <div class="sub-list"></div>

                                    <!-- Add Subchapter -->
                                    <button type="button" class="btn btn-sm btn-outline-info mt-2 addSubBtn" data-chapter-index="0">+ Add Subchapter</button>
                                </div>

                            </div>

                            <!-- Add Chapter -->
                            <button type="button" id="addChapter" class="btn btn-danger mt-3">+ Add Chapter</button>

                            <!--Sucontent-->
                        </div>

                    </div>
                    </div>
                    <!-- /.card-body -->
                    <div class="card-footer">
                        {{-- <button type="button" id="addChapterBtn" class="btn btn-primary">+ Add Chapter</button> --}}
                        <button  class="btn btn2" style="float:right;">Save</button>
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

        $('.create_form').on('submit', function(e){
            e.preventDefault();
            var self = $(this);
            ajax_form(self, function(res){

            });
        });

        let chapterCount = 1;

        // Add Chapter
        $('#addChapter').on('click', function(){
            let chapterKey = chapterCount++;
            let newChapter = `
                <div id="chapterTemplate_${chapterKey}" class="mb-4 p-3 border rounded bg-light">
                    <div class="row g-2 align-items-center mb-2">
                        <div class="col">
                            <input type="text" name="chapter[${chapterKey}][title]" class="form-control" placeholder="Chapter title">
                        </div>
                        <div class="col">
                            <input type="text" name="chapter[${chapterKey}][url]" class="form-control" placeholder="Chapter URL">
                        </div>
                        <div class="col-auto">
                            <button type="button" class="btn btn-outline-danger btn-sm remove-chapter">✕</button>
                        </div>
                    </div>

                    <div class="sub-list"></div>
                    <button type="button" class="btn btn-sm btn-outline-info mt-2 addSubBtn" data-chapter-index="${chapterKey}">+ Add Subchapter</button>
                </div>
            `;
            $('#chaptersWrapper').append(newChapter);
        });

        // Add Subchapter
        $(document).on('click', '.addSubBtn', function(){
            let chapterKey = $(this).data('chapter-index');
            let subList = $(`#chapterTemplate_${chapterKey}`).find('.sub-list');

            let newSub = `
                <div class="row g-2 align-items-center mt-2 p-2 border rounded bg-white shadow-sm">
                    <div class="col">
                        <input type="text" name="chapter[${chapterKey}][subchapters][title][]" class="form-control" placeholder="Subchapter title">
                    </div>
                    <div class="col">
                        <input type="text" name="chapter[${chapterKey}][subchapters][url][]" class="form-control" placeholder="Subchapter URL">
                    </div>
                    <div class="col-auto">
                        <button type="button" class="btn btn-outline-info btn-sm remove-sub">✕</button>
                    </div>
                </div>
            `;
            subList.append(newSub);
        });

        // Remove Chapter
        $(document).on('click', '.remove-chapter', function(){
            $(this).closest('[id^=chapterTemplate]').remove();
        });

        // Remove Subchapter
        $(document).on('click', '.remove-sub', function(){
            $(this).closest('.row').remove();
        });
    });


</script>

  {{-- <script src="https://code.jquery.com/jquery-3.5.1.js"></script> --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
<script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="{{asset('jqueryvalidation/register.js')}}">  </script>
@endpush
