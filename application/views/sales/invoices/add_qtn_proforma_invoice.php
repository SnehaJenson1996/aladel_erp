<?php
$is_edit = !empty($pi_id);
?>
<div class="x_panel">
       <div class="x_content">
              <form method="post" action="<?= base_url() ?>index.php/Sales/<?= $is_edit ? 'update_proforma_invoice' : 'save_proforma_invoice' ?>">
                     <?php if ($is_edit) { ?>
                     <input type="hidden" name="pi_id" value="<?= $pi_id ?>">
                     <?php } ?>
                     <input type="hidden" name="quotation_id" id="quotation_id" value="<?= $quotation_id ?>">
                     <input type="hidden" name="selected_bank" id="selected_bank_hidden" value="<?= !empty($bank_id) ? $bank_id : '' ?>">
                     <div class="row">
                            <div class="col-md-4">
                                   <label>PI Number</label>
                                   <input type="text" class="form-control" name="pi_code" value="<?= $pi_code ?>" readonly>
                            </div>
                            <div class="col-md-4">
                                   <label>PI Date</label>
                                   <input type="date"
                                          id="pi_date"
                                          class="form-control"
                                          name="pi_date"
                                          value="<?= !empty($pi_date) ? $pi_date : date('Y-m-d') ?>">
                            </div>
                            <div class="col-md-4">
                                   <label>Quotation</label>
                                   <select
                                   class="form-control select2"
                                   id="quotation_select"
                                   <?= $is_edit ? 'disabled="disabled"' : '' ?>>
                                   <option value="">Select</option>
                                   <?php foreach($approved_quotations as $q){ ?>
                                  <option
    value="<?=$q->qtn_id?>"
    <?=($quotation_id==$q->qtn_id)?'selected':''?>>
    <?=$q->quotation_code?> - <?=$q->project_name?>
</option>
                                   <?php } ?>
                                   </select>
                            </div>
                     </div>
                     <hr>
                     <h4>Quotation Details</h4>
                     <div id="quotation_details">
                            <?php
                            if(!empty($quotation_master))
                            {
$this->load->view(
    'sales/invoices/ajax_proforma_details',
    array(
        'quotation_master'   => $quotation_master,
        'quotation_products' => $quotation_products,
        'bank_table'         => $bank_table,
        'project_location'   => $project_location
    )
);                            }
                            ?>
                     </div>
                     <hr>
                     <h4>Mode / Terms of Payment</h4>
                     <table class="table table-bordered" id="payment_table">
                            <thead>
                                   <tr>
                                          <th>Payment Term</th>
                                          <th>%</th>
                                          <th>Required Amount</th>
                                          <th>Due Date</th>
                                          <th width="60"></th>
                                   </tr>
                            </thead>
                            <tbody>

                            <?php if (!empty($payment_terms)) { ?>
                            <?php foreach ($payment_terms as $term) { ?>

                                   <tr>
                                   <td>
                                          <input type="text"
                                                 name="payment_term[]"
                                                 class="form-control"
                                                 value="<?= htmlspecialchars($term['payment_term']) ?>">
                                   </td>

                                   <td>
                                          <input type="number"
                                                 step="0.01"
                                                 name="payment_percent[]"
                                                 class="form-control"
                                                 value="<?= $term['payment_percent'] ?>">
                                   </td>

                                   <td>
                                          <input type="number"
                                                 step="0.01"
                                                 name="required_amount[]"
                                                 class="form-control"
                                                 value="<?= $term['required_amount'] ?>">
                                   </td>

                                   <td>
                                          <input type="date"
                                                 name="due_date[]"
                                                 class="form-control"
                                                 value="<?= $term['due_date'] ?>">
                                   </td>

                                   <td>
                                          <button type="button"
                                                 class="btn btn-danger removeRow">
                                          X
                                          </button>
                                   </td>
                                   </tr>

                            <?php } ?>

                            <?php } else { ?>

                            <tr>
                                   <td>
                                   <input type="text"
                                          name="payment_term[]"
                                          class="form-control">
                                   </td>

                                   <td>
                                   <input type="number"
                                          step="0.01"
                                          name="payment_percent[]"
                                          class="form-control">
                                   </td>

                                   <td>
                                   <input type="number"
                                          step="0.01"
                                          name="required_amount[]"
                                          class="form-control">
                                   </td>

                                   <td>
                                   <input type="date"
                                          name="due_date[]"
                                          class="form-control">
                                   </td>

                                   <td>
                                   <button type="button"
                                          class="btn btn-danger removeRow">
                                          X
                                   </button>
                                   </td>
                                   <!-- <td>
                                          <button type="button" class="btn btn-success" id="addRow"> + </button>
                                   </td>                                    -->
                            </tr>

                            <?php } ?>

                            </tbody>
                     </table>
                     <div class="mt-2">
                            <button type="button" class="btn btn-success addRowBtn">+ Add Row</button>
                     </div>
                                       
                     <div class="row">
                            <div class="col-md-12">
                                   <label>Remarks</label>
                                   <textarea class="form-control"
                                          rows="4"
                                          name="remarks"><?= !empty($remarks) ? $remarks : '' ?></textarea>                            </div>
                     </div>

                     <div class="x_content well mt-4">
                            <div class="row mt-3">
                                   <div class="col-md-6">
                                          <!-- Employee Name -->
                                          <div class="item form-group">
                                          <label class="col-form-label col-md-3 col-sm-3 label-align">Prepared By:</label>
                                          <div class="col-md-6 col-sm-6 ">
                                                 <select class="form-control select2"
                                                        id="prepared_by"
                                                        name="prepared_by">

                                                 <option value="">Select</option>

                                                 <?php foreach ($employees as $s) { ?>

                                                        <option value="<?= $s->employee_id ?>"
                                                        <?= (!empty($prepared_by) &&
                                                               $prepared_by == $s->employee_id)
                                                               ? 'selected' : '' ?>>

                                                        <?= $s->user_code . ' ' . $s->employee_name ?>

                                                        </option>

                                                 <?php } ?>

                                                 </select>
                                          </div>
                                          </div>
                                   </div>
                            </div>
                     </div>
                    
                     <br>
                     <button type="submit" class="btn btn-success"><?= $is_edit ? 'Update' : 'Save' ?></button>
                     <a href="<?=base_url()?>index.php/Sales/list_qtn_proforma_invoice" class="btn btn-primary"> Cancel </a>
              </form>
       </div>
</div>

<script>
$(document).ready(function () {
    $('.select2').select2({
        width: '100%',
        placeholder: "Select",
        allowClear: true
    });
});
$(function(){
// quotation change
$('#quotation_select').change(function(){
var quotation_id=$(this).val();
$('#quotation_id').val(quotation_id);
if(quotation_id=="")
{
$('#quotation_details').html("");
return;
}
              $.ajax({
                     url:"<?=base_url()?>index.php/Sales/get_quotation_details_ajax",
                     type:"POST",
                     data:{
                            quotation_id: quotation_id,
                            selected_bank: $('#selected_bank_hidden').val()
                     },
                     success:function(data){
                            $('#quotation_details').html(data);
                            // update hidden selected bank if a radio is pre-checked in returned HTML
                            var sel = $("input[name='selected_bank']:checked").val();
                            $('#selected_bank_hidden').val(sel || '');
                     }
              });
});
// set initial hidden value if a bank is already checked on load
var initialBank = $("input[name='selected_bank']:checked").val();
if(initialBank){
       $('#selected_bank_hidden').val(initialBank);
}

// auto load if quotation already selected
<?php if (!$is_edit) { ?>
if($('#quotation_select').val()!="")
{
    $('#quotation_select').trigger('change');
}
<?php } ?>

// add payment row (supports both inline and persistent add buttons)
$(document).on('click', '#addRow, .addRowBtn', function(){
       var row='';
       row+='<tr>';
       row+='<td><input class="form-control" name="payment_term[]"></td>';
       row+='<td><input class="form-control" name="payment_percent[]" type="number" step="0.01"></td>';
       row+='<td><input class="form-control" name="required_amount[]" type="number" step="0.01"></td>';
       row+='<td><input class="form-control" name="due_date[]" type="date"></td>';
       row+='<td><button type="button" class="btn btn-danger removeRow">X</button></td>';
       row+='</tr>';
       $('#payment_table tbody').append(row);
});
$(document).on(
'click',
'.removeRow',
function(){
$(this)
.closest('tr')
.remove();
});

// keep hidden selected_bank in sync with radio inputs
$(document).on('change', "input[name='selected_bank']", function(){
       $('#selected_bank_hidden').val($(this).val());
});

});
</script>