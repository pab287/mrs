
		
                var save_method; //for save method string
                var lctable_Departments;
                var $lctable_Departments = $('#table_purpose');
                $(document).ready(function() {
                  $('#toolbar').find('select').change(function () {
                      $lctable_Departments.bootstrapTable('refreshOptions', {
                          exportDataType: $(this).val()
                      });
                  });


                  PurposeList();
                });

                function PurposeList()
                {
                  $.ajax({
                    url : "<?php echo site_url('Purpose/ajax_list')?>",
                    type: "POST",
                    dataType: "JSON",
                    success: function(data)
                    {    
                        var a = new Array();  
                        
                        for (x = 0; x < data.data.length; x++) {
                          a[x] = 
                          {
              							 "purpose": data.data[x][0],
                            "detail": data.data[x][1],
              							 "action": data.data[x][2], 
                          };
                        }
                        console.log(a);
                        $('#table_purpose').bootstrapTable({ data: a });
                        $('#table_purpose').bootstrapTable('load',a);
                    },
                    error: function (jqXHR, textStatus, errorThrown)
                    {
                        alert('Error get data from ajax');
                    }
                  });
                }

 

              

             
              function add_purpose()
              {
                save_method = 'add';
                $('#form_purpose')[0].reset(); // reset form on modals
                $('#modal_form_purpose').modal('show'); // show bootstrap modal
                $('.modal-title').text('Add Departments'); // Set Title to Bootstrap modal title
              }
              
               function edit_purpose(id)
              {
                  save_method = 'update';
                  $('#form_purpose')[0].reset()
                  $.ajax({
                    url : "<?php echo site_url('Purpose/ajax_edit/')?>/" + id,
                    type: "GET",
                    dataType: "JSON",
                    success: function(data)
                    {         
                        $('[name="id"]').val(data.id);
                        $('[name="purpose"]').val(data.purpose);
                       $('[name="detail"]').val(data.detail);
                       $('#modal_form_purpose').modal('show'); // show bootstrap modal when complete loaded
                       $('.modal-title').text('Edit Departments'); // Set title to Bootstrap modal title
                    },
                    error: function (jqXHR, textStatus, errorThrown)
                    {
                        alert('Error get data from ajax');
                    }
                  });
              }

              function save_purpose()
              {
                var url;
                if(save_method == 'add') 
                {
                    url = "<?php echo site_url('Purpose/ajax_add')?>";
                }
                else
                {
                  url = "<?php echo site_url('Purpose/ajax_update')?>";
                }

                    $.ajax({
                      url : url,
                      type: "POST",
                      data: $('#form_purpose').serialize(),
                      dataType: "JSON",
                      success: function(data)
                      {
                         //if success close modal and reload ajax table
                         $('#modal_form_purpose').modal('hide');
                         PurposeList();
                      },
                      error: function (jqXHR, textStatus, errorThrown)
                      {
                          alert('Error adding / update data');
                      }
                  });
              }

			 function delete_purpose(id)
              {
                if(confirm('Are you sure delete this data?'))
                {
                  // ajax delete data to database
                    $.ajax({
                      url : "<?php echo site_url('Purpose/ajax_delete')?>/"+id,
                      type: "POST",
                      dataType: "JSON",
                      success: function(data)
                      {
                         //if success reload ajax table
                        $('#modal_form_purpose').modal('hide');
                         PurposeList();
                      },
                      error: function (jqXHR, textStatus, errorThrown)
                      {
                          alert('Error adding / update data');
                      }
                  });
                   
                }
              }
   
          
          
