<?php
// Callout and Installation visits are printed as a Job Completion Report
$report_heading = in_array($survey['visit_type'] ?? '', array('Callout', 'Installation'), true) ? 'Job Completion Report' : 'Survey Report';
?>
<!DOCTYPE html>
<html>
<head>
    <title><?= $report_heading ?></title>
    <style>
        /* ===== General Styles ===== */
        body { 
            font-family: "Franklin Gothic Book", Arial, sans-serif; 
            font-size: 13px; 
            color: #333; 
            margin: 0; 
            padding: 20px; 
            background: #f9f9f9; 
        }
        h2, h4 { margin: 0; padding: 0; }
        h2 { font-size: 22px; }
        h4 { font-size: 16px; color: #555; margin-bottom: 10px; }

        /* ===== Tables ===== */
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; background: #fff; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; font-size: 13px; }
        th { background-color: #e4b83f; color: #fff; font-weight: bold; }
        tr:nth-child(even) { background-color: #f2f2f2; }

        /* ===== Section Titles ===== */
        .section-title { 
            font-weight: bold; 
            font-size: 14px; 
            color: black; 
            margin-top: 20px; 
            margin-bottom: 10px; 
            border-bottom: 1px solid black; 
            padding-bottom: 3px; 
            clear: both; /* Prevents floating element overlap */
            page-break-after: avoid;
        }

        /* ===== PDF-Safe Image Grid ===== */
        .survey-images {
            width: 100%;
            margin-bottom: 15px;
            clear: both;
            display: block;
        }

        /* Clearfix to ensure image container retains full height */
        .survey-images::after {
            content: "";
            display: table;
            clear: both;
        }

        .file-preview {
            float: left;
            width: 30%;
            margin-right: 3%;
            margin-bottom: 12px;
            text-align: center;
            box-sizing: border-box;
            page-break-inside: avoid;
        }

        /* Clear margin on every 3rd image per row */
        .file-preview:nth-child(3n) {
            margin-right: 0;
        }

        .file-preview img {
            width: 100%;
            max-width: 180px;
            height: auto;
            border: 1px solid #ccc;
            padding: 4px;
            border-radius: 4px;
            background: #fff;
        }

        /* ===== Page Setup & Headers/Footers ===== */
        @page {
            margin-top: 100px;
            margin-right: 20px;
            margin-bottom: 60px;
            margin-left: 20px;
        }

        .header {
            position: fixed;
            top: -80px;
            left: 0;
            right: 0;
            height: 70px;
            width: 100%;
        }

        .header-left {
            position: absolute;
            left: 0;
            top: -15px;
            width: 40%;
            text-align: left;
        }

        .header-left img {
            max-height: 100px;
            max-width: 100%;
            display: block;
        }

        .header-title {
            width: 100%;
            text-align: center;
            padding-top: 20px;
        }

        .header-title h2 {
            margin: 0;
            font-size: 22px;
        }

        .footer {
            position: fixed;
            bottom: -50px;
            left: 0;
            right: 0;
        }

        .footer img {
            width: 100%;
            max-height: 100px;
            object-fit: contain;
            display: block;
            margin: 0 auto;
        }

        /* ===== Print Overrides ===== */
        @media print {
            body { background: #fff; padding: 0; }
            table, tr, td { page-break-inside: avoid; }
            .file-preview { page-break-inside: avoid; }
        }
    </style>
</head>
<body>

<header class="header">
    <div class="header-left">
        <?php if (!empty($headerPath)): ?>
            <img src="<?= $headerPath ?>" alt="Company Header">
        <?php endif; ?>
    </div>

    <div class="header-title">
        <h2><?= $report_heading ?></h2>
    </div>
</header>

<table>
    <tr>
        <td style="width:50%; border:none;">
            <p><strong>Enquiry Date:</strong> <?= $enquiry_date ?></p>
            <p><strong>Project Name:</strong> <?= $project_name ?> (<?= $enquiry_category ?>)</p>
            <p><strong>Customer:</strong> <?= $customer_name ?> (<?= $contact_number ?>)</p> 
            <p><strong>Sales Person:</strong> <?= $survey['preparedby'] ?? '' ?></p>
        </td>
        <td style="width:50%; border:none;">
            <p><strong>Enquiry Code:</strong> <?= $enquiry_code ?></p>
            <p><strong>Location:</strong> <?= $project_location ?></p>
            <p><strong>Submitted On:</strong> <?= $survey['updated_on'] ?></p>
            <p><strong>Surveyor:</strong> <?= !empty($survey['surveyor']) ? $survey['surveyor'] : '' ?></p>
        </td>
    </tr>
</table>

<h4 class="section-title">Schedule Details</h4>
<table>
    <thead>
        <tr>
            <th>Scheduled Date</th>
            <th>Start Time</th>
            <th>End Time</th>
            <th>Hours</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><?= $survey['scheduled_date'] ?></td>
            <td><?= $survey['start_time'] ?></td>
            <td><?= $survey['end_time'] ?></td>
            <td><?= $survey['scheduled_hours'] ?></td>
        </tr>
    </tbody>
</table>

<h4 class="section-title">Actual Survey</h4>
<table>
    <thead>
        <tr>
            <th>Date</th>
            <th>Start Time</th>
            <th>End Time</th>
            <th>Hours</th>
            <th>Visit Type</th>
            <th>Payment</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><?= $survey['actual_date'] ?></td>
            <td><?= $survey['actual_start_time'] ?></td>
            <td><?= $survey['actual_end_time'] ?></td>
            <td><?= $survey['actual_hours'] ?></td>
            <td><?= htmlspecialchars((string)($survey['visit_type'] ?? '')) ?></td>
            <td><?= htmlspecialchars((string)($survey['payment_status'] ?? '')) ?></td>
        </tr>
    </tbody>
</table>

<h4 class="section-title">Comments</h4>
<p><?= nl2br(htmlspecialchars((string)($survey["survey_comments"] ?? ""))) ?></p>

<h4 class="section-title">Materials</h4>
<p><?= nl2br(htmlspecialchars((string)($survey["material_details"] ?? ""))) ?></p>

<?php
$image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
$image_files = [];

if (!empty($survey_files)) {
    foreach ($survey_files as $file) {
        $ext = strtolower(pathinfo($file->file_name, PATHINFO_EXTENSION));
        if (in_array($ext, $image_extensions)) {
            $image_files[] = $file;
        }
    }
}
?>

<?php if (!empty($image_files)): ?>
    <h4 class="section-title">Site Survey Pictures</h4>
    <div class="survey-images">
        <?php foreach ($image_files as $file): ?>
            <?php
                $local = FCPATH . "public/survey_files/" . $file->file_name;
                if (is_file($local) && filesize($local) < 3145728) {
                    $mime = (strtolower(pathinfo($local, PATHINFO_EXTENSION)) === "jpg") ? "jpeg" : strtolower(pathinfo($local, PATHINFO_EXTENSION));
                    $file_url = "data:image/" . $mime . ";base64," . base64_encode(file_get_contents($local));
                } else {
                    $file_url = base_url("public/survey_files/" . $file->file_name);
                }
            ?>
            <div class="file-preview">
                <img src="<?= $file_url ?>" alt="Site Survey Picture">
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div style="clear:both; page-break-inside:avoid; margin-top:25px;">
    <table style="width:100%; border-collapse:collapse;">
        <tr>
            <td style="width:50%; border:1px solid #000; height:90px; vertical-align:top; padding:6px; font-size:12px;">
                <strong>Customer Name:</strong>
                <br><br><br>
                <strong>Date:</strong>
            </td>
            <td style="width:50%; border:1px solid #000; height:90px; vertical-align:top; padding:6px; font-size:12px;">
                <strong>Customer Signature &amp; Stamp:</strong>
            </td>
        </tr>
    </table>
</div>

<div class="footer">
    <?php if (!empty($footerPath)): ?>
        <img src="<?= $footerPath ?>" alt="Company Footer">
    <?php endif; ?>
</div>

</body>
</html>