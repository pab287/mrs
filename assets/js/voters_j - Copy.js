
              var save_method; //for save method string
              var $table = $('#table');
                $(document).ready(function() {
                  $('#toolbar').find('select').change(function () {
                      $table.bootstrapTable('refreshOptions', {
                          exportDataType: $(this).val()
                      });
                  });
                  create_query_builder();
                  load_table();
                });

              function add_voters()
              {
                save_method = 'add';
                $('#form')[0].reset(); // reset form on modals
                $('#modal_form').modal('show'); // show bootstrap modal
                $('.modal-title').text('Add Voter'); // Set Title to Bootstrap modal title
              }

              function edit_voters(id)
              {
                save_method = 'update';
                $('#form')[0].reset(); // reset form on modals

                //Ajax Load data from ajax
                $.ajax({
                  url : "<?php echo site_url('voters/ajax_edit/')?>/" + id,
                  type: "GET",
                  dataType: "JSON",
                  success: function(data)
                  {           
                      $('[name="id"]').val(data.id);
                      $('[name="vin"]').val(data.vin);
                      $('[name="voter_name"]').val(data.voter_name);                                                                                          
                      $('#modal_form').modal('show'); // show bootstrap modal when complete loaded
                      $('.modal-title').text('Edit Company'); // Set title to Bootstrap modal title

                  },
                  error: function (jqXHR, textStatus, errorThrown)
                  {
                      alert('Error get data from ajax');
                  }
                });
              }

              function load_table()
              {
                $.ajax({
                  url : "<?php echo site_url('voters/ajax_list')?>",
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
                      alert('Error get data from ajax');
                  }
                });
              }

              function load_table_qb()
              {                  
                var query = $('#sql-parsed').val();
                $.ajax({
                  url : "<?php echo site_url('voters/ajax_list_qb')?>",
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
                      alert('Error get data from ajax');
                  }
                });
              }

              function reset_table_qb()
              {
                $.ajax({
                  url : "<?php echo site_url('voters/ajax_list')?>",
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
                      alert('Error get data from ajax');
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
                    url = "<?php echo site_url('voters/ajax_add')?>";
                }
                else
                {
                  url = "<?php echo site_url('voters/ajax_update')?>";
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
                      alert('Error adding / update data');
                  }
                });
              }

              function delete_voters(id)
              {
                if(confirm('Are you sure delete this data?'))
                {
                  // ajax delete data to database
                  $.ajax({
                    url : "<?php echo site_url('voters/ajax_delete')?>/"+id,
                    type: "POST",
                    dataType: "JSON",
                    success: function(data)
                    {
                       //if success reload ajax table
                       $('#modal_form').modal('hide');
                       reset_table_qb();
                    },
                    error: function (jqXHR, textStatus, errorThrown)
                    {
                        alert('Error adding / update data');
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

                $('#builder').queryBuilder({
                  plugins: ['bt-tooltip-errors'],
                  filters: 
                  [
                    {
                      id: 'cluster',
                      label: 'Cluster',
                      type: 'string'
                    }, 
                    {
                      id: 'brgy',
                      label: 'Barangay',
                      type: 'string'
                    },
                    {
                      id: 'precinct',
                      label: 'precinct',
                      type: 'string'
                    },
                    {
                      id: 'vin',
                      label: 'ID No.',
                      type: 'string'
                    },
                    {
                      id: 'name',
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