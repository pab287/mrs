

var save_method; //for save method string
var lctable_Itemcategory;
var $lctable_Itemcategory = $('#table_Itemcategory');
$(document).ready(function() {
  $('#toolbar').find('select').change(function () {
      $lctable_Itemcategory.bootstrapTable('refreshOptions', {
          exportDataType: $(this).val()
      });
  });
  Itemcategorylist();
});

function Itemcategorylist(){
  $.ajax({
    url : "<?php echo site_url('itemcategory/ajax_list'); ?>",
    type: "POST",
    dataType: "JSON",
    success: function(data){    
      var a = new Array();  
      for (x = 0; x < data.data.length; x++) {
        a[x] = {
          "code": data.data[x][0],
          "description": data.data[x][1],
          "action": data.data[x][2], 
        };
      }
      $('#table_Itemcategory').bootstrapTable({ data: a });
      $('#table_Itemcategory').bootstrapTable('load',a);
    },
    error: function (jqXHR, textStatus, errorThrown){
      alert('Error get data from ajax');
    }
  });
}

function add_Itemcategory(){
  save_method = 'add';
  $('#form_Itemcategory')[0].reset(); // reset form on modals
  $('#modal_form_Itemcategory').modal('show'); // show bootstrap modal
  $('.modal-title').text('Add Itemcategory'); // Set Title to Bootstrap modal title
}

function edit_Itemcategory(id){
  save_method = 'update';
  $('#form_Itemcategory')[0].reset()
  $.ajax({
    url : "<?php echo site_url('itemcategory/ajax_edit'); ?>"+"/"+id,
    type: "GET",
    dataType: "JSON",
    success: function(data){         
      $('[name="id"]').val(data.id);
      $('[name="code"]').val(data.code);
      $('[name="description"]').val(data.description);
      $('#modal_form_Itemcategory').modal('show');
      $('.modal-title').text('Edit Item category');
    }, error: function (jqXHR, textStatus, errorThrown){
      toastr.error('Error get data from ajax', 'item category', { timeOut: 5000 });
    }
  });
}

function save_Itemcategory(){
  var url;
  if(save_method == 'add') {
    url = "<?php echo site_url('itemcategory/ajax_add'); ?>";
  }else{
    url = "<?php echo site_url('itemcategory/ajax_update'); ?>";
  }

  $.ajax({
    url : url,
    type: "POST",
    data: $('#form_Itemcategory').serialize(),
    dataType: "JSON",
    success: function(data){
      $('#modal_form_Itemcategory').modal('hide');
      Itemcategorylist();

      if (save_method == 'add') {
        toastr.success('Successfully saved new Category');
      } else {
        toastr.success('Successfully updated Category');
      }
    }, error: function (jqXHR, textStatus, errorThrown){
      toastr.error('Error adding / update data', 'item category', { timeOut: 5000 });
    }
  });
}

function delete_Itemcategory(id){
  if(confirm('Are you sure delete this data?')){
    $.ajax({
      url : "<?php echo site_url('itemcategory/ajax_delete'); ?>"+"/"+id,
      type: "POST",
      dataType: "JSON",
      success: function(data){
        $('#modal_form_Itemcategory').modal('hide');
        Itemcategorylist();
        toastr.success('Successfully deleted Category');
      }, error: function (jqXHR, textStatus, errorThrown){
        toastr.error('Error adding / update data', 'item category', { timeOut: 5000 });
      }
    });  
  }
}

function view_Itemcategory(id){
  save_method = 'update';
  $.ajax({
    url : "<?php echo site_url('itemcategory/ajax_edit'); ?>"+"/"+id,
    type: "GET",
    dataType: "JSON",
    success: function(data){         
      window.location.replace("<?php echo site_url('itemcategory?id=')?>"+data.id);
    }, error: function (jqXHR, textStatus, errorThrown){
      toastr.error('Error get data from ajax', 'item category', { timeOut: 5000 });
    }
  });
}