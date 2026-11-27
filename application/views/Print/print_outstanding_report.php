<!DOCTYPE html>
<html>

<head>
    <title>Outstanding Report</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            background: white;
            margin: 0;
            padding: 0;
        }

        #printable {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 20px;
        }

        .report-title-bar {
            background-color: #d3d3d3;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
            color: #000;
            font-weight: bold;
            text-align: center;
            padding: 8px;
            margin-top: 10px;
            font-size: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }

        th {
            background-color: #1f3a60 !important;
            color: #ffffff !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
            text-align: center;
        }

        .party-header-row {
            background-color: #e9ecef !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
            font-weight: bold;
            font-size: 13px;
        }

        .subtotal-row {
            background-color: #f8f9fa !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
            font-weight: bold;
        }

        .grandtotal-row {
            background-color: #d1ecf1 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
            font-weight: bold;
            font-size: 13px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
            font-weight: bold;
        }

        .meta-info {
            margin-top: 20px;
            font-size: 12px;
        }

        .footer {
            font-size: 12px;
            page-break-inside: avoid;
            margin-top: auto;
            padding-top: 15px;
        }

        .footer .bottom {
            display: flex;
            justify-content: space-between;
            font-weight: bold;
            border-top: 1px solid #000;
            padding-top: 8px;
        }

        .sub-table {
            margin-top: 10px;
        }

        .sub-table td {
            border: none !important;
            padding: 4px 0;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }

        @media print {
            html, body {
                height: 100%;
            }

            .no-print {
                display: none;
            }

            thead {
                display: table-header-group;
            }

            tr {
                page-break-inside: avoid;
            }
        }
    </style>
</head>

<body>

    <!-- Header -->
    <header style="padding: 10px 0;">
        <div style="display: flex; justify-content: center; align-items: center;">
            <img src="<?= base_url('public/header/2.png'); ?>" width="100%" />
        </div>
    </header>

    <main style="padding: 0 20px;">
        <!-- Report Title -->
        <div class="report-title-bar">
            <?php
           
                echo 'OUTSTANDING REPORT';
        
            ?>
        </div>

        <!-- Date Info -->
        <table class="sub-table">
            <tr>
                <td><strong>Today's Date:</strong> <?php echo date('d-M-Y'); ?></td>
                <td><strong>From Date:</strong> <?php echo !empty($_POST['from']) ? date('d-M-Y', strtotime($_POST['from'])) : date('d-M-Y'); ?></td>
                <td><strong>To Date:</strong> <?php echo !empty($_POST['to']) ? date('d-M-Y', strtotime($_POST['to'])) : date('d-M-Y'); ?></td>
            </tr>
        </table>

        <!-- Data Table -->
        <table>
            <thead>
                <tr>
                    <th style="width: 6%;">S.No</th>
                    <th style="width: 14%;">Invoice Date</th>
                    <th style="width: 20%;">Ref / Invoice No</th>
                    <th style="width: 15%;">LPO No</th>
                    <th style="width: 15%;">Total Amount</th>
                    <th style="width: 15%;">Amount Paid</th>
                    <th style="width: 15%;">Outstanding Balance</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (!empty($records)):
                    // Group records array by Party/Ledger Name
                    $grouped_records = array();
                    foreach ($records as $row) {
                        $party = !empty($row->party_name) ? $row->party_name : (!empty($row->account_name) ? $row->account_name : (!empty($row->cust_name) ? $row->cust_name : 'N/A'));
                        $grouped_records[$party][] = $row;
                    }

                    $grand_total_amt = 0;
                    $grand_paid_amt  = 0;
                    $grand_due_amt   = 0;
                    $total_vouchers  = 0;

                    foreach ($grouped_records as $party_name => $vouchers):
                        $s_no = 1;
                        $sub_total_amt = 0;
                        $sub_paid_amt  = 0;
                        $sub_due_amt   = 0;
                ?>
                        <!-- Group Header Row -->
                        <tr class="party-header-row">
                            <td colspan="7">
                                &#128100; Party / Ledger: <?= htmlspecialchars($party_name); ?>
                            </td>
                        </tr>

                        <?php foreach ($vouchers as $voucher): 
                            $inv_amt  = isset($voucher->sum_amt) ? $voucher->sum_amt : 0;
                            $paid_amt = isset($voucher->sum_paid_amt) ? $voucher->sum_paid_amt : (isset($voucher->sum_received_amt) ? $voucher->sum_received_amt : 0);
                            $due_amt  = isset($voucher->sum_due_amt) ? $voucher->sum_due_amt : 0;

                            $sub_total_amt += $inv_amt;
                            $sub_paid_amt  += $paid_amt;
                            $sub_due_amt   += $due_amt;
                            $total_vouchers++;
                            
                            $inv_no = !empty($voucher->inv_no) ? $voucher->inv_no : $voucher->voucher_code;
                            $lpo_no = !empty($voucher->lpo_no) ? $voucher->lpo_no : '-';
                        ?>
                            <tr>
                                <td class="text-center"><?= $s_no++; ?></td>
                                <td class="text-center"><?= date('d-M-Y', strtotime($voucher->voucher_date)); ?></td>
                                <td class="text-center"><?= $inv_no; ?></td>
                                <td class="text-center"><?= $lpo_no; ?></td>
                                <td class="text-right"><?= number_format($inv_amt, 2); ?></td>
                                <td class="text-right"><?= number_format($paid_amt, 2); ?></td>
                                <td class="text-right"><?= number_format($due_amt, 2); ?></td>
                            </tr>
                        <?php endforeach; ?>

                        <!-- Subtotal Row -->
                        <tr class="subtotal-row">
                            <td colspan="4" class="text-right">Subtotal for <?= htmlspecialchars($party_name); ?>:</td>
                            <td class="text-right"><?= number_format($sub_total_amt, 2); ?></td>
                            <td class="text-right"><?= number_format($sub_paid_amt, 2); ?></td>
                            <td class="text-right" style="color: #d9534f;"><?= number_format($sub_due_amt, 2); ?></td>
                        </tr>

                        <?php 
                        $grand_total_amt += $sub_total_amt;
                        $grand_paid_amt  += $sub_paid_amt;
                        $grand_due_amt   += $sub_due_amt;
                    endforeach; 
                ?>

                    <!-- Grand Total Row -->
                    <tr class="grandtotal-row">
                        <td colspan="4" class="text-right">GRAND TOTAL:</td>
                        <td class="text-right"><?= number_format($grand_total_amt, 2); ?></td>
                        <td class="text-right"><?= number_format($grand_paid_amt, 2); ?></td>
                        <td class="text-right" style="color: #721c24;"><?= number_format($grand_due_amt, 2); ?></td>
                    </tr>

                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center">No outstanding records found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Totals Summary -->
        <div class="summary-row">
            <div><strong>Total Invoices/Vouchers: <?= isset($total_vouchers) ? $total_vouchers : 0; ?></strong></div>
            <div><strong>Total Outstanding Amount: <?= number_format(isset($grand_due_amt) ? $grand_due_amt : 0, 2); ?></strong></div>
        </div>

        <!-- Meta Info -->
        <div class="meta-info">
            <strong>Report Dated</strong>: <?= date('d-M-Y'); ?><br>
            <strong>Report Generated By</strong>: <?= $this->session->userdata('user_name'); ?>
        </div>

        <!-- Footer Section -->
        <div class="footer">
            <div class="bottom">
                <div>&copy;<?php echo date('Y'); ?> For Bangalore Elect Switchgear, Designed and developed by Concepts 360 Plus</div>
                <div id="page-number"></div>
            </div>
        </div>
    </main>

    <footer style="margin-top:20px; text-align:center; width:100%;">
        <img src="<?= base_url('public/footer/2.png'); ?>" />
    </footer>

    <script>
        window.onload = function() {
            window.print();
        };

        let totalPages = Math.ceil(document.body.scrollHeight / window.innerHeight);
        document.getElementById("page-number").innerText = "Page 1 of " + totalPages;
    </script>
</body>

</html>