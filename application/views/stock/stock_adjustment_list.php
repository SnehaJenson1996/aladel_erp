<style>

    #tab_logic {
        width: 100% !important;
        table-layout: fixed;
    }

    #tab_logic th,
    #tab_logic td {
        padding: 5px 6px !important;
        vertical-align: middle !important;
    }

    #tab_logic th:nth-child(1),
    #tab_logic td:nth-child(1) {
        width: 5% !important;
    }

    #tab_logic th:nth-child(2),
    #tab_logic td:nth-child(2) {
        width: 13% !important;
    }

    #tab_logic th:nth-child(3),
    #tab_logic td:nth-child(3) {
        width: 22% !important;
    }

    #tab_logic th:nth-child(4),
    #tab_logic td:nth-child(4) {
        width: 14% !important;
    }

    #tab_logic th:nth-child(5),
    #tab_logic td:nth-child(5) {
        width: 14% !important;
    }

    #tab_logic th:nth-child(6),
    #tab_logic td:nth-child(6) {
        width: 20% !important;
    }

    #tab_logic th:nth-child(7),
    #tab_logic td:nth-child(7) {
        width: 12% !important;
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
   <form id="main" method="post" action="<?php echo base_url().'index.php/'; ?>Stock/add_stock_adjustment_records" autocomplete="off" enctype="multipart/form-data">
	
          <!-- page content -->
          <div class="form-group" role="main">
          <div class="">
            <div class="page-title"></div>
            <div class="clearfix"></div>
            


            
            <div class="x_content">
                  
           
          <div class="col-md-12">
        <div class="dt-responsive table-responsive">
        <table class="table table-bordered table-hover" id="tab_logic">
    <thead>
        <tr>
            <th>Sr</th>
            <th>Stock Code</th>
            <th>Item Details</th>
            <th>Stock Date</th>
            <th>Stock Type</th>
            <th>Remark</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody id="mytbbody">
        <?php $i = 1; foreach($records as $row): ?>
        <tr>
            <td><?php echo $i++; ?></td>

            <td><?php echo $row->stock_code; ?></td>

            <td>
                <?php echo $row->item_code; ?><br>
                <?php echo $row->item_name; ?>
            </td>

            <td><?php echo $row->stock_date; ?></td>

            <td><?php echo $row->stock_type; ?></td>

            <td><?php echo $row->remark; ?></td>

            <td class="action-column">
                <div class="dropdown action-dropdown">
                    <button class="btn btn-default btn-xs dropdown-toggle" type="button"
                            data-toggle="dropdown">
                        Actions <span class="caret"></span>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-right">

                            <li>
                                <a href="<?php echo base_url().'index.php/Stock/edit_stock_adjustment/'.$row->sno; ?>"
                                title="Edit">
                                    <i class="fa fa-pencil"></i> Edit
                                </a>
                            </li>

                            <li>
                                <a href="<?php echo base_url().'index.php/Stock/delete_stock_adjustment/'.$row->sno; ?>"
                                title="Delete" class="delete">
                                    <i class="fa fa-trash"></i> Delete
                                </a>
                            </li>

                    </ul>
                </div>
            </td>

            <?php /*
            <td nowrap>
                <a href="<?php echo base_url().'index.php/Stock/edit_stock_adjustment/'.$row->sno; ?>"
                   title="Edit"
                   style="margin-right:10px;">
                    <span class="glyphicon glyphicon-pencil"></span>
                </a>

                <a href="<?php echo base_url().'index.php/Stock/delete_stock_adjustment/'.$row->sno; ?>"
                   title="Delete"
                   class="delete">
                    <i class="glyphicon glyphicon-trash"></i>
                </a>
            </td> */ ?>

        </tr>
        <?php endforeach; ?>
    </tbody>
</table>	    </div>    	
	    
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
$(document).ready(function () {

    $('#tab_logic').DataTable({
        pageLength: 25,

        lengthMenu: [
            [10, 25, 50, 100, -1],
            [10, 25, 50, 100, "All"]
        ],

        // Latest stock date first
        order: [[3, 'desc']],

        // Action column
        columnDefs: [
            {
                targets: 6,
                orderable: false,
                searchable: false
            }
        ]
    });

});
</script>