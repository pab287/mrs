var save_method; //for save method string
var lctable_Section;
var $lctable_Section = $('#table_Section');
$(document).ready(function() {
  $('#toolbar').find('select').change(function () {
      $lctable_Section.bootstrapTable('refreshOptions', {
          exportDataType: $(this).val()
      });
  });

  setTimeout(function(){
  $("#company").select2({ width: "100%", allowClear: true, placeholder: "Choose an option" });
  }, 200);
  Sectionlist();
  validate_section_items();
});

function Sectionlist(){
  $.ajax({
    url : "<?php echo site_url('Section/ajax_list'); ?>",
    type: "POST",
    dataType: "JSON",
    success: function(data){    
      var a = new Array();  
      for (x = 0; x < data.data.length; x++) {
        a[x] = {
          "code": data.data[x][0],
          "desc": data.data[x][1],
          "action": data.data[x][2], 
          "comp": data.data[x][3], 
        };
      }
      $('#table_Section').bootstrapTable({ data: a });
      $('#table_Section').bootstrapTable('load',a);
    }, error: function (jqXHR, textStatus, errorThrown){
      alert('Error get data from ajax');
    }
  });
}

function Section_load_table_querybuilder(){                  
  var query = $('#sql-parsed').val();
  $.ajax({
    url : "<?php echo site_url('Section/ajax_list_querybuilder'); ?>",
    type: "POST",
    dataType: "JSON",
    data: {query: query},
    success: function(data){    
      var a = new Array();  
      for (x = 0; x < data.data.length; x++) {
        a[x] = {
          "code": data.data[x][0],
          "desc": data.data[x][1],
          "action": data.data[x][2], 
        };
      }

      $('#table_Section').bootstrapTable('load', a);
      var $lctable_Section = $('#table_Section');

      $('#toolbar').find('select').change(function () {
          $lctable_Section.bootstrapTable('refreshOptions', {
              exportDataType: $(this).val()
          });
      });
    }, error: function (jqXHR, textStatus, errorThrown)
    {
        alert('Error get data from ajax');
    }
  });
}

function Section_reset_table_querybuilder(){
  $.ajax({
    url : "<?php echo site_url('Section/ajax_list'); ?>",
    type: "POST",
    dataType: "JSON",
    success: function(data)
    {    
        var a = new Array();  
        
        for (x = 0; x < data.data.length; x++) {
          a[x] = 
          {
            "code": data.data[x][0],
            "desc": data.data[x][1],
            "action": data.data[x][2], 
          };
        }
        $('#table_Section').bootstrapTable('load', a);
        var $lctable_Section = $('#table_Section');
        
        $('#toolbar').find('select').change(function () {
            $lctable_Section.bootstrapTable('refreshOptions', {
                exportDataType: $(this).val()
            });
        });
    },
    error: function (jqXHR, textStatus, errorThrown)
    {
        alert('Error get data from ajax');
    }
  });
}


function add_Section(){
  save_method = 'add';
  $('#form_Section')[0].reset(); // reset form on modals
  $('#modal_form_Section').modal('show'); // show bootstrap modal
  $('.modal-title').text('Add Project'); // Set Title to Bootstrap modal title
}

function edit_Section(id){
  save_method = 'update';
  $('#form_Section')[0].reset()
  $.ajax({
    url : "<?php echo site_url('section/ajax_edit'); ?>"+"/"+id,
    type: "GET",
    dataType: "JSON",
    success: function(data){         
      $('[name="id"]').val(data.id);
      $('[name="code"]').val(data.code);
      $('[name="desc"]').val(data.desc);
      $('#company').select2().val(data.company).trigger("change");
      $('#modal_form_Section').modal('show'); // show bootstrap modal when complete loaded
      $('.modal-title').text('Edit Project'); // Set title to Bootstrap modal title
      $("#company").select2({ width: "100%" });
    },
    error: function (jqXHR, textStatus, errorThrown)
    {
        alert('Error get data from ajax');
    }
  });
}

function save_Section(){
  $('#form_Section').submit();
}

var validate_section_items = function(){
  $.validate({
    form: "#form_Section",
    lang: "en",
    scrollToTopOnError : false,
    onSuccess: function (form) {
      save_section_data();
      return false;
    }
  });
}

function save_section_data(){
  var url;
  if(save_method == 'add') {
      url = "<?php echo site_url('Section/ajax_add')?>";
  }else{
    url = "<?php echo site_url('Section/ajax_update')?>";
  }

  $.ajax({
    url : url,
    type: "POST",
    data: $('#form_Section').serialize(),
    dataType: "JSON",
    success: function(data){
      $('#modal_form_Section').modal('hide');
      Sectionlist();
    }, error: function (jqXHR, textStatus, errorThrown){
        alert('Error adding / update data');
    }
});
}

function delete_Section(id){
if(confirm('Are you sure delete this data?'))
{
  // ajax delete data to database
    $.ajax({
      url : "<?php echo site_url('Section/ajax_delete'); ?>"+"/"+id,
      type: "POST",
      dataType: "JSON",
      success: function(data)
      {
          //if success reload ajax table
        $('#modal_form_Section').modal('hide');
          Sectionlist();
      },
      error: function (jqXHR, textStatus, errorThrown)
      {
          alert('Error adding / update data');
      }
  });  
}

function view_Section(id){
  save_method = 'update';
  //Ajax Load data from ajax
  $.ajax({
    url : "<?php echo site_url('Section/ajax_edit/')?>/" + id,
    type: "GET",
    dataType: "JSON",
    success: function(data){         
      window.location.replace("<?php echo site_url('Sectiondt?id=')?>"+data.id);
    }, error: function (jqXHR, textStatus, errorThrown){
      alert('Error get data from ajax');
    }
  });
}   
}

function printlist_Section(){
  var query = $('#sql-parsed').val();
  if (query == "") {
    window.open("<?php echo site_url('printlist_controller?id=')?>" + "all");
  }else{
    window.open("<?php echo site_url('printlist_controller?')?>" + encodeURIComponent(query));
  }
}