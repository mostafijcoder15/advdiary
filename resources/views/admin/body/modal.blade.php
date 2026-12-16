<div class="modal fade" id="modal_page" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header" style="background-color: #141639; color: white;">
                <h5 class="modal-title" id="modal_page_title" style="font-weight: bold !important; margin-left: 10px;"></h5>
                <button type="button" class="close" data-dismiss="modal" style="color: #ffffff;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="modal_page_body" style="background-color: #8492a33d !important;"></div>

        </div>
    </div>
</div>



<script>
//Start of jquery
function wait_me(selector, config=null){

  if(config){

    selector.waitMe(config);

  }else{

    selector.waitMe({
      effect: 'facebook',
      //color: '#000',
      text: 'Please! Wait ...'
    });

  }

}

$(function(){

    $('#modal_page').on('submit', '.ajax-form', function(event){

        event.preventDefault();
        ajax_form(this, function(form){

          var replace_content=$(form).find('input[name=replace_content]').val();

          if(replace_content){

            url=$(form).find("input[name='replace_content']").data('replace');

            $(replace_content).waitMe({
              effect: 'facebook',
              text: 'Please! Wait ...'
            });

            $(replace_content).load(url, null, function(){

              $(replace_content).waitMe('hide');

            });

            $('#modal_page').modal('hide');

          }else window.location.reload();

        });

        });


    $('.open_modal_page').on('click', function(){

        let url=$(this).data('url');
        let title=$(this).data('title');

        if(!title) title='Modal Form';

        $('#modal_page_title').html(title);
        $('#modal_page').modal({show:true});

        $('#modal_page_body').load(url, null, function(){
        $('.tooltips').tooltip();
        });

    });

  $('.tooltips').tooltip();

  $('#modal_page').on('show.bs.modal', function(e){
      $('#modal_page_body').html("<h1 class='text-center mt-3'><i class='fa fa-refresh fa-spin fa-2x'></i></h1>");
  });

  $('#modal_page').on('hidden.bs.modal', function (e){
      $('#modal_page_body').empty();
  });



});
//End of jquery
</script>

