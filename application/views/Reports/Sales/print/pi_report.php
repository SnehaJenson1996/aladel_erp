<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Sales Order Report</title>

    <style>
        @page {
            margin: 10mm 10mm 25mm 10mm;

            @bottom-right {
                content: "Page " counter(page) " of " counter(pages);
            }

            @bottom-left {
                content: "©<?= date('Y') ?> For Al Adel Automatic Doors TR. LLC, Designed and developed by Concepts 360 Plus";
            }
        }

        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #333;
        }

        /* Header Layout */
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }

        .header-img {
            max-width: 320px;
            height: 110px;
            object-fit: contain;
        }

        .main-heading {
            font-size: 22px;
            font-weight: bold;
            color: #e8b41a; /* Gold theme */
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0;
            text-align: right;
        }

        .report-subtitle {
            margin: 6px 0;
            font-weight: bold;
            font-size: 12px;
            text-align: left;
            color: #333;
        }

        .separator {
            height: 3px;
            background-color: #525453;
            margin-bottom: 12px;
        }

        /* Data Table Styling */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
            table-layout: auto;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 6px 8px;
            text-align: left;
            vertical-align: middle;
        }

        thead tr {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        thead th {
            text-align: center;
        }

        /* Text Alignment Helper Classes */
        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        /* Printable adjustments */
        tr {
            page-break-inside: avoid;
        }

        @media print {
            body {
                margin: 0;
            }

            .header-img {
                height: 90px;
            }

            .main-heading {
                font-size: 18px;
            }

            thead {
                display: table-header-group;
            }
        }
    </style>
</head>

<body>

    <!-- Header Section -->
    <div class="header-container">
        <img src="<?= $headerPath ?>" alt="Company Logo" class="header-img">
        <h1 class="main-heading">Sales Order Report</h1>
    </div>

    <!-- Date Subtitle -->
    <div class="report-subtitle">
        Sales Order Report from <?= htmlspecialchars($_POST['from_date'] ?? '') ?> to <?= htmlspecialchars($_POST['to_date'] ?? '') ?>
    </div>

    <!-- Separator Line -->
    <div class="separator"></div>

    <!-- Data Table -->
    <table>
        <thead>
            <tr>
                <th style="width: 4%;">Sl. No</th>
                <th style="width: 9%;">SO Code</th>
                <th style="width: 8%;">Date</th>
                <th style="width: 9%;">Quotation</th>
                <th style="width: 11%;">Customer</th>
                <th style="width: 10%;">Project</th>
                <th style="width: 11%;">Item</th>
                <th style="width: 8%;">Brand</th>
                <th style="width: 5%;">Qty</th>
                <th style="width: 7%;">Unit Price</th>
                <th style="width: 7%;">Amount</th>
                <th style="width: 6%;">Status</th>
                <th style="width: 5%;">Created By</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($records)): ?>
                <?php $i = 1; foreach ($records as $row): ?>
                <tr>
                    <td class="text-center"><?= $i++; ?></td>
                    <td><?= htmlspecialchars($row->so_code ?? '-') ?></td>
                    <td class="text-center"><?= !empty($row->so_date) ? date('d-m-Y', strtotime($row->so_date)) : '-' ?></td>
                    <td><?= htmlspecialchars($row->quotation_code ?? '-') ?></td>
                    <td><?= htmlspecialchars($row->customer_name ?? '') ?></td>
                    <td><?= htmlspecialchars($row->project_name ?? '') ?></td>
                    <td><?= htmlspecialchars($row->item_name ?? '') ?></td>
                    <td><?= htmlspecialchars($row->brand_name ?? '') ?></td>
                    <td class="text-right"><?= htmlspecialchars($row->quantity ?? '') ?></td>
                    <td class="text-right"><?= htmlspecialchars($row->unit_price ?? '') ?></td>
                    <td class="text-right"><?= htmlspecialchars($row->amount ?? '') ?></td>
                    <td class="text-center">
                        <?php if (($row->active ?? 0) == 1): ?>
                            <span class="label label-success">Active</span>
                        <?php else: ?>
                            <span class="label label-danger">Cancelled</span>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($row->created ?? '') ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="13" class="text-center" style="padding: 12px;">No records found</td>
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