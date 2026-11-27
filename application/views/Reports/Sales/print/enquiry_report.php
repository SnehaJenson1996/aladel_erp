<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Enquiry Report</title>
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

        /* Header layout to align logo and heading side-by-side */
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .header-img {
            max-width: 320px; /* Increased width */
            height: 110px;    /* Increased height for better visibility */
            object-fit: contain;
        }

        .main-heading {
            font-size: 22px;
            font-weight: bold;
            color: #333;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0;
            text-align: right;
        }

        .report-subtitle {
            margin: 6px 0;
            font-weight: bold;
            font-size: 13px;
            text-align: left;
            color: #444;
        }

        .separator {
            height: 3px;
            background-color: #525453;
            margin-bottom: 12px;
        }

        .content {
            margin-top: 5px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            font-size: 12px;
        }

        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }

        thead tr {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        thead th {
            text-align: center;
            padding: 8px;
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
                display: table-header-group; /* Repeats table header on new pages */
            }
        }
    </style>
</head>

<body>

    <!-- Header Section (Logo Left, Heading Right) -->
    <div class="header-container">
        <img src="<?= $headerPath ?>" alt="Company Logo" class="header-img">
        <h1 class="main-heading">Enquiry Report</h1>
    </div>

    <div class="content">

        <!-- Report Date Range Subtitle -->
        <div class="report-subtitle">
            Date: From <?= isset($from_date) ? $from_date : '' ?> 
            to <?= isset($to_date) ? $to_date : '' ?>
        </div>

        <!-- Separator Line -->
        <div class="separator"></div>

        <!-- Enquiry Table -->
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">Sl. No</th>
                    <th style="width: 15%;">Enquiry Code</th>
                    <th style="width: 10%;">Date</th>
                    <th style="width: 25%;">Customer</th>
                    <th style="width: 25%;">Project</th>
                    <th style="width: 20%;">Created By</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($records)): ?>
                    <?php $i = 1; foreach ($records as $row): ?>
                    <tr>
                        <td style="text-align: center;"><?= $i++ ?></td>
                        <td><?= $row->enquiry_code ?></td>
                        <td><?= $row->enquiry_date ?></td>
                        <td><?= $row->customer_name ?></td>
                        <td><?= $row->project_name ?></td>
                        <td><?= $row->created ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 12px;">No records found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

    </div>

    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>