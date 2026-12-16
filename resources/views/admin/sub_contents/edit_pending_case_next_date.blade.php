<div class="col-md-12 mb-4 mt-4">
    <div  style="width: 100%;">
        <div class="panel-body" style="padding:10px; background-color: #46399347;  border: 1px solid #e9e5e5; border-radius: 5px;">
            <form method="POST" action="{{route('modal-post', ['name'=>'add_pending_case_next_date'])}}" class="edit_form" enctype="multipart/form-data"> 
                <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                <input type="hidden" name="case_id" value="{{ $next_date_case->id }}" />
              <div class="row">   
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label"> Next Date <span style="color:red;"> &nbsp; * </span></label>
                            <div class="form-icon position-relative">
                                <input type="text" name="next_date" class="form-control" id="next_date" placeholder="dd-mm-yyyy" autocomplete="off">
                            </div>
                        </div>
                    </div>  

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Fixed For/Step <span style="color:red;"> &nbsp; * </span></label>
                            <div class="form-icon position-relative">
                                <select class="form-control" name="fixed_for_id">
                                    <option selected disabled>Select step</option>
                                    @foreach($fixed_for_steps as $row)
                                        <option value="{{ $row->id }}">{{ $row->fixed_for }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label"> Payment <span style="color:red;"> &nbsp;</span></label>
                            <div class="form-icon position-relative">
                                <input type="number" name="payment" class="form-control" id="payment" placeholder="00" autocomplete="off">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="text-right">
                        <button type="button" class="btn cancel_button mr-1 btn-cancel close_form" style="background-color: #ffbd59 !important; border: 2px solid #ffbd59; color: white;border-radius: 18px; padding: 2px 6px;" >
                            Cancel
                        </button>
                        <button class="btn" style="background-color: #141639c4 !important; border: 2px solid #141639c4; color: white;border-radius: 18px; padding: 2px 6px;">Update</button>                      
                    </div>
                </div>  
            </form>  
        </div>
    </div>
</div>
 

<script>
    $(function(){

        $('#next_date').flatpickr({
            //enableTime: true,
            disableMobile: "true",
            dateFormat:'d-m-Y',
        });

        $('.edit_form').on('submit', function(event){
            event.preventDefault();
            var self = $(this); 
            ajax_form(self, function(self){
               window.location.reload();
            });
        });
         

        $('.btn-cancel').on('click', function(){ 
            $('.edit_data').addClass('d-none');
        });
    });
</script>