<div class="card">
  <div class="card-body">
<form id="ledger_report_form" method="post" action="<?php echo base_url('index.php/Accounts/tax_report_details'); ?>">

      <div class="form-group row mb-4">
        <!-- From Date -->
        <label class="col-md-2 col-form-label text-end">From Date</label>
        <div class="col-md-3">
          <div class="input-group">
            <input type="date" class="form-control form-control-sm datepicker"
                   id="from_date" name="from_date"
                   value="<?php echo date('d-M-Y', strtotime($from_date)); ?>" required>
            <span class="input-group-text"><i class="fa fa-calendar"></i></span>
          </div>
        </div>

        <!-- To Date -->
        <label class="col-md-2 col-form-label text-end">To Date</label>
        <div class="col-md-3">
          <div class="input-group">
            <input type="date" class="form-control form-control-sm datepicker"
                   id="to_date" name="to_date"
                   value="<?php echo date('d-M-Y', strtotime($to_date)); ?>" required>
            <span class="input-group-text"><i class="fa fa-calendar"></i></span>
          </div>
        </div>
      </div>

      <div class="form-group row mb-4">
        <!-- Report Type -->
        <label class="col-md-2 col-form-label text-end">Report Type</label>
        <div class="col-md-3">
          <select name="report_type" id="report_type" class="form-select form-select-sm" required>
            <option value="">Select Type</option>
            <option value="summary">Summary</option>
            <option value="detailed">Detailed</option>
          </select>
        </div>

        <!-- Submit Button -->
        <div class="col-md-3">
          <button type="submit" id="generate_report" class="btn btn-success btn-sm">
            <i class="fa fa-search"></i> Generate Report
          </button>
        </div>
      </div>
    </form>
<button type="button" class="btn btn-primary btn-sm mb-3" onclick="printReport()">
    <i class="fa fa-print"></i> Print Report
</button>

<a href="#" id="export_report" class="btn btn-success btn-sm mb-3">
    <i class="fa fa-file-excel-o"></i> Export Excel
</a>
    <!-- Report Display Section -->
    <div id="report_result" class="mt-4"></div>
  </div>
</div>

<script>
$(document).ready(function() {
    $('#ledger_report_form').on('submit', function(e) {
        e.preventDefault(); // Prevent page reload

        var formData = $(this).serialize(); // Convert form data to string

        // Show a loading message
        $('#report_result').html('<p class="text-center">Loading report...</p>');

        $.ajax({
            url: $(this).attr('action'), // form action
            type: 'POST',
            data: formData,
            success: function(response) {
                // Replace the report container with returned HTML
                $('#report_result').html(response);
            },
            error: function() {
                $('#report_result').html('<p class="text-danger text-center">Error fetching report.</p>');
            }
        });
    });
});

function printReport() {
  var reportContent = document.getElementById('report_result').innerHTML;

  var printWindow = window.open('', '_blank', 'height=900,width=1200');
  printWindow.document.write('<html><head><title>VAT Report</title>');

  printWindow.document.write(`
<style>
    body{
        font-family: Arial, sans-serif;
        margin:20px;
        font-size:12px;
    }

    table{
        width:100%;
        border-collapse:collapse;
    }

    th,td{
        border:1px solid #000;
        padding:5px;
        font-size:12px;
    }

    th{
        background:#f2f2f2;
        text-align:center;
    }

    .text-right,
    .text-end,
    .numeric,
    .amount{
        text-align:right !important;
    }

    .total-row td{
        font-weight:bold;
    }

    thead{
        display:table-header-group;
    }

    @media print{
        body{
            margin:10mm;
        }

        thead{
            display:table-header-group;
        }

        tfoot{
            display:table-footer-group;
        }
    }
</style>
`);
  printWindow.document.write('</head><body>');

  

  // REPORT CONTENT
  printWindow.document.write(reportContent);

 
  printWindow.document.write('</body></html>');
  printWindow.document.close();
  printWindow.focus();
}
$('#export_report').click(function(e){

    e.preventDefault();

    if($('#report_result table').length == 0){
        alert('Please generate the report first.');
        return;
    }

    var from_date   = $('#from_date').val();
    var to_date     = $('#to_date').val();
    var report_type = $('#report_type option:selected').text();

    var html = `
    <html xmlns:o="urn:schemas-microsoft-com:office:office"
          xmlns:x="urn:schemas-microsoft-com:office:excel">
    <head>
        <meta charset="UTF-8">
    </head>

    <body>

        <h2 style="text-align:center;">VAT Report</h2>

        <table style="margin-bottom:20px;">
            <tr>
                <td><b>From Date</b></td>
                <td>${from_date}</td>
            </tr>
            <tr>
                <td><b>To Date</b></td>
                <td>${to_date}</td>
            </tr>
            <tr>
                <td><b>Report Type</b></td>
                <td>${report_type}</td>
            </tr>
        </table>
    `;

   var report = $('#report_result').clone();

report.find('table').attr('border','1');

report.find('table').css({
    'border-collapse':'collapse',
    'width':'100%'
});

report.find('th,td').css({
    'border':'1px solid #000',
    'padding':'5px'
});

html += report.html();

    html += `
    </body>
    </html>`;

    var blob = new Blob([html], {
        type:'application/vnd.ms-excel'
    });

    var link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = 'VAT_Report.xls';
    link.click();

});
</script>
