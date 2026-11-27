<link rel="stylesheet" href="<?php echo base_url() ?>public/vendors/bootstrap-daterangepicker/daterangepicker.css">
<script src="<?php echo base_url() ?>public/vendors/moment/min/moment.min.js"></script>
<script src="<?php echo base_url() ?>public/vendors/bootstrap-daterangepicker/daterangepicker.js"></script>

<div class="x_panel">
    <div class="x_content">
        <form class="form-horizontal form-label-left" 
              action="<?php echo base_url('index.php/accounts/search_outstanding_report'); ?>" 
              method="post" id="receipt" name="receipt" autocomplete="off">

            <div class="form-group row">
                <!-- From Date -->
                <label class="control-label col-md-1 col-sm-2 col-xs-12">From <span class="required">*</span></label>
                <div class="col-md-2 col-sm-3 col-xs-12">
                    <div class="input-group">
                        <input type="text" class="form-control datepicker1" 
                               name="from" id="from"
                               value="<?php echo isset($from) ? $from : date('d-M-Y'); ?>" required>
                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                    </div>
                </div>

                <!-- To Date -->
                <label class="control-label col-md-1 col-sm-2 col-xs-12">To <span class="required">*</span></label>
                <div class="col-md-2 col-sm-3 col-xs-12">
                    <div class="input-group">
                        <input type="text" class="form-control datepicker1" 
                               name="to" id="to"
                               value="<?php echo isset($to) ? $to : date('d-M-Y'); ?>" required>
                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                    </div>
                </div>

                <!-- Type -->
                <label class="control-label col-md-1 col-sm-2 col-xs-12">Type</label>
                <div class="col-md-2 col-sm-3 col-xs-12">
                    <select class="form-control select2" name="request_type" id="request_type" onchange="handleRequestTypeChange()">
                        <option value="">Select Type</option>
                        <option value="Sundry Creditors" <?= (isset($request_type) && $request_type == 'Sundry Creditors') ? 'selected' : '' ?>>Sundry Creditors</option>
                        <option value="Sundry Debtors" <?= (isset($request_type) && $request_type == 'Sundry Debtors') ? 'selected' : '' ?>>Sundry Debtors</option>
                    </select>
                </div>

                <!-- Branch Dropdown -->
                <label class="control-label col-md-1">Branch</label>
                <div class="col-md-2">
                    <select class="form-control select2" name="branch_id" id="branch_id" onchange="submitForm()">
                        <option value="">All Branches</option>
                        <?php if(!empty($branch_list)) { foreach ($branch_list as $branch) { ?>
                            <option value="<?php echo $branch->branch_id; ?>"
                                <?= (isset($branch_id) && $branch_id == $branch->branch_id) ? 'selected' : '' ?>>
                                <?php echo $branch->branch_name; ?>
                            </option>
                        <?php } } ?>
                    </select>
                </div>
            </div>

            <!-- Ledger Dropdown -->
            <div class="form-group row" id="ledgerDropdownContainer" <?= empty($ledgers) ? 'style="display:none;"' : '' ?>>
                <label class="control-label col-md-1 col-sm-2 col-xs-12">Ledger</label>
                <div class="col-md-5 col-sm-5 col-xs-12">
                    <select class="form-control select2" name="ledger_id" id="ledger_id" onchange="submitForm()">
                        <option value="">All Ledgers</option>
                        <?php if (!empty($ledgers)) : ?>
                            <?php foreach ($ledgers as $ledger): ?>
                                <option value="<?= $ledger->account_id ?>" <?= (isset($ledger_id) && $ledger_id == $ledger->account_id) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($ledger->account_name) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
            </div>

            <div class="form-group row">
                <div class="col-md-12 col-sm-12 col-xs-12 text-right">
                    <button type="submit" class="btn btn-primary btn-sm">Go</button>
                    <button type="button" class="btn btn-warning btn-sm" onclick="submitPrint()">Print</button>
                    <button type="button" class="btn btn-success btn-sm" onclick="submitExport()">Export to Excel</button>
                </div>
            </div>
        </form>

        <!-- Grouped Ledger Table -->
        <div class="table-responsive">
            <table class="table table-striped table-bordered nowrap">
                <thead>
                    <tr style="background-color: #1f3a60; color: #fff;">
                        <th style="width: 5%;">S.No</th>
                        <th style="width: 12%;">Invoice Date</th>
                        <th style="width: 18%;">Ref / Invoice No</th>
                        <th style="width: 15%; text-align: right;">Total Amount</th>
                        <th style="width: 15%; text-align: right;">Amount Paid</th>
                        <th style="width: 20%; text-align: right;">Outstanding Balance</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (!empty($records)) {
                        // Group records array by Party Name
                        $grouped_records = array();
                        foreach ($records as $row) {
                            $party = !empty($row->party_name) ? $row->party_name : 'N/A';
                            $grouped_records[$party][] = $row;
                        }

                        $grand_total_amt  = 0;
                        $grand_paid_amt   = 0;
                        $grand_due_amt    = 0;

                        foreach ($grouped_records as $party_name => $vouchers) {
                            $s_no = 1;
                            $sub_total_amt  = 0;
                            $sub_paid_amt   = 0;
                            $sub_due_amt    = 0;
                            ?>
                            
                            <!-- Ledger Group Header -->
                            <tr style="background-color: #e9ecef; font-weight: bold;">
                                <td colspan="6" style="font-size: 14px; color: #1a365d;">
                                    <i class="fa fa-user"></i> Party : <?= htmlspecialchars($party_name) ?>
                                </td>
                            </tr>

                            <?php foreach ($vouchers as $voucher) { 
                                $inv_amt  = $voucher->sum_amt;
                                $paid_amt = $voucher->sum_paid_amt;
                                $due_amt  = $voucher->sum_due_amt;

                                $sub_total_amt += $inv_amt;
                                $sub_paid_amt  += $paid_amt;
                                $sub_due_amt   += $due_amt;

                                $display_code = !empty($voucher->inv_no) ? $voucher->inv_no : $voucher->voucher_code;
                            ?>
                                <tr>
                                    <td class="text-center"><?= $s_no++; ?></td>
                                    <td class="text-center"><?= date('d-M-Y', strtotime($voucher->voucher_date)); ?></td>
                                    <!-- Drilldown Voucher Code Link -->
                                    <td class="text-center">
                                        <a href="javascript:void(0);" 
                                           class="view-voucher-drilldown font-weight-bold text-primary" 
                                           data-voucher-code="<?= htmlspecialchars($voucher->voucher_code); ?>">
                                            <?= htmlspecialchars($display_code); ?>
                                        </a>
                                    </td>
                                    <td class="text-right"><?= number_format($inv_amt, 2); ?></td>
                                    <td class="text-right"><?= number_format($paid_amt, 2); ?></td>
                                    <td class="text-right"><?= number_format($due_amt, 2); ?></td>
                                </tr>
                            <?php } ?>

                            <!-- Subtotal Row per Ledger -->
                            <tr style="background-color: #f8f9fa; font-weight: bold;">
                                <td colspan="3" class="text-right" style="color: #495057;">Subtotal for <?= htmlspecialchars($party_name) ?>:</td>
                                <td class="text-right"><?= number_format($sub_total_amt, 2); ?></td>
                                <td class="text-right"><?= number_format($sub_paid_amt, 2); ?></td>
                                <td class="text-right" style="color: #d9534f;"><?= number_format($sub_due_amt, 2); ?></td>
                            </tr>

                            <?php 
                            $grand_total_amt += $sub_total_amt;
                            $grand_paid_amt  += $sub_paid_amt;
                            $grand_due_amt   += $sub_due_amt;
                        } ?>

                        <!-- Grand Total Row -->
                        <tr style="background-color: #d1ecf1; font-weight: bold; font-size: 14px;">
                            <td colspan="3" class="text-right" style="color: #0c5460;">GRAND TOTAL:</td>
                            <td class="text-right"><?= number_format($grand_total_amt, 2); ?></td>
                            <td class="text-right"><?= number_format($grand_paid_amt, 2); ?></td>
                            <td class="text-right" style="color: #721c24;"><?= number_format($grand_due_amt, 2); ?></td>
                        </tr>

                    <?php } else { ?>
                        <tr>
                            <td colspan="6" class="text-center">No outstanding records found.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Drilldown Modal Structure -->
<div class="modal fade" id="voucherModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Voucher Details: <span id="modalVoucherCode" class="font-weight-bold"></span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="voucherLoading" class="text-center my-4">
                    <i class="fa fa-spinner fa-spin fa-2x text-primary"></i>
                </div>
                <div id="voucherContent"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function () {
    $('.datepicker1').daterangepicker({
        singleDatePicker: true,
        showDropdowns: true,
        locale: { format: 'DD-MMM-YYYY' },
        autoApply: true
    });

    $('.select2').select2({
        width: '100%'
    });

    // Drilldown Click Handler
    $('.view-voucher-drilldown').on('click', function(e) {
        e.preventDefault();
        
        var voucherCode = $(this).data('voucher-code');

        $('#modalVoucherCode').text(voucherCode);
        $('#voucherContent').html('');
        $('#voucherLoading').show();
        $('#voucherModal').modal('show');

        $.ajax({
            url: '<?= base_url("index.php/Accounts/ajax_voucher_drilldown"); ?>',
            type: 'POST',
            data: { voucher_code: voucherCode },
            success: function(response) {
                $('#voucherLoading').hide();
                $('#voucherContent').html(response);
            },
            error: function() {
                $('#voucherLoading').hide();
                $('#voucherContent').html('<div class="alert alert-danger">Failed to load voucher details.</div>');
            }
        });
    });
});

function handleRequestTypeChange() {
    var requestType = $('#request_type').val();
    if (requestType === 'Sundry Creditors' || requestType === 'Sundry Debtors') {
        $('#ledgerDropdownContainer').show();
    } else {
        $('#ledgerDropdownContainer').hide();
        $('#ledger_id').val('');
    }
    submitForm();
}

function submitForm() {
    $('#receipt').submit();
}

function submitPrint() {
    const form = $('<form>', {
        method: 'post',
        action: "<?php echo base_url('index.php/Accounts/print_outstanding_report'); ?>",
        target: '_blank'
    }).append(
        $('<input>', { type: 'hidden', name: 'from', value: '<?php echo isset($from) ? $from : ''; ?>' }),
        $('<input>', { type: 'hidden', name: 'to', value: '<?php echo isset($to) ? $to : ''; ?>' }),
        $('<input>', { type: 'hidden', name: 'ledger_id', value: '<?php echo isset($ledger_id) ? $ledger_id : ''; ?>' }),
        $('<input>', { type: 'hidden', name: 'request_type', value: '<?php echo isset($request_type) ? $request_type : ''; ?>' }),
        $('<input>', { type: 'hidden', name: 'branch_id', value: '<?php echo isset($branch_id) ? $branch_id : ''; ?>' })
    );
    $('body').append(form);
    form.submit();
}

function submitExport() {
    const form = $('<form>', {
        method: 'post',
        action: "<?php echo base_url('index.php/Accounts/export_outstanding_report_details'); ?>"
    }).append(
        $('<input>', { type: 'hidden', name: 'from', value: '<?php echo isset($from) ? $from : ''; ?>' }),
        $('<input>', { type: 'hidden', name: 'to', value: '<?php echo isset($to) ? $to : ''; ?>' }),
        $('<input>', { type: 'hidden', name: 'ledger_id', value: '<?php echo isset($ledger_id) ? $ledger_id : ''; ?>' }),
        $('<input>', { type: 'hidden', name: 'request_type', value: '<?php echo isset($request_type) ? $request_type : ''; ?>' }),
        $('<input>', { type: 'hidden', name: 'branch_id', value: '<?php echo isset($branch_id) ? $branch_id : ''; ?>' })
    );
    $('body').append(form);
    form.submit();
}
</script>