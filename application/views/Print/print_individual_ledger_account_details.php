<?php
$this->load->helper('myopeningbalance');
?>

<style>
    header,
    footer {
        position: fixed;
        width: 100%;
        left: 0;
        right: 0;
    }

    header {
        top: 0;
        text-align: center;
    }

    header img {
        max-width: 100%;
        height: 120px;
        object-fit: contain;
    }

    footer {
        bottom: 0;
        text-align: center;
    }

    main {
        margin-top: 130px;
        margin-bottom: 110px;
    }

    @media screen {
        main {
            margin-top: 130px;
        }
    }

    @media print {
        header,
        footer {
            position: fixed;
            width: 100%;
            left: 0;
            right: 0;
        }

        header {
            top: 0;
            text-align: center;
        }

        footer {
            bottom: 0;
            text-align: center;
        }

        main {
            margin-top: 140px !important;
            margin-bottom: 100px !important;
        }

        img {
            max-width: 100%;
            height: auto;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        table td, table th {
            padding: 5px;
        }
    }
</style>

<header style="margin-bottom: 10px; width:100%;">
    <img src="<?= base_url('public/header_05/1.jpg'); ?>" width="100%" />
</header>

<main>
    <p style="font-size:16px; font-weight:bold;">Individual Ledger Details</p>
    
    <table width="100%" border="1" cellspacing="0" cellpadding="5">
        <tr>
            <td><strong>Report Date :</strong> <?php echo date('d-M-Y'); ?></td>
            <td></td>
        </tr>
        <tr>
            <td><strong>Ledger Account :</strong> <?php echo get_accountname_by_id($account_id); ?></td>
            <td><strong>Period :</strong> <?php echo date('d-M-Y', strtotime($from_date)) . ' to ' . date('d-M-Y', strtotime($to_date)); ?></td>
        </tr>
    </table>
    
    <br>

    <table width="100%" border="1" cellspacing="0" cellpadding="5" style="font-size: 12px;">
        <thead>
            <tr bgcolor="#f2f2f2">
                <th width="5%">Sr.No</th>
                <th width="12%">Txn Date</th>
                <th width="35%">Particulars</th>
                <th width="15%">Voucher Code</th>
                <th width="13%">Txn Type</th>
                <th width="10%">Debit</th>
                <th width="10%">Credit</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $count = 0;
        $total = 0;
        $totalc = 0;
        $credit_amount = 0;
        $debit_amount = 0;
        $tamount = 0;
        $opening_balance = 0;
        $opening_bal = 0;
        $for_loop = 0;
        $j = 1;

        $opening_bal = calculate_opening_bal($from_date, $account_id, $branch_id);
        
        if ($opening_bal > 0) : ?>
            <tr>
                <td colspan="5"><strong>Dr. Opening Balance</strong></td>
                <td align="right"><strong><?php echo sprintf("%0.2f", $opening_bal) . " Dr"; ?></strong></td>
                <td></td>
            </tr>
        <?php else : ?>
            <tr bgcolor="#ccccc">
                <td colspan="5"><strong>Cr. Opening Balance</strong></td>
                <td></td>
                <td align="right"><strong><?php echo sprintf("%0.2f", ($opening_bal) * (-1)) . " Cr"; ?></strong></td>
            </tr>
        <?php endif; ?>

        <?php if (!empty($ledger_transaction_records)) :
            foreach ($ledger_transaction_records as $row): 
                $for_loop++;
                if ($row->voucher_date != '' && $row->amount > 0) :
                    $time = strtotime($row->voucher_date);
                    $new_date = date('d-M-Y', $time);
                    $tamount = $row->amount;
                    ?>
                    <tr>
                        <td align="center"><?php echo $j; ?></td>
                        <td><?php echo $new_date; ?></td>
                        <td>
                            <?php 
                            $ref_no       = $row->ref_no ?? '-';
                            $po_code      = $row->po_code ?? '-';
                            $narration    = $row->narration ?? '';
                            $invoice_date = !empty($row->invoice_date) ? date('d-M-Y', strtotime($row->invoice_date)) : '-';

                            if ($row->voucher_type == 'S') {
                                echo 'Ref No: ' . $ref_no . '<br>Invoice Date: ' . $invoice_date . '<br>Client PO: ' . $po_code;
                            } else if ($row->voucher_type == 'G') {
                                echo 'Invoice No: ' . $ref_no . '<br>Invoice Date: ' . $invoice_date . '<br>Ref No: ' . $po_code;
                            } else {
                                echo !empty($narration) ? $narration : '-';
                            }
                            ?>
                        </td>
                        <td><?php echo $row->voucher_code; ?></td>
                        <td>
                            <?php
                            switch ($row->voucher_type) {
                                case 'S': echo 'Sales Invoice'; break;
                                case 'G': echo 'PO GRN Invoice'; break;
                                case 'R': echo 'Receipt'; break;
                                case 'P': echo 'Payment'; break;
                                case 'C': echo 'Credit Note'; break;
                                case 'D': echo 'Debit Note'; break;
                                case 'J': echo 'Journal'; break;
                                case 'N': echo 'Contra Entry'; break;
                                case 'EX': echo 'Expense Entry'; break;
                                default: echo $row->voucher_type; break;
                            }
                            ?>
                        </td>

                        <!-- Debit Column -->
                        <?php if (strtoupper($row->drcr_type) == "DR") : 
                            $debit_amount += $tamount; ?>
                            <td align="right"><?php echo sprintf("%0.2f", $tamount); ?></td>
                        <?php else : ?>
                            <td></td>
                        <?php endif; ?>

                        <!-- Credit Column -->
                        <?php if (strtoupper($row->drcr_type) == "CR") : 
                            $credit_amount += $tamount; ?>
                            <td align="right"><?php echo sprintf("%0.2f", $tamount); ?></td>
                        <?php else : ?>
                            <td></td>
                        <?php endif; ?>
                    </tr>
                    <?php 
                    $j++;
                endif;
            endforeach;
        endif; 
        ?>
        </tbody>
        
        <tfoot>
            <tr>
                <td colspan="4"></td>
                <td style="font-weight: bold">Trans Total:</td>
                <td align="right" style="font-weight: bold"><?php echo sprintf("%0.2f", $debit_amount); ?></td>
                <td align="right" style="font-weight: bold"><?php echo sprintf("%0.2f", $credit_amount); ?></td>
            </tr>

            <?php 
            if ($opening_bal > 0) {
                $display_total_db = $debit_amount + $opening_bal;
                $display_total_cr = $credit_amount;
            } else {
                $display_total_cr = $credit_amount + ($opening_bal * -1);
                $display_total_db = $debit_amount;
            }

            $bal = $display_total_db - $display_total_cr;

            if ($bal > 0): ?>
                <tr bgcolor="#ccccc">
                    <td colspan="5"><strong>Dr. Closing Balance</strong></td>
                    <td align="right" style="font-weight: bold"><?php echo sprintf("%0.2f", $bal) . " Dr"; ?></td>
                    <td></td>
                </tr>
            <?php else : ?>
                <tr class="last" bgcolor="#ccccc">
                    <td colspan="5"><strong>Cr. Closing Balance</strong></td>
                    <td></td>
                    <td align="right" style="font-weight: bold"><?php echo sprintf("%0.2f", ($bal * -1)) . " Cr"; ?></td>
                </tr>
            <?php endif; ?>
        </tfoot>
    </table>
</main>

<footer style="margin-top:30px; text-align:left; width:100%;">
    <img src="<?= base_url('public/footer/2.png'); ?>" />
</footer>