<html>
<head>
    <title>Monthly Salary Record</title>
    <style>
        @page { size: A4 landscape; margin: 8mm; }
        body { font-family: Arial, sans-serif; font-size: 11px; }
    </style>
</head>
<body>
    <?php $this->load->view('hr/print/monthly_salary_table'); ?>
    <script>
        window.onload = function () { window.print(); };
    </script>
</body>
</html>
