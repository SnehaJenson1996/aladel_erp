<style>

  #datatable {
      width: 100% !important;
      table-layout: fixed;
  }

  #datatable th,
  #datatable td {
      padding: 5px 6px !important;
      vertical-align: middle !important;
  }

  #datatable th:nth-child(1),
  #datatable td:nth-child(1) {
      width: 5% !important;
  }

  #datatable th:nth-child(2),
  #datatable td:nth-child(2) {
      width: 13% !important;
  }

  #datatable th:nth-child(3),
  #datatable td:nth-child(3) {
      width: 11% !important;
  }

  #datatable th:nth-child(4),
  #datatable td:nth-child(4) {
      width: 13% !important;
  }

  #datatable th:nth-child(5),
  #datatable td:nth-child(5) {
      width: 25% !important;
  }

  #datatable th:nth-child(6),
  #datatable td:nth-child(6) {
      width: 20% !important;
  }

  #datatable th:nth-child(7),
  #datatable td:nth-child(7) {
      width: 13% !important;
  }

  .action-column {
      white-space: nowrap;
  }

   .action-dropdown {
        display: inline-block;
        margin: 0 !important;
    }

    .action-dropdown .dropdown-toggle {
        color: black !important;
        background-color: white !important;
        border: 1px solid #ccc !important;
        padding: 2px 5px !important;
        font-size: 11px !important;
        line-height: 1.2 !important;
        min-height: auto !important;
    }

    .action-dropdown .dropdown-toggle .caret {
        border-top-color: black !important;
        margin-left: 3px !important;
    }

    .action-dropdown .dropdown-menu {
        min-width: 100px !important;
        padding: 3px 0 !important;
    }

    .action-dropdown .dropdown-menu li a {
        color: black !important;
        padding: 5px 10px !important;
        font-size: 12px !important;
        display: block;
        white-space: nowrap;
    }

    .action-dropdown .dropdown-menu li a i {
        color: black !important;
        width: 16px !important;
        margin-right: 3px !important;
        text-align: center;
    }

    .action-dropdown .dropdown-menu li a:hover {
        color: black !important;
        background-color: #f5f5f5 !important;
    }

</style>
   <!-- page content -->
   <form id="main" method="post" action="<?php echo base_url().'index.php/'; ?>Purchase/add_direct_rfq_records" autocomplete="off" enctype="multipart/form-data">
	
        <div class="form-group" role="main">
          <div class="">
            <div class="page-title">
             <?php if ($this->session->flashdata('success')): ?>
              <div class="alert alert-success alert-dismissible fade in" role="alert">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
                <strong><i class="fa fa-check-circle"></i></strong> 
                <?php echo $this->session->flashdata('success'); ?>
              </div>
            <?php endif; ?>

            <?php if ($this->session->flashdata('error')): ?>
              <div class="alert alert-danger alert-dismissible fade in" role="alert">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
                <strong><i class="fa fa-exclamation-triangle"></i></strong> 
                <?php echo $this->session->flashdata('error'); ?>
              </div>
            <?php endif; ?>


            <div class="clearfix"></div>

            <div class="x_content">


              <div class="well" style="overflow: auto">
               
                
              <div class="dt-responsive table-responsive">
			<table id="datatable" class="table table-striped" data-toggle="data-table">
          <thead>
              <tr>
              <!-- <th>#</th> -->
							<th>Sr.no</th>
              <th>PO Code</th>
              <th>PO Type</th>
							<th>PO Date</th>
							<th>Supplier</th>
              <!-- <th>Document</th> -->
              <th>Status</th>
							<th>Action</th>
						</tr>
					</thead>

					<tbody>

					<?php $i=1; foreach($records as $row) :?>
						<tr>
              <?php /*
              <td>
                  <!-- <a href="javascript:confirmcancel(<?php echo $row->po_id;?>)" title="Delete" class="delete" id="delete">
                  <i class="glyphicon glyphicon-trash"></i>
              </a> -->

              <a href="#" title="Delete" class="delete" data-id="<?php echo $row->po_id; ?>">
  <i class="glyphicon glyphicon-trash"></i>
</a>
              </td> */ ?>

							<td><?php echo $i;$i++;?></td>
							<td>
								<?php echo $row->po_code;?>
							
							</td>
              <td>
								<?php echo strtoupper($row->po_type);?>
							
							</td>
							<td><?php echo date('d-M-Y',strtotime($row->po_date));?></td>
							<td>
								<a title="View supplier details" target='blank' href="<?php echo base_url().'index.php/Company/edit_supplier/'.$row->supplier_id;?>" >
								<?php echo $row->supplier_name;?>
								</a>
							</td>
              <!-- <td>

              <a title="View Document" target='blank' href="<?php echo base_url().'index.php/Users/edit_supplier/'.$row->supplier_id;?>" >
								<?php echo $row->doc_path;?>
								</a>
              </td> -->
							<td>
                <?php if ($row->po_status == 1): ?>
                    <span class="badge badge-dark" style="margin-right:10px; cursor: not-allowed;">Approved</span>
                <?php else: ?>
                    <span class="badge badge-warning" style="margin-right:10px;">Pending</span>
                    <?php if (has_access_id(2)): ?> 
                        <a href="<?php echo base_url().'index.php/Purchase/approve_po/'.$row->po_id;?>" class="badge badge-success" style="margin-right:10px;">Approve</a>
                    <?php endif; ?>
                <?php endif; ?>
            </td>

                <td class="action-column">
                    <div class="dropdown action-dropdown">
                        <button class="btn btn-default btn-xs dropdown-toggle" type="button"
                                data-toggle="dropdown">
                            Actions <span class="caret"></span>
                        </button>

                        <ul class="dropdown-menu dropdown-menu-right">

                              <?php if (($row->po_status != 1) || (has_access_id(1))){ ?>
                                <li>
                                    <a href="<?php echo base_url().'index.php/Purchase/edit_po/'.$row->po_id.'/0/'.($row->po_type == 'direct' ? 2 : 1)?>" title="Edit">
                                        <i class="fa fa-eye"></i> Edit
                                    </a>
                                </li>
                              <?php } ?>

                                <li>
                                  <a href="#" title="Delete" class="delete" data-id="<?php echo $row->po_id; ?>">
                                    <i class="fa fa-trash"></i> Delete
                                  </a>
                                </li>

                                <li>
                                    <a target="_blank" href="<?php echo base_url().'index.php/Purchase/print_po/'.$row->po_id.'/'.($row->po_type == 'direct' ? 2 : 1); ?>">
                                        <i class="fa fa-print"></i> Print
                                    </a>
                                </li>

                        </ul>
                    </div>
                </td>

                <?php /*
              <td>
                 <?php if (($row->po_status != 1) || (has_access_id(1))){ ?>
                <a href="<?php echo base_url().'index.php/Purchase/edit_po/'.$row->po_id.'/0/'.($row->po_type == 'direct' ? 2 : 1)?>" title="Edit" style="margin-right:10px;">
                    <span class="glyphicon glyphicon-pencil" aria-hidden="true"></span>
                </a>
              <?php } ?>
              <a target="_blank" href="<?php 
                      echo base_url().'index.php/Purchase/print_po/'.$row->po_id.'/'.($row->po_type == 'direct' ? 2 : 1); 
                  ?>" style="margin-right:10px;">
                      <i class="fa fa-print"></i>
                  </a>

			      </td> */?>

						</tr>
					<?php endforeach; ?>
					</tbody>

				</table>
      </div>
               
               
               
               
              </div>
            </div>


                 
                 
            
           

           
            <!--  -->
              </div>
            </div>
            
          </div>
        </div>
       
        <!-- /page content -->
</form>
<script>
  $(document).ready(function() {
    // Add row
    $(document).on('click', '.addRow', function() {
      const newRow = `<tr>
        <td><input type="text" name="product_name" value=""></td>
        <td><input type="text" name="description" value=""></td>
        <td><input type="number" name="quantity" value=""></td>
        <td><input type="text" name="unit" value=""></td>
        <td><input type="text" name="packing" value=""></td>
        <td>
          <button class="addRow">Add</button>
          <button class="deleteRow">Delete</button>
        </td>
      </tr>`;
      $('#datatable-responsive tbody').append(newRow);
    });

    // Delete row
    $(document).on('click', '.deleteRow', function() {
      $(this).closest('tr').remove();
    });
  });

  function handleKeyPress(event,row) {
	var suggestionDiv = $('#display'+row);
    var selected = suggestionDiv.find('.selected');
    var suggestions = suggestionDiv.find('.suggestion');
   
    if (event.key === "ArrowUp" || event.key === "ArrowDown"|| event.key === "Enter") {
       
        event.preventDefault();
		
        if (event.key === "ArrowUp") {
			if (selected.length === 0) {
                suggestions.eq(-1).addClass('selected');
            } else {
                var prev = selected.removeClass('selected').prev('.suggestion');
                if (prev.length > 0) {
                    prev.addClass('selected');
                } else {
                    suggestions.eq(-1).addClass('selected');
                }
            }
           // console.log("Up arrow key pressed");
        } else if (event.key === "ArrowDown") {
			
            if (selected.length === 0) {
                suggestions.eq(0).addClass('selected');
            } else {
                var next = selected.removeClass('selected').next('.suggestion');
                if (next.length > 0) {
                    next.addClass('selected');
                } else {
                    suggestions.eq(0).addClass('selected');
                }
            }
           // console.log("Down arrow key pressed");
        } else if (event.key === "Enter") {
           
			if (selected.length > 0) {
                var productName = selected.text();
                var productID = selected.data('productId');
                $('#search'+row).val(productName);
                $('#pro_id'+row).val(productID);
                suggestionDiv.hide();
                get_product_info(row);
            }
	   }
	}
	}



	function showsugg(row,event){
	var name = $('#search'+row).val();
	if(name.length > 4){
		$.ajax({
               type: "POST",
               url: "<?php echo site_url('Product/ajax_product_search'); ?>",
			   dataType: 'json',
               data: {
                   search_key: name
               },
               success: function(data) {
				
				document.getElementById('display'+row).innerHTML = '';
				var parentDiv = document.getElementById('display'+row);
                        if (data.length > 0) {
                            data.forEach(function(product){
								var option = document.createElement('div');
        						option.textContent = product.product_name;
								option.classList.add('suggestion');
								option.dataset.productId = product.product_id;
								option.addEventListener('click', function() {
            						document.getElementById('search'+row).value = product.product_name;
            						document.getElementById('pro_id'+row).value = product.product_id;
            						parentDiv.innerHTML = ''; // Clear search results
									get_product_info(row);

        						});
								parentDiv.appendChild(option);
                                
                            });
                        } 
						else {
							var option = document.createElement('div');
        					option.textContent = 'No products found';
							option.classList.add('suggestion');
							parentDiv.appendChild(option);
							
               			}
						$('#display'+row).show();
			}
           });

	}
	else{
		document.getElementById('display'+row).innerHTML = '';
	}
	
}

$(document).ready(function() {
    // Delete PO row
    $(document).on('click', '.delete', function(e) {
        e.preventDefault();  // prevent default link behavior
        var po_id = $(this).data('id');

        if(confirm('Are you sure you want to delete this PO?')) {
            // Redirect to delete URL
            window.location.href = '<?php echo base_url(); ?>index.php/Purchase/delete_po/' + po_id;
        }
    });
});
</script>