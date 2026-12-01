<?php
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=monthly_salary_" . date('M_Y', strtotime($from)) . ".xls");
header("Pragma: no-cache");
header("Expires: 0");
?>
<html>
<head><meta charset="utf-8"></head>
<body>
    <?php $this->load->view('hr/print/monthly_salary_table'); ?>
</body>
</html>
