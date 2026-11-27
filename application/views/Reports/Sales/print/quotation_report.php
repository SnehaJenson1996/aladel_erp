<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Quotation Report</title>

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
            font-size: 12px;
        }

        /* Header Flexbox: Logo left, Title right */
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
            color: #e8b41a; /* Gold theme from original code */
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

        /* Table Styling */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }

        thead tr {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        thead th {
            text-align: center;
        }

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
                display: table-header-group; /* Ensures header repeats on new pages */
            }
        }
    </style>
</head>

<body>

    <!-- Header Section (Logo Left, Heading Right) -->
    <div class="header-container">
        <img src="<?= $headerPath ?>" alt="Company Logo" class="header-img">
        <h1 class="main-heading">Quotation Report</h1>
    </div>

    <!-- Date Range Subtitle -->
    <div class="report-subtitle">
        Quotation Report from <?= htmlspecialchars($_GET['from_date'] ?? '') ?> to <?= htmlspecialchars($_GET['to_date'] ?? '') ?>
    </div>

    <!-- Separator Line -->
    <div class="separator"></div>

    <!-- Data Table -->
    <table>
        <thead>
            <tr>
                <th style="width: 5%;">Sl. No</th>
                <th style="width: 15%;">Quotation Code</th>
                <th style="width: 10%;">Date</th>
                <th style="width: 25%;">Customer</th>
                <th style="width: 15%;">Grand Total</th>
                <th style="width: 15%;">Created By</th>
                <th style="width: 15%;">Last Updated By</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($records)): ?>
                <?php $i = 1; foreach ($records as $row): ?>
                <tr>
                    <td style="text-align: center;"><?= $i++; ?></td>
                    <td><?= htmlspecialchars($row->quotation_code) ?></td>
                    <td><?= htmlspecialchars($row->quotation_date) ?></td>
                    <td><?= htmlspecialchars($row->customer_name ?: '-') ?></td>
                    <td><?= htmlspecialchars($row->grand_total ?: '-') ?></td>
                    <td><?= htmlspecialchars($row->created ?: '-') ?></td>
                    <td><?= htmlspecialchars($row->last_updated ?: '-') ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" style="text-align: center; padding: 12px;">No records found</td>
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