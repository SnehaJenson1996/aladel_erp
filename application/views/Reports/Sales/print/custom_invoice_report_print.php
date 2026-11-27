<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Invoice Report</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 8mm 8mm 18mm 8mm;

            @bottom-right {
                content: "Page " counter(page) " of " counter(pages);
                font-family: Arial, sans-serif;
                font-size: 8pt;
            }

            @bottom-left {
                content: "©<?= date('Y') ?> For Al Adel Automatic Doors TR. LLC, Designed and developed by Concepts 360 Plus";
                font-family: Arial, sans-serif;
                font-size: 8pt;
            }
        }

        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            font-size: 9px;
            color: #333;
            background-color: #fff;
        }

        /* Header Layout */
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 6px;
        }

        .header-img {
            max-width: 240px;
            height: 65px;
            object-fit: contain;
        }

        .main-heading {
            font-size: 18px;
            font-weight: bold;
            color: #e8b41a; /* Gold theme */
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0;
            text-align: right;
        }

        .report-subtitle {
            margin: 4px 0 8px 0;
            font-weight: bold;
            font-size: 10px;
            text-align: left;
            color: #333;
        }

        .separator {
            height: 2px;
            background-color: #525453;
            margin-bottom: 8px;
        }

        /* Data Table Styling */
        table.main-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5px;
            table-layout: fixed; /* Forces columns to strictly respect defined widths */
        }

        table.main-table th, 
        table.main-table td {
            border: 1px solid #777;
            padding: 4px 3px;
            word-wrap: break-word;
            overflow-wrap: break-word;
            word-break: break-word;
            vertical-align: middle;
        }

        table.main-table thead tr {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        table.main-table thead th {
            text-align: center;
            font-size: 8px;
            padding: 5px 2px;
        }

        tr {
            page-break-inside: avoid;
        }

        /* Standardized Column Width Classes (Percentages tuned for 29 columns) */
        .col-xs  { width: 1.8%; text-align: center; } /* Sl No */
        .col-sm  { width: 2.8%; } /* Short codes / dates */
        .col-md  { width: 3.5%; } /* Medium text */
        .col-lg  { width: 4.8%; } /* Longer text / Names */
        .col-num { width: 3.3%; text-align: right; } /* Currency values */

        /* Nested Table Styling for Expanded Row Items */
        .nested-row-container {
            background-color: #fafafa;
            padding: 6px !important;
        }

        table.nested-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5px;
            background: #fff;
            table-layout: auto;
        }

        table.nested-table th, 
        table.nested-table td {
            border: 1px dashed #aaa;
            padding: 4px;
        }

        table.nested-table thead tr {
            background-color: #e9e9e9;
        }

        @media print {
            body {
                margin: 0;
            }

            thead {
                display: table-header-group; /* Ensures repeated headers on new pages */
            }

            tr {
                page-break-inside: avoid;
            }
        }
    </style>
</head>

<body>

    <!-- Header Section -->
    <div class="header-container">
        <img src="<?= $headerPath ?>" alt="Company Logo" class="header-img">
        <h1 class="main-heading">Invoice Report</h1>
    </div>

    <!-- Date Range Subtitle -->
    <div class="report-subtitle">
        Invoice Report from <?= htmlspecialchars($_GET['from_date'] ?? $from_date ?? '') ?> to <?= htmlspecialchars($_GET['to_date'] ?? $to_date ?? '') ?>
    </div>

    <!-- Separator Line -->
    <div class="separator"></div>

    <!-- Data Table -->
    <table class="main-table">
        <thead>
            <tr>
                <th class="col-xs">Sl.<br>No</th>
                <th class="col-sm">Inv Date</th>
                <th class="col-sm">Inv Code</th>
                <th class="col-lg">Buyer</th>
                <th class="col-lg">Buyer Address</th>
                <th class="col-md">Consignee</th>
                <th class="col-sm">Voucher Type</th>
                <th class="col-sm">Voucher No.</th>
                <th class="col-sm">Voucher Ref.</th>
                <th class="col-sm">TRN</th>
                <th class="col-md">Narration</th>
                <th class="col-md">Order No. & Date</th>
                <th class="col-sm">Terms of Pay</th>
                <th class="col-sm">Other Ref.</th>
                <th class="col-sm">Terms Deliv.</th>
                <th class="col-md">Deliv. Note & Date</th>
                <th class="col-sm">Despatch Doc.</th>
                <th class="col-sm">Despatch Thru</th>
                <th class="col-md">Destination</th>
                <th class="col-sm">Receipt Place</th>
                <th class="col-sm">Vessel/Flight</th>
                <th class="col-sm">Port Load</th>
                <th class="col-sm">Port Disch.</th>
                <th class="col-num">Gross Total</th>
                <th class="col-num">SALES</th>
                <th class="col-num">VAT</th>
                <th class="col-num">DISCOUNT</th>
                <th class="col-num">Advance Pay</th>
                <th class="col-num">Retention</th>
            </tr>
        </thead>

        <tbody>

        <?php
        $i = 1;
        $grand_total_sum = 0;

        if (!empty($records)):

            foreach ($records as $row):

                $invoice_id = $row['invoice_id'] ?? '';
                $grand_total = (float)($row['grand_total'] ?? 0);
                $grand_total_sum += $grand_total;

                $quotation_code = $row['quotation_code'] ?? '';
                $quotation_date = $row['quotation_date'] ?? '';
                $order_no_date = '';

                if ($quotation_code !== '') {
                    $order_no_date = htmlspecialchars($quotation_code);
                    if ($quotation_date !== '' && strtotime($quotation_date) !== false) {
                        $order_no_date .= ' / ' . date('d-m-Y', strtotime($quotation_date));
                    }
                }

                $delivery_code = trim((string)($row['delivery_code'] ?? ''));
                $delivery_date = trim((string)($row['delivery_date'] ?? ''));
                $delivery_no_date = '';

                if ($delivery_code !== '') {
                    $delivery_no_date = htmlspecialchars($delivery_code);
                    if (
                        $delivery_date !== '' &&
                        $delivery_date !== '0' &&
                        $delivery_date !== '0000-00-00' &&
                        $delivery_date !== '0000-00-00 00:00:00'
                    ) {
                        $date = DateTime::createFromFormat('Y-m-d H:i:s', $delivery_date);
                        if ($date !== false) {
                            $delivery_no_date .= ' / ' . $date->format('d-m-Y');
                        }
                    }
                }
        ?>

            <tr>
                <td class="col-xs"><?= $i++ ?></td>
                <td><?= !empty($row['invoice_date']) ? date('d-m-Y', strtotime($row['invoice_date'])) : '' ?></td>
                <td><?= htmlspecialchars($row['invoice_code'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['customer_name'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['customer_address'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['consignee'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['voucher_type'] ?? 'Sales Invoice') ?></td>
                <td><?= htmlspecialchars($row['voucher_code'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['supplier_invoice_no'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['customer_TR_no'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['narration'] ?? '') ?></td>
                <td><?= $order_no_date ?></td>
                <td><?= htmlspecialchars($row['payment_term'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['other_reference'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['delivery_term'] ?? '') ?></td>
                <td><?= $delivery_no_date ?></td>
                <td><?= htmlspecialchars($row['despatch_doc_no'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['delivery_mode'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['shipping_address'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['shipping_city'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['vessel_flight_no'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['port_of_loading'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['port_of_discharge'] ?? '') ?></td>
                <td class="col-num"><?= number_format((float)($row['grand_total'] ?? 0), 2) ?></td>
                <td class="col-num"><?= number_format((float)($row['sub_total'] ?? 0), 2) ?></td>
                <td class="col-num"><?= number_format((float)($row['vat_amount'] ?? 0), 2) ?></td>
                <td class="col-num"><?= number_format((float)($row['discount_amount'] ?? 0), 2) ?></td>
                <td class="col-num"><?= number_format((float)($row['advance_amount'] ?? 0), 2) ?></td>
                <td class="col-num"><?= number_format((float)($row['retention_amount'] ?? 0), 2) ?></td>
            </tr>

            <?php
            /* Item details inside expanded row */
            if (
                !empty($opened_invoice_ids) &&
                in_array((int)$invoice_id, $opened_invoice_ids)
            ):
                $this->CI =& get_instance();
                $this->CI->load->model('Reports_model');
                $items = $this->CI->Reports_model->get_invoice_items($invoice_id);

                if (!empty($items)):
            ?>

            <tr>
                <td colspan="29" class="nested-row-container">
                    <table class="nested-table">
                        <thead>
                            <tr>
                                <th style="width: 3%; text-align:center;">#</th>
                                <th style="width: 20%;">Product</th>
                                <th style="width: 37%;">Description</th>
                                <th style="width: 10%; text-align:right;">Quantity</th>
                                <th style="width: 10%; text-align:center;">Unit</th>
                                <th style="width: 10%; text-align:right;">Price</th>
                                <th style="width: 10%; text-align:right;">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($items as $index => $item): ?>
                            <tr>
                                <td style="text-align:center;"><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($item['product_name'] ?? $item['product_id'] ?? '') ?></td>
                                <td><?= htmlspecialchars($item['product_description'] ?? '') ?></td>
                                <td style="text-align:right;"><?= htmlspecialchars($item['order_quantity'] ?? 0) ?></td>
                                <td style="text-align:center;"><?= htmlspecialchars($item['unit_name'] ?? $item['unit_abbr'] ?? '') ?></td>
                                <td style="text-align:right;"><?= number_format((float)($item['unit_price'] ?? 0), 2) ?></td>
                                <td style="text-align:right;"><?= number_format((float)($item['total_amount'] ?? 0), 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </td>
            </tr>

            <?php
                endif;
            endif;

            endforeach;

        else:
        ?>

            <tr>
                <td colspan="29" style="text-align:center; padding: 15px;">
                    No records found
                </td>
            </tr>

        <?php endif; ?>

        <?php if (!empty($records)): ?>

            <tr style="font-weight:bold; background:#f2f2f2;">
                <td colspan="23" style="text-align:right;">Total:</td>
                <td class="col-num"><?= number_format($grand_total_sum, 2) ?></td>
                <td colspan="5"></td>
            </tr>

        <?php endif; ?>

        </tbody>
    </table>

    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>

</html>