
              var save_method; //for save method string
              var $table = $('#table');
              var $table2 = $('#table2');
                $(document).ready(function() {
                  //Chosen
                  $('#gender').chosen({width:'100%'});
                  //Datemask yyyy-mm-dd
                  $("#datemask").inputmask("yyyy-mm-dd", {"placeholder": "yyyy-mm-dd"});
                  $("[data-mask]").inputmask();
                  //bootstrapTable
                  $('#toolbar').find('select').change(function () {
                      $table.bootstrapTable('refreshOptions', {
                          exportDataType: $(this).val()
                      });
                  });
                  $('#modal_form2').on('shown.bs.modal', function () {
                      $table2.bootstrapTable('resetView');
                  });
                  create_query_builder();
                  load_table();
                });

              function add_voters()
              {
                save_method = 'add';
                $('#form')[0].reset(); // reset form on modals
                $('[name="gender"]').trigger('chosen:updated');
                $('#modal_form').modal('show'); // show bootstrap modal
                $('.modal-title').text('Add Voter'); // Set Title to Bootstrap modal title
              }

              function deleted_voters()
              {
                reload_table_temp();
                $('#modal_form2').modal('show'); // show bootstrap modal
                $('.modal-title').text('Deleted Voters'); // Set Title to Bootstrap modal title
              }

              function edit_voters(id)
              {
                save_method = 'update';
                $('#form')[0].reset(); // reset form on modals

                //Ajax Load data from ajax
                $.ajax({
                  url : "../voters/ajax_edit/" + id,
                  type: "GET",
                  dataType: "JSON",
                  success: function(data)
                  {           
                      $('[name="id"]').val(data.id);
                      $('[name="vin"]').val(data.vin);
                      $('[name="voter_name"]').val(data.voter_name);
                      $('[name="voter_address"]').val(data.voter_address);
                      $('[name="gender"]').val(data.gender).trigger('chosen:updated');
                      $('[name="birth_date"]').val(data.birth_date);
                      $('[name="cp_no"]').val(data.cp_no);
                      $('[name="cluster"]').val(data.cluster);
                      $('[name="brgy"]').val(data.brgy);
                      $('[name="precinct"]').val(data.precinct);
                      $('[name="precinct_item_no"]').val(data.precinct_item_no);                                                                           
                      $('#modal_form').modal('show'); // show bootstrap modal when complete loaded
                      $('.modal-title').text('Edit Voter'); // Set title to Bootstrap modal title

                  },
                  error: function (jqXHR, textStatus, errorThrown)
                  {
                      alert('Error in getting data from ajax!');
                  }
                });
              }

              function temp_delete_voters(id)
              {
                if(confirm('Do you want to delete this data?'))
                {
                  //Ajax Load data from ajax
                  $.ajax({
                    url : "../voters/ajax_delete_temp/" + id,
                    type: "POST",
                    dataType: "JSON",
                    success: function(data)
                    {           
                        reset_table_qb();
                    },
                    error: function (jqXHR, textStatus, errorThrown)
                    {
                        alert('Error in getting data from ajax!');
                    }
                  });
                }
              }

              function restore_voters(id)
              {
                if(confirm('Do you want to restore this data?'))
                {
                  //Ajax Load data from ajax
                  $.ajax({
                    url : "../voters/ajax_restore/" + id,
                    type: "POST",
                    dataType: "JSON",
                    success: function(data)
                    {           
                        reload_table_temp();
                        reset_table_qb();
                    },
                    error: function (jqXHR, textStatus, errorThrown)
                    {
                        alert('Error in getting data from ajax!');
                    }
                  });
                }
              }

              function load_table()
              {
                $.ajax({
                  url : "../voters/ajax_list",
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
                      console.log(a);
                      $table.bootstrapTable({ data: a });
                  },
                  error: function (jqXHR, textStatus, errorThrown)
                  {
                      alert('Error in getting data from ajax!');
                  }
                });
              }

              function reload_table_temp()
              {
                $.ajax({
                  url : "../voters/ajax_list_temp",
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
                      $('#table2').bootstrapTable({ data: a });
                      $('#table2').bootstrapTable('load', a);
                  },
                  error: function (jqXHR, textStatus, errorThrown)
                  {
                      alert('Error in getting data from ajax!');
                  }
                });
              }

              function load_table_qb()
              {                  
                var query = $('#sql-parsed').val();
                $.ajax({
                  url : "../voters/ajax_list_qb",
                  type: "POST",
                  dataType: "JSON",
                  data: {query: query},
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
                      console.log(a);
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

              function reset_table_qb()
              {
                $.ajax({
                  url : "../voters/ajax_list",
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

              function reload_table()
              {
                $table.bootstrapTable('refresh');
              }

              function save()
              {
                var url;
                if(save_method == 'add') 
                {
                    url = "../voters/ajax_add";
                }
                else
                {
                  url = "../voters/ajax_update";
                }
                // ajax adding data to database
                $.ajax({
                  url : url,
                  type: "POST",
                  data: $('#form').serialize(),
                  dataType: "JSON",
                  success: function(data)
                  {
                     //if success close modal and reload ajax table
                     $('#modal_form').modal('hide');
                     reset_table_qb();
                  },
                  error: function (jqXHR, textStatus, errorThrown)
                  {
                      alert('Error in adding/updating data!');
                  }
                });
              }

              function delete_voters(id)
              {
                if(confirm('Do you want to delete this data?'))
                {
                  // ajax delete data to database
                  $.ajax({
                    url : "../voters/ajax_delete/" + id,
                    type: "POST",
                    dataType: "JSON",
                    success: function(data)
                    {
                       //if success reload ajax table
                       //$('#modal_form').modal('hide');
                       reload_table_temp();
                    },
                    error: function (jqXHR, textStatus, errorThrown)
                    {
                        alert('Error in deleting data!');
                    }
                  });
                }
              }

              function create_query_builder()
              {
                var rules_basic = {
                  condition: 'AND',
                  rules: [{
                    "id": "cluster"
                  }]
                };

                var clusters = ["Cluster 1", "Cluster 2", "Cluster 3"];
                var barangays = ["Barangay 1", "Barangay 2", "Barangay 3"];
                var precincts = ["Precinct 1", "Precinct 2", "Precinct 3"];
                
                $('#builder').queryBuilder({
                  plugins: ['bt-tooltip-errors'],
                  filters: 
                  [
                    {
                      id: 'cluster',
                      label: 'Cluster',
                      type: 'string',
                      input: 'select',
                      values: clusters
                    }, 
                    {
                      id: 'brgy',
                      label: 'Barangay',
                      type: 'string',
                      input: 'select',
                      values: barangays
                    },
                    {
                      id: 'precinct',
                      label: 'Precinct',
                      type: 'string',
                      input: 'select',
                      values: precincts
                    },
                    {
                      id: 'vin',
                      label: 'ID No.',
                      type: 'string'
                    },
                    {
                      id: 'voter_name',
                      label: 'Name',
                      type: 'string'
                    },
                  ],
                  rules: rules_basic
                });

                // reset builder
                $('.reset').on('click', function () {
                    $('#builder').queryBuilder('reset');
                    $(".json-parsed").empty();
                    $(".sql-parsed").empty();
                    reset_table_qb();
                });

                // get rules & SQL
                $('.parse-sql').on('click', function () {
                    // SQL
                    var resSql = $('#builder').queryBuilder('getSQL', false);
                    $(".sql-parsed").html(resSql.sql);
                    load_table_qb();
                });
              }