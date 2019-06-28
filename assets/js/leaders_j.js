
              //var save_method; //for save method string
              var $table = $('#table');
              var $table2 = $('#table2');
                $(document).ready(function() {
                  //Chosen
                  $('#leader_id').chosen({width:'100%'});
                  $('#member_id').chosen({width:'100%'});

                  $('#toolbar').find('select').change(function () {
                      $table.bootstrapTable('refreshOptions', {
                          exportDataType: $(this).val()
                      });
                  });
                  $('#modal_form2').on('shown.bs.modal', function () {
                      $table2.bootstrapTable('resetView');
                  });
                  load_table();
                  dropdown_voter_list();
                });

              function add_leader()
              {
                //save_method = 'add';
                /*document.getElementById('btnDel').style.visibility = 'hidden';
                document.getElementById('btnSave').style.visibility = 'visible';*/
                $('#modal-footer1').show();
                $('#modal-footer2').hide();
                $('#form-group1').show();
                $('#form-group2').hide();
                $('#form')[0].reset(); // reset form on modals
                $('[name="leader_id"]').trigger('chosen:updated');
                $('#modal_form').modal('show'); // show bootstrap modal
                $('.modal-title').text('Assign Leader'); // Set Title to Bootstrap modal title
              }

              function delete_leader(id)
              {
                //alert(id);
                //save_method = 'update';
                /*document.getElementById('btnDel').style.visibility = 'visible';
                document.getElementById('btnSave').style.visibility = 'hidden';*/
                $('#modal-footer1').hide();
                $('#modal-footer2').show();
                $('#form-group1').hide();
                $('#form-group2').show();
                $('#form')[0].reset(); // reset form on modals

                //Ajax Load data from ajax
                $.ajax({
                  url : "../leaders/ajax_edit/" + id,
                  type: "GET",
                  dataType: "JSON",
                  success: function(data)
                  {           
                      $('[name="id"]').val(data.id);
                      //$('[name="leader_id"]').val(data.id).trigger('chosen:updated');
                      $('[name="voter_name"]').val(data.voter_name);
                      $('[name="vin"]').val(data.vin);
                      $('[name="cluster"]').val(data.cluster);
                      $('[name="brgy"]').val(data.brgy);
                      $('[name="precinct"]').val(data.precinct);
                      $('[name="precinct_item_no"]').val(data.precinct_item_no);                                                                           
                      $('#modal_form').modal('show'); // show bootstrap modal when complete loaded
                      $('.modal-title').text('Unassign Leader'); // Set title to Bootstrap modal title

                  },
                  error: function (jqXHR, textStatus, errorThrown)
                  {
                      alert('Error in getting data from ajax!');
                  }
                });
              }

              function add_members(id)
              {
                $('#form2')[0].reset(); // reset form on modals

                $.ajax({
                  url : "../leaders/ajax_edit/" + id,
                  type: "GET",
                  dataType: "JSON",
                  success: function(data)
                  {           
                      $('[name="id2"]').val(data.id);
                      $('[name="leader_id2"]').val(data.voter_name);
                      $('[name="member_id"]').trigger('chosen:updated');
                      reload_table_members(data.id);
                      $('#modal_form2').modal('show'); // show bootstrap modal
                      $('.modal-title').text('Add Member'); // Set Title to Bootstrap modal title
                  },
                  error: function (jqXHR, textStatus, errorThrown)
                  {
                      alert('Error in getting data from ajax!');
                  }
                });
              }

              function assign_member()
              {
                id = $('[name="id2"]').val();
                // ajax delete data to database
                $.ajax({
                  url : "../leaders/ajax_assign_member/" + id,
                  type: "POST",
                  data: $('#form2').serialize(),
                  dataType: "JSON",
                  success: function(data)
                  {
                    //if success close modal and reload ajax table
                    //$('#modal_form').modal('hide');
                    //reload_table();
                    //alert("saved!");
                    dropdown_voter_list();
                    reload_table_members(id);
                  },
                  error: function (jqXHR, textStatus, errorThrown)
                  {
                    alert('Error!');
                  }
                }); 
              }

              function unassign_member(id)
              {
                id2 = $('[name="id2"]').val();
                alert('leader '+id2+' member '+id);
                if(confirm('Do you want to unassign this leader?'))
                {
                  // ajax delete data to database
                  $.ajax({
                    url : "../leaders/ajax_unassign_member/" + id,
                    type: "POST",
                    dataType: "JSON",
                    data: $('#form2').serialize(),
                    success: function(data)
                    {
                       //if success reload ajax table
                       //$('#modal_form').modal('hide');
                       dropdown_voter_list();
                       reload_table_members(id2);
                    },
                    error: function (jqXHR, textStatus, errorThrown)
                    {
                        alert('Error!');
                    }
                  });
                }
              }

              function print_members()
              {
                /*$('#form')[0].reset(); // reset form on modals
                $('[name="leader_id"]').trigger('chosen:updated');
                $('#modal_form').modal('show'); // show bootstrap modal
                $('.modal-title').text('Add Leader'); // Set Title to Bootstrap modal title*/
              }

              function assign_leader()
              {
                id = $('[name="leader_id"]').val();
                // ajax delete data to database
                $.ajax({
                  url : "../leaders/ajax_assign_leader/" + id,
                  type: "POST",
                  data: $('#form').serialize(),
                  dataType: "JSON",
                  success: function(data)
                  {
                    //if success close modal and reload ajax table
                    $('#modal_form').modal('hide');
                    reload_table();
                    dropdown_voter_list();
                  },
                  error: function (jqXHR, textStatus, errorThrown)
                  {
                    alert('Error!');
                  }
                });
              }

              function unassign_leader()
              {
                id = $('[name="id"]').val();
                //alert(id);
                if(confirm('Do you want to unassign this leader?'))
                {
                  // ajax delete data to database
                  $.ajax({
                    url : "../leaders/ajax_unassign_leader/" + id,
                    type: "POST",
                    dataType: "JSON",
                    data: $('#form').serialize(),
                    success: function(data)
                    {
                       //if success reload ajax table
                       $('#modal_form').modal('hide');
                       reload_table();
                       dropdown_voter_list();
                    },
                    error: function (jqXHR, textStatus, errorThrown)
                    {
                        alert('Error!');
                    }
                  });
                }
              }

              function load_table()
              {
                $.ajax({
                  url : "../leaders/ajax_list",
                  type: "POST",
                  dataType: "JSON",
                  success: function(data)
                  {    
                      var a = new Array();  
                      
                      for (x = 0; x < data.data.length; x++) {
                        a[x] = 
                        {
                            "vin": data.data[x][0],
                            "voter_name": data.data[x][1],
                            "cluster": data.data[x][2],
                            "brgy": data.data[x][3],
                            "precinct": data.data[x][4],
                            "precinct_item_no": data.data[x][5],
                            "action": data.data[x][6],
                        };
                      }
                      //console.log(a);
                      $table.bootstrapTable({ data: a });
                  },
                  error: function (jqXHR, textStatus, errorThrown)
                  {
                      alert('Error in getting data from ajax!');
                  }
                });
              }

              function reload_table()
              {
                $.ajax({
                  url : "../leaders/ajax_list",
                  type: "POST",
                  dataType: "JSON",
                  success: function(data)
                  {    
                      var a = new Array();  
                      
                      for (x = 0; x < data.data.length; x++) {
                        a[x] = 
                        {
                            "vin": data.data[x][0],
                            "voter_name": data.data[x][1],
                            "cluster": data.data[x][2],
                            "brgy": data.data[x][3],
                            "precinct": data.data[x][4],
                            "precinct_item_no": data.data[x][5],
                            "action": data.data[x][6],
                        };
                      }
                      $table.bootstrapTable('load', a);
                      $('#toolbar').find('select').change(function () {
                          $table.bootstrapTable('refreshOptions', {
                              exportDataType: $(this).val()
                          });
                      });
                  },
                  error: function (jqXHR, textStatus, errorThrown)
                  {
                      alert('Error in getting data from ajax!');
                  }
                });
              }

              function reload_table_members(id)
              {
                //alert(id);
                $.ajax({
                  url : "../leaders/ajax_list_members/" + id,
                  type: "POST",
                  dataType: "JSON",
                  success: function(data)
                  {    
                      var a = new Array();  
                      
                      for (x = 0; x < data.data.length; x++) {
                        a[x] = 
                        {
                            "voter_name2": data.data[x][0],
                            "vin2": data.data[x][1],
                            "action2": data.data[x][2],
                        };
                      }
                      $('#table2').bootstrapTable({ data: a });
                      $('#table2').bootstrapTable('load', a);
                  },
                  error: function (jqXHR, textStatus, errorThrown)
                  {
                      alert('Error in getting data from ajax!');
                  }
                });
              }

              function get_voter_data()
              {
                id = $('[name="leader_id"]').val();
                $.ajax({
                  url : "../leaders/ajax_edit/" + id,
                  type: "GET",
                  dataType: "JSON",
                  success: function(data)
                  {           
                      $('[name="vin"]').val(data.vin);
                      $('[name="cluster"]').val(data.cluster);
                      $('[name="brgy"]').val(data.brgy);
                      $('[name="precinct"]').val(data.precinct);
                      $('[name="precinct_item_no"]').val(data.precinct_item_no);  
                  },
                  error: function (jqXHR, textStatus, errorThrown)
                  {
                      alert('Error in getting data from ajax!');
                  }
                });
              }

              function dropdown_voter_list()
              {
                $('#leader_id').empty();
                $('#member_id').empty();
                var a = "";
                var b = "";
                $.ajax({
                  url : "../leaders/ajax_dropdown_list",
                  type: "GET",
                  dataType: "JSON",
                  success: function(data)
                  {           
                      $('#leader_id').append('<option> </option>');
                      $('#member_id').append('<option> </option>');
                      for (var x = 0; x < data.data.length; x++) {
                        for (var y = 0; y < data.data[x].length; y++) {
                          if (y == 0) {
                            a = data.data[x][y];
                          } else if (y == 1) {
                            b = data.data[x][y];
                          } 
                        };
                        //console.log(a + ' ' + b);
                        $('#leader_id').append('<option value="' + a + '">' + b + '</option>');
                        $('#member_id').append('<option value="' + a + '">' + b + '</option>');
                      };
                      $('[name="leader_id"]').trigger('chosen:updated');
                      $('[name="member_id"]').trigger('chosen:updated');
                  },
                  error: function (jqXHR, textStatus, errorThrown)
                  {
                      alert('Error in getting data from ajax!');
                  }
                });
              }