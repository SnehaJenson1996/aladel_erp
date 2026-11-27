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
        width: 6% !important;
    }

    #datatable th:nth-child(2),
    #datatable td:nth-child(2) {
        width: 14% !important;
    }

    #datatable th:nth-child(3),
    #datatable td:nth-child(3) {
        width: 12% !important;
    }

    #datatable th:nth-child(4),
    #datatable td:nth-child(4) {
        width: 14% !important;
    }

    #datatable th:nth-child(5),
    #datatable td:nth-child(5) {
        width: 25% !important;
    }

    #datatable th:nth-child(6),
    #datatable td:nth-child(6) {
        width: 15% !important;
    }

    #datatable th:nth-child(7),
    #datatable td:nth-child(7) {
        width: 14% !important;
    }

    #datatable .action-column {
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

<div class="form-group" role="main">
    <div class="">

        <div class="page-title">

            <?php if ($this->session->flashdata('success')): ?>

                <div class="alert alert-success alert-dismissible fade in" role="alert">

                    <button type="button"
                            class="close"
                            data-dismiss="alert"
                            aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>

                    <strong>
                        <i class="fa fa-check-circle"></i>
                    </strong>

                    <?php echo $this->session->flashdata('success'); ?>

                </div>

            <?php endif; ?>


            <?php if ($this->session->flashdata('error')): ?>

                <div class="alert alert-danger alert-dismissible fade in" role="alert">

                    <button type="button"
                            class="close"
                            data-dismiss="alert"
                            aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>

                    <strong>
                        <i class="fa fa-exclamation-triangle"></i>
                    </strong>

                    <?php echo $this->session->flashdata('error'); ?>

                </div>

            <?php endif; ?>


            <div class="clearfix"></div>


            <div class="x_content">

                <div class="well" style="overflow: auto">

                    <div class="dt-responsive table-responsive">

                        <table id="datatable"
                               class="table table-striped"
                               data-toggle="data-table">

                            <thead>

                                <tr>

                                    <!-- <th>#</th> -->

                                    <th>Sr.No</th>

                                    <th>GRN Code</th>

                                    <th>GRN Type</th>

                                    <th>GRN Date</th>

                                    <th>Supplier</th>

                                    <th>Amount</th>

                                   <th>Action</th>

                                </tr>

                            </thead>


                            <tbody>

                            <?php
                            $i = 1;

                            foreach ($records as $row) :
                            ?>

                                <tr>

                                    <!-- Delete -->
                                    <!-- <td>

                                        <a href="#"
                                           class="delete-grn"
                                           data-grn-id="<?php echo $row->grn_id; ?>"
                                           title="Delete">

                                            <i class="glyphicon glyphicon-trash"></i>

                                        </a>

                                    </td> -->


                                    <!-- Serial -->
                                    <td>

                                        <?php
                                        echo $i;
                                        $i++;
                                        ?>

                                    </td>


                                    <!-- GRN Code -->
                                    <td>

                                        <?php echo $row->grn_code; ?>

                                    </td>


                                    <!-- GRN Type -->
                                    <td>

                                        <?php echo $row->grn_type; ?>

                                    </td>


                                    <!-- GRN Date -->
                                    <td>

                                        <?php
                                        echo date(
                                            'd-M-Y',
                                            strtotime($row->grn_date)
                                        );
                                        ?>

                                    </td>


                                    <!-- Supplier -->
                                    <td>

                                        <a title="View supplier details"
                                           target="_blank"
                                           href="<?php
                                           echo base_url()
                                               . 'index.php/Company/edit_supplier/'
                                               . $row->supplier_id;
                                           ?>">

                                            <?php echo $row->supplier_name; ?>

                                        </a>

                                    </td>


                                    <!-- Amount + Currency -->
                                    <td>

                                        <?php

                                        $currency =
                                            !empty($row->currency)
                                            ? strtoupper(trim($row->currency))
                                            : 'AED';

                                        $amount =
                                            !empty($row->grand_total)
                                            ? (float)$row->grand_total
                                            : 0;

                                        echo $currency . ' ' .
                                             number_format($amount, 2);

                                        ?>

                                    </td>


                                    <!-- Actions -->
                                    <td class="action-column">
                                <div class="dropdown action-dropdown">
                                    <button class="btn btn-default btn-xs dropdown-toggle" type="button"
                                            data-toggle="dropdown">
                                        Actions <span class="caret"></span>
                                    </button>

                                    <ul class="dropdown-menu dropdown-menu-right">

                                    <li>
    <a href="<?php echo base_url().'index.php/Purchase/edit_grn/'.$row->grn_id; ?>">
        <i class="fa fa-edit"></i> Edit
    </a>
</li>

                                            <li>
                                                <a href="#" class="delete-grn" data-grn-id="<?php echo $row->grn_id; ?>" title="Delete">
                                                    <i class="fa fa-trash"></i> Delete
                                                </a>
                                            </li>

                                            <li>
                                                <a target="_blank" href="<?php echo base_url().'index.php/Purchase/print_grn/'.$row->grn_id.'/1';?>">
                                                    <i class="fa fa-print"></i> Print
                                                </a>
                                            </li>

                                    </ul>
                                </div>
                            </td>


                                </tr>

                            <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- /page content -->


<script>

$(document).ready(function() {

    $('.delete-grn').click(function(e) {

        e.preventDefault();

        let grn_id = $(this).data('grn-id');

        if (
            confirm(
                'Are you sure you want to delete this GRN?'
            )
        ) {

            $.ajax({

                url: "<?php echo base_url(); ?>index.php/Purchase/delete_grn",

                type: 'POST',

                data: {
                    grn_id: grn_id
                },

                success: function(response) {

                    let res = JSON.parse(response);

                    if (res.success) {

                        alert(
                            'GRN deleted successfully.'
                        );

                        location.reload();

                    } else {

                        alert(
                            'Error: ' + res.message
                        );

                    }

                },

                error: function() {

                    alert(
                        'An error occurred while processing the request.'
                    );

                }

            });

        }

    });

});


function handleKeyPress(event, row) {

    var suggestionDiv =
        $('#display' + row);

    var selected =
        suggestionDiv.find('.selected');

    var suggestions =
        suggestionDiv.find('.suggestion');


    if (
        event.key === "ArrowUp" ||
        event.key === "ArrowDown" ||
        event.key === "Enter"
    ) {

        event.preventDefault();


        if (event.key === "ArrowUp") {

            if (selected.length === 0) {

                suggestions
                    .eq(-1)
                    .addClass('selected');

            } else {

                var prev =
                    selected
                        .removeClass('selected')
                        .prev('.suggestion');

                if (prev.length > 0) {

                    prev.addClass('selected');

                } else {

                    suggestions
                        .eq(-1)
                        .addClass('selected');

                }

            }

        } else if (event.key === "ArrowDown") {

            if (selected.length === 0) {

                suggestions
                    .eq(0)
                    .addClass('selected');

            } else {

                var next =
                    selected
                        .removeClass('selected')
                        .next('.suggestion');

                if (next.length > 0) {

                    next.addClass('selected');

                } else {

                    suggestions
                        .eq(0)
                        .addClass('selected');

                }

            }

        } else if (event.key === "Enter") {

            if (selected.length > 0) {

                var productName =
                    selected.text();

                var productID =
                    selected.data('productId');


                $('#search' + row)
                    .val(productName);


                $('#pro_id' + row)
                    .val(productID);


                suggestionDiv.hide();


                get_product_info(row);

            }

        }

    }

}


function showsugg(row, event) {

    var name =
        $('#search' + row).val();


    if (name.length > 4) {

        $.ajax({

            type: "POST",

            url: "<?php
            echo site_url(
                'Product/ajax_product_search'
            );
            ?>",

            dataType: 'json',

            data: {
                search_key: name
            },

            success: function(data) {

                document
                    .getElementById(
                        'display' + row
                    )
                    .innerHTML = '';


                var parentDiv =
                    document.getElementById(
                        'display' + row
                    );


                if (data.length > 0) {

                    data.forEach(function(product) {

                        var option =
                            document.createElement(
                                'div'
                            );


                        option.textContent =
                            product.product_name;


                        option.classList.add(
                            'suggestion'
                        );


                        option.dataset.productId =
                            product.product_id;


                        option.addEventListener(
                            'click',
                            function() {

                                document
                                    .getElementById(
                                        'search' + row
                                    )
                                    .value =
                                    product.product_name;


                                document
                                    .getElementById(
                                        'pro_id' + row
                                    )
                                    .value =
                                    product.product_id;


                                parentDiv.innerHTML = '';


                                get_product_info(row);

                            }
                        );


                        parentDiv.appendChild(
                            option
                        );

                    });

                } else {

                    var option =
                        document.createElement(
                            'div'
                        );


                    option.textContent =
                        'No products found';


                    option.classList.add(
                        'suggestion'
                    );


                    parentDiv.appendChild(
                        option
                    );

                }


                $('#display' + row).show();

            }

        });

    } else {

        document
            .getElementById(
                'display' + row
            )
            .innerHTML = '';

    }

}

</script>