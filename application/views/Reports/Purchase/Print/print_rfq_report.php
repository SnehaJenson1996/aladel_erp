<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>RFQ Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            color: #333;
            margin: 30px;
            background-color: #fff;
        }

        /* Large Header Section */
        .report-header {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 25px;
            border-bottom: 4px solid #333;
            padding-bottom: 25px;
            margin-bottom: 25px;
        }

        /* Larger Logo Styling */
        .header-img {
            max-height: 110px; /* Scaled up significantly */
            width: auto;
            object-fit: contain;
        }

        .header-titles {
            text-align: left;
        }

        /* Prominent Header Title */
        .header-titles h1 {
            margin: 0 0 8px 0;
            font-size: 32px; /* Increased from 20px */
            font-weight: 800;
            color: #d99b00; /* Darker gold/yellow for better accessibility */
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .header-titles p {
            margin: 0;
            font-size: 15px;
            color: #555;
        }

        /* Meta Details Section */
        .report-meta {
            margin-bottom: 25px;
            font-size: 14px;
            color: #222;
            text-align: left;
        }

        /* Main Data Table */
        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            text-align: left;
        }

        .report-table th, 
        .report-table td {
            padding: 12px 15px;
            border: 1px solid #ccc;
        }

        .report-table th {
            background-color: #4a4d4b;
            color: #ffffff;
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .report-table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        /* Column Widths */
        .col-sl { width: 8%; text-align: center; }
        .col-code { width: 22%; }
        .col-date { width: 20%; }
        .col-supplier { width: 50%; }
    </style>
</head>
<body>

    <!-- Large Top Header -->
    <header class="report-header">
        <img src="<?= $headerPath ?>" alt="Company Logo" class="header-img">
        <div class="header-titles">
            <h1>RFQ Report</h1>
            <p>Report Period: <strong><?php echo $from; ?></strong> to <strong><?php echo $to; ?></strong></p>
        </div>
    </header>

    <!-- Meta Information -->
    <section class="report-meta">
        <strong>Prepared by:</strong> <?php /* Insert prepared by variable here */ ?>
    </section>

    <!-- Content Table -->
    <main>
        <table class="report-table">
            <thead>
                <tr>
                    <th class="col-sl">Sl No</th>
                    <th class="col-code">RFQ Code</th>
                    <th class="col-date">RFQ Date</th>
                    <th class="col-supplier">Supplier</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $sl_no = 1;
                foreach ($records as $detail): ?>
                    <tr>
                        <td class="col-sl"><?php echo $sl_no++; ?></td>
                        <td><?php echo $detail->rfq_code; ?></td>
                        <td><?php echo $detail->rfq_date; ?></td>
                        <td><?php echo $detail->supplier_name; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>

</body>
</html>