<style>
.form-control{
    font-size:13px !important;
}
.table th,
.table td{
    vertical-align:middle !important;
}
.serial-box{
    max-height:120px;
    overflow-y:auto;
    border:1px solid #ddd;
    padding:5px;
}
</style>

<form method="post"
      action="<?php echo base_url();?>index.php/Purchase/add_purchase_return"
      id="returnForm">

<div class="form-group" role="main">

<div class="page-title"></div>

<div class="x_content">

<div class="well">

<div class="row">
<div class="col-md-2">
<label>Select GRN</label>

<select class="form-control select2-grn" name="grn_id" id="grn_id" required onchange="load_grn()">

    <option value="">Select</option>

    <?php foreach ($records as $g) { ?>
        <option value="<?php echo $g->grn_id; ?>">
            <?php echo $g->grn_code . ' - ' . $g->supplier_name; ?>
        </option>
    <?php } ?>

</select>

</div>
<div class="col-md-2">
<label>Return Code</label>
<input type="text" class="form-control" name="return_code" value="<?php echo $Code;?>" readonly>
</div>

<div class="col-md-2">
<label>Return Date</label>
<input type="date" class="form-control" name="return_date" value="<?php echo date('Y-m-d');?>" required>
</div>

<div class="col-md-4">
<label>Supplier</label>

<input type="text"
class="form-control"
id="supplier_name"
readonly>

<input type="hidden"
name="supplier_id"
id="supplier_id">

</div>

</div>

<br>

<div class="row">



<div class="col-md-3">

<label>Warehouse</label>

<input type="text" class="form-control" id="warehouse_name" readonly>

<input type="hidden" name="warehouse_id" id="warehouse_id">

</div>

</div>

</div>

</div>

<br>

<div id="items_div">

</div>

<br>

<div class="row">

<div class="col-md-4">
<label>Remarks</label>
<textarea class="form-control" name="remarks"></textarea>
</div>
</div>
<br>
<button class="btn btn-success">
Save 
</button>
<a href="<?php echo base_url();?>index.php/Purchase/purchase_return_list" class="btn btn-danger">Cancel</a>
</div>
</form>

<script>
function load_grn()
{
    var grn_id = $("#grn_id").val();

    console.log("Selected GRN ID:", grn_id);

    if(grn_id == "")
    {
        console.log("No GRN selected");

        $("#items_div").html("");
        return;
    }

    $.ajax({

        url: "<?php echo base_url();?>index.php/Ajax/get_grn_for_return",

        type: "POST",

        data: {
            grn_id: grn_id
        },

        beforeSend: function()
        {
            console.log("Sending GRN ID:", grn_id);
        },

        success: function(res)
        {
            console.log("AJAX Success");
            console.log("Response:", res);

            $("#items_div").html(res);
        },

        error: function(xhr, status, error)
        {
            console.log("AJAX Error");
            console.log("Status:", status);
            console.log("Error:", error);
            console.log("Response:", xhr.responseText);
        }

    });
}
function validateQty(obj)
{
    var qty=parseInt($(obj).val())||0;
    var balance=parseInt($(obj).closest("tr").find(".balance_qty").val());
    if(qty>balance)
    {
        alert("Return Qty cannot exceed Balance Qty");
        $(obj).val(balance);
    }

}

$(document).ready(function () {

    $('#grn_id').select2({
        width: '100%',
        placeholder: 'Search GRN',
        allowClear: true
    });

});
</script>