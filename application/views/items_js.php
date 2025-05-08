var save_method; //for save method string
var lctable_Inventoryitems;
var $lctable_Inventoryitems = $('#table_Inventoryitems');

$(document).ready(function() {
  $('#toolbar').find('select').change(function () {
      $lctable_Inventoryitems.bootstrapTable('refreshOptions', {
          exportDataType: $(this).val()
      });
  });

    $("#company").select2({
      placeholder: "Select an option",
      allowClear: true,
    });
    $("#uom").select2({
      placeholder: "Select a option",
      allowClear: true,
    });
    
  //Inventoryitems_create_query_builder();
  setTimeout(function(){
    $(".form-control.select2").select2({ width: "100%", allowClear: true });
    $("#item_category").select2({
      width: "100%",
      placeholder: "Select a option",
      allowClear: true,
      ajax: {
          global: false,
          url: "<?php echo site_url('itemcategory/get_select2_items'); ?>",
          dataType: "json",
          delay: 250,
          processResults: function (data) {
              return data;
          }
      }
    });

  }, 200);
  Inventoryitemslist();
  validate_inventory_items();
});

function Inventoryitemslist(){
  $.ajax({
    url : "<?php echo site_url('Inventoryitems/list_all_items')?>",
    type: "POST",
    dataType: "JSON",
    success: function(data){    
        var a = new Array();  
        for (x = 0; x < data.data.length; x++) {
          a[x] = {
            "uom": data.data[x][0],
            "item": data.data[x][1],
            "code": data.data[x][2],
            "company": data.data[x][3],
            "category": data.data[x][4],
            "action": data.data[x][5], 
          };
        }
        $('#table_Inventoryitems').bootstrapTable({ data: a });
        $('#table_Inventoryitems').bootstrapTable('load',a);
    },
    error: function (jqXHR, textStatus, errorThrown){
      alert('Error get data from ajax');
    }
  });
}

function Inventoryitems_load_table_querybuilder(){                  
  var query = $('#sql-parsed').val();
  $.ajax({
    url : "<?php echo site_url('Inventoryitems/ajax_list_querybuilder'); ?>",
    type: "POST",
    dataType: "JSON",
    data: {query: query},
    success: function(data){    
        var a = new Array();  
        for (x = 0; x < data.data.length; x++) {
          a[x] = {
            "inventorycode": data.data[x][0],
            "barcode": data.data[x][1],
            "item_description": data.data[x][2],
            "uom": data.data[x][3],
            "non_stock": data.data[x][4],
            "item_category": data.data[x][5],
            "action": data.data[x][6], 
          };
        }

        $('#table_Inventoryitems').bootstrapTable('load', a);
        var $lctable_Inventoryitems = $('#table_Inventoryitems');

        $('#toolbar').find('select').change(function () {
            $lctable_Inventoryitems.bootstrapTable('refreshOptions', {
                exportDataType: $(this).val()
            });
        });
    },
    error: function (jqXHR, textStatus, errorThrown){
      alert('Error get data from ajax');
    }
  });
}

function Inventoryitems_reset_table_querybuilder(){
  $.ajax({
    url : "<?php echo site_url('Inventoryitems/ajax_list'); ?>",
    type: "POST",
    dataType: "JSON",
    success: function(data){    
        var a = new Array();  
        for (x = 0; x < data.data.length; x++) {
          a[x] = {
              "inventorycode": data.data[x][0],
              "barcode": data.data[x][1],
              "item_description": data.data[x][2],
              "uom": data.data[x][3],
              "non_stock": data.data[x][4],
              "item_category": data.data[x][5],
              "action": data.data[x][6], 
          };
        }
        $('#table_Inventoryitems').bootstrapTable('load', a);
        var $lctable_Inventoryitems = $('#table_Inventoryitems');
        
        $('#toolbar').find('select').change(function () {
            $lctable_Inventoryitems.bootstrapTable('refreshOptions', {
                exportDataType: $(this).val()
            });
        });
    }, error: function (jqXHR, textStatus, errorThrown){
      alert('Error get data from ajax');
    }
  });
}


function add_Inventoryitems(){
save_method = 'add';
$('#form_Inventoryitems')[0].reset(); // reset form on modals
$('#modal_form_Inventoryitems').find(".select2").val("").trigger("change");
$('#modal_form_Inventoryitems').modal('show'); // show bootstrap modal
$('.modal-title').text('Add Inventory item'); // Set Title to Bootstrap modal title
}

function edit_Inventoryitems(id){
  save_method = 'update';
  $('#form_Inventoryitems')[0].reset()
  $.ajax({
    url : "<?php echo site_url('Inventoryitems/ajax_edit')?>"+"/"+id,
    type: "GET",
    dataType: "JSON",
    success: function(data){         
      $('[name="id"]').val(data.id);
      $('[name="inventorycode"]').val(data.stockCode);
      $('[name="item_code"]').val(data.inventorycode);
      $('[name="item_description"]').val(data.item_description);
      $('#uom').select2().val(data.uom).trigger("change");
      $('#company.select2').val(data.company).trigger("change");
      
      $("#item_category").empty();
      if((typeof data.item_category !== "undefined" && data.item_category !== "0") &&
      (typeof data.category_desc !== "undefined" && data.category_desc)){
        var tempCat = new Option(data.category_desc, data.item_category, true, true);
        $("#item_category").html(tempCat);
      }

      $('#modal_form_Inventoryitems').modal('show'); // show bootstrap modal when complete loaded
      $('.modal-title').text('Edit Inventoryitems'); // Set title to Bootstrap modal title
      setTimeout(function(){
        $(".form-control.select2").select2({ width: "100%" });
        $("#item_category").select2({
          width: "100%",
          placeholder: "Select a option",
          allowClear: true,
          ajax: {
              global: false,
              url: "<?php echo site_url('itemcategory/get_select2_items'); ?>",
              dataType: "json",
              delay: 250,
              processResults: function (data) {
                  return data;
              }
          }
        });
      }, 200);
    },  error: function (jqXHR, textStatus, errorThrown){
      alert('Error get data from ajax');
    }
  });
}

function save_Inventoryitems(){
  $("#form_Inventoryitems").submit();
}

var validate_inventory_items = function(){
  $.validate({
    form: "#form_Inventoryitems",
    lang: "en",
    scrollToTopOnError : false,
    onSuccess: function (form) {
      save_Inventoryitems_data();
      return false;
    }
  });
} 

function save_Inventoryitems_data(){
  var url;
  if(save_method == 'add') {
    url = "<?php echo site_url('Inventoryitems/ajax_add')?>";
  }else{
    url = "<?php echo site_url('Inventoryitems/ajax_update')?>";
  }

  $.ajax({
    url : url,
    type: "POST",
    data: $('#form_Inventoryitems').serialize(),
    dataType: "JSON",
    success: function(data){
        $('#modal_form_Inventoryitems').modal('hide');
        Inventoryitemslist();
        if (save_method == 'add') {
          toastr.success('Successfully saved new Item');
        } else {
          toastr.success('Successfully updated Item');
        }
    }, error: function (jqXHR, textStatus, errorThrown){
      alert('Error adding / update data');
    }
  });
}

function delete_Inventoryitems(id){
  if(confirm('Are you sure delete this data?')){
    // ajax delete data to database
      $.ajax({
        url : "<?php echo site_url('Inventoryitems/ajax_delete')?>"+"/"+id,
        type: "POST",
        dataType: "JSON",
        success: function(data)
        {
            //if success reload ajax table
          $('#modal_form_Inventoryitems').modal('hide');
            Inventoryitemslist();
            toastr.success('Successfully deleted an item');
        },
        error: function (jqXHR, textStatus, errorThrown)
        {
            alert('Error adding / update data');
        }
    }); 
  }
}

function view_Inventoryitems(id){
  save_method = 'update';
  $.ajax({
    url : "<?php echo site_url('Inventoryitems/ajax_edit')?>"+"/"+id,
    type: "GET",
    dataType: "JSON",
    success: function(data)
    {         
        window.location.replace("<?php echo site_url('Inventoryitemsdt?id=')?>"+data.id);
    },
    error: function (jqXHR, textStatus, errorThrown)
    {
        alert('Error get data from ajax');
    }
  });
}   

function printlist_Inventoryitems(){
  var query = $('#sql-parsed').val();
  if (query == "") {
    window.open("<?php echo site_url('printlist_controller?id=')?>" + "all");
  }else{
    window.open("<?php echo site_url('printlist_controller?')?>" + encodeURIComponent(query));
  }
}

function Inventoryitems_create_query_builder(){
  var rules_basic = {
    condition: 'AND',
    rules: [{
      "id": "item_description"
    }]
  };

  $('#builder').queryBuilder({
    plugins: ['bt-tooltip-errors'],
    filters: [
      {id: 'inventorycode',label: 'Inventorycode',type: 'string'},
      {id: 'barcode',label: 'Barcode',type: 'string'},
      {id: 'item_description',label: 'Item Description',type: 'string'},
      {id: 'uom',label: 'Uom',type: 'string'},
      {id: 'non_stock',label: 'Non Stock',type: 'string'},
      {id: 'item_category',label: 'Item Category',type: 'string'},
    ], rules: rules_basic
  });

  // reset builder
  $('.reset').on('click', function () {
      $('#builder').queryBuilder('reset');
      $(".json-parsed").empty();
      $(".sql-parsed").empty();
      Inventoryitems_reset_table_querybuilder();
  });

  // get rules & SQL
  $('.parse-sql').on('click', function () {
      // SQL
      var resSql = $('#builder').queryBuilder('getSQL', false);
      $(".sql-parsed").html(resSql.sql);
      Inventoryitems_load_table_querybuilder();
  });
}

