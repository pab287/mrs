var save_method; //for save method string
var lctable_Uom;
var $lctable_Uom = $('#table_Uom');
$(document).ready(function() {
  $('#toolbar').find('select').change(function () {
      $lctable_Uom.bootstrapTable('refreshOptions', {
          exportDataType: $(this).val()
      });
  });
  Uomlist();
  validate_unit_items();
});

function Uomlist(){
  $.ajax({
    url : "<?php echo site_url('Uom/ajax_list')?>",
    type: "POST",
    dataType: "JSON",
    success: function(data)
    {    
        var a = new Array();  
        
        for (x = 0; x < data.data.length; x++) {
          a[x] = {
            "code": data.data[x][0],
            "desc": data.data[x][1],
            "action": data.data[x][2], 
          };
        }
        $('#table_Uom').bootstrapTable({ data: a });
        $('#table_Uom').bootstrapTable('load',a);
    },
    error: function (jqXHR, textStatus, errorThrown){
      alert('Error get data from ajax');
    }
  });
}

function Uom_load_table_querybuilder(){                  
  var query = $('#sql-parsed').val();
  $.ajax({
    url : "<?php echo site_url('Uom/ajax_list_querybuilder')?>",
    type: "POST",
    dataType: "JSON",
    data: {query: query},
    success: function(data)
    {    
        var a = new Array();  
        
        for (x = 0; x < data.data.length; x++) {
          a[x] = {
            "code": data.data[x][0],
            "desc": data.data[x][1],
            "action": data.data[x][2], 
          };
        }
        $('#table_Uom').bootstrapTable('load', a);
        var $lctable_Uom = $('#table_Uom');

        $('#toolbar').find('select').change(function () {
            $lctable_Uom.bootstrapTable('refreshOptions', {
                exportDataType: $(this).val()
            });
        });
    },
    error: function (jqXHR, textStatus, errorThrown){
      alert('Error get data from ajax');
    }
  });
}

function Uom_reset_table_querybuilder(){
  $.ajax({
    url : "<?php echo site_url('Uom/ajax_list')?>",
    type: "POST",
    dataType: "JSON",
    success: function(data)
    {    
        var a = new Array();  
        
        for (x = 0; x < data.data.length; x++) {
          a[x] = {
            "code": data.data[x][0],
            "desc": data.data[x][1],
            "action": data.data[x][2], 
          };
        }
        $('#table_Uom').bootstrapTable('load', a);
        var $lctable_Uom = $('#table_Uom');
        
        $('#toolbar').find('select').change(function () {
            $lctable_Uom.bootstrapTable('refreshOptions', {
                exportDataType: $(this).val()
            });
        });
    },
    error: function (jqXHR, textStatus, errorThrown){
      alert('Error get data from ajax');
    }
  });
}


function add_Uom(){
save_method = 'add';
$('#form_Uom')[0].reset(); // reset form on modals
$('#modal_form_Uom').modal('show'); // show bootstrap modal
$('.modal-title').text('Add Unit Of Measure'); // Set Title to Bootstrap modal title
}

function edit_Uom(id)
{
  save_method = 'update';
  $('#form_Uom')[0].reset()
  $.ajax({
    url : "<?php echo site_url('Uom/ajax_edit')?>"+"/"+id,
    type: "GET",
    dataType: "JSON",
    success: function(data){         
      $('[name="id"]').val(data.id);
      $('[name="code"]').val(data.uom_code);
      $('[name="desc"]').val(data.uom_desc);
      $('#modal_form_Uom').modal('show'); // show bootstrap modal when complete loaded
      $('.modal-title').text('Edit Unit Of Measure'); // Set title to Bootstrap modal title
    },
    error: function (jqXHR, textStatus, errorThrown){
      alert('Error get data from ajax');
    }
  });
}

function save_Uom(){
  $('#form_Uom').submit();
}

var validate_unit_items = function(){
  $.validate({
    form: "#form_Uom",
    lang: "en",
    scrollToTopOnError : false,
    onSuccess: function (form) {
      save_Uom_data();
      return false;
    }
  });
}

function save_Uom_data(){
var url;
if(save_method == 'add') {
  url = "<?php echo site_url('Uom/ajax_add')?>";
}else{
  url = "<?php echo site_url('Uom/ajax_update')?>";
}
  $.ajax({
    url : url,
    type: "POST",
    data: $('#form_Uom').serialize(),
    dataType: "JSON",
    success: function(data){
        //if success close modal and reload ajax table
        $('#modal_form_Uom').modal('hide');
        Uomlist();
    }, error: function (jqXHR, textStatus, errorThrown){
        alert('Error adding / update data');
    }
  });
}

function delete_Uom(id){
  if(confirm('Are you sure delete this data?'))
  {
    // ajax delete data to database
      $.ajax({
        url : "<?php echo site_url('Uom/ajax_delete')?>/"+id,
        type: "POST",
        dataType: "JSON",
        success: function(data)
        {
            //if success reload ajax table
          $('#modal_form_Uom').modal('hide');
            Uomlist();
        },
        error: function (jqXHR, textStatus, errorThrown)
        {
            alert('Error adding / update data');
        }
    });    
  }
}

function view_Uom(id){
  save_method = 'update';
  $.ajax({
    url : "<?php echo site_url('Uom/ajax_edit')?>"+"/"+id,
    type: "GET",
    dataType: "JSON",
    success: function(data)
    {         
        window.location.replace("<?php echo site_url('Uomdt?id=')?>"+data.id);
    },
    error: function (jqXHR, textStatus, errorThrown)
    {
        alert('Error get data from ajax');
    }
  });
}   

function printlist_Uom()
{
  var query = $('#sql-parsed').val();
  if (query == "") 
  {
    window.open("<?php echo site_url('printlist_controller?id=')?>" + "all");
  }
  else
  {
    window.open("<?php echo site_url('printlist_controller?')?>" + encodeURIComponent(query));
  }
}



function Uom_create_query_builder()
{
  var rules_basic = {
    condition: 'AND',
    rules: [{
      "id": "desc"
    }]
  };

  $('#builder').queryBuilder({
    plugins: ['bt-tooltip-errors'],
    filters: 
    [
      {id: 'code',label: 'Code',type: 'string'},
      {id: 'desc',label: 'Desc',type: 'string'},
    ],
    rules: rules_basic
  });

  // reset builder
  $('.reset').on('click', function () {
      $('#builder').queryBuilder('reset');
      $(".json-parsed").empty();
      $(".sql-parsed").empty();
      Uom_reset_table_querybuilder();
  });

  // get rules & SQL
  $('.parse-sql').on('click', function () {
      // SQL
      var resSql = $('#builder').queryBuilder('getSQL', false);
      $(".sql-parsed").html(resSql.sql);
      Uom_load_table_querybuilder();
  });
}

