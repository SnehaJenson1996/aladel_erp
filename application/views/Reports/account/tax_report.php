<div class="card">
  <div class="card-body">
    <form id="ledger_report_form" method="post" action="<?php echo base_url('index.php/Accounts/tax_report_details'); ?>">

      <div class="form-group row mb-4">
        <!-- From Date -->
        <label class="col-md-2 col-form-label text-end">From Date</label>
        <div class="col-md-3">
          <input type="date" class="form-control form-control-sm datepicker auto-trigger"
                 id="from_date" name="from_date"
                 value="<?php echo date('Y-m-d', strtotime($from_date)); ?>" required>
        </div>

        <!-- To Date -->
        <label class="col-md-2 col-form-label text-end">To Date</label>
        <div class="col-md-3">
          <input type="date" class="form-control form-control-sm datepicker auto-trigger"
                 id="to_date" name="to_date"
                 value="<?php echo date('Y-m-d', strtotime($to_date)); ?>" required>
        </div>
      </div>

      <div class="form-group row mb-4">
        <!-- Report Type -->
        <label class="col-md-2 col-form-label text-end">Report Type</label>
        <div class="col-md-3">
          <select name="report_type" id="report_type" class="form-control form-control-sm form-select form-select-sm w-100 auto-trigger" required>
            <option value="">Select Type</option>
            <option value="summary">Summary</option>
            <option value="detailed">Detailed</option>
          </select>
        </div>

        <!-- Action Buttons (Generate Button Removed) -->
        <div class="col-md-6">
          <button type="button" class="btn btn-primary btn-sm mb-3" onclick="printReport()">
            <i class="fa fa-print"></i> Print Report
          </button>

          <a href="#" id="export_report" class="btn btn-success btn-sm mb-3">
            <i class="fa fa-file-excel-o"></i> Export Excel
          </a>
        </div>
      </div>
    </form>

    <!-- Report Display Section -->
    <div id="report_result" class="mt-4"></div>
  </div>
</div>

<script>
$(document).ready(function() {

    // Helper function to fetch and display the report
    function fetchTaxReport() {
        var report_type = $('#report_type').val();
        var from_date   = $('#from_date').val();
        var to_date     = $('#to_date').val();

        // Only trigger request if report_type and dates are populated
        if (!report_type || !from_date || !to_date) {
            return;
        }

        var formData = $('#ledger_report_form').serialize();

        $('#report_result').html('<p class="text-center my-4"><i class="fa fa-spinner fa-spin"></i> Loading report...</p>');

        $.ajax({
            url: $('#ledger_report_form').attr('action'),
            type: 'POST',
            data: formData,
            success: function(response) {
                $('#report_result').html(response);
            },
            error: function() {
                $('#report_result').html('<p class="text-danger text-center my-4">Error fetching report.</p>');
            }
        });
    }

    // Trigger report load on dropdown change or date change
    $('.auto-trigger').on('change', function() {
        fetchTaxReport();
    });

    // Handle Excel Export
    $('#export_report').click(function(e) {
        e.preventDefault();

        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var report_type = $('#report_type').val();

        if (!report_type) {
            alert('Please select a report type');
            return false;
        }

        var url = "<?php echo base_url('index.php/Accounts/export_tax_report'); ?>";
        url += "?from_date=" + encodeURIComponent(from_date);
        url += "&to_date=" + encodeURIComponent(to_date);
        url += "&report_type=" + encodeURIComponent(report_type);

        window.location.href = url;
    });
});

function printReport() {
    var reportContent = document.getElementById('report_result').innerHTML;

    if (!reportContent.trim() || reportContent.includes('Loading report...')) {
        alert('Please generate a report first before printing.');
        return;
    }

    var printWindow = window.open('', '_blank', 'height=900,width=1200');
    if (!printWindow) {
        alert('Popup blocker active. Please allow popups for this site to print.');
        return;
    }

    printWindow.document.write('<!DOCTYPE html><html><head><title>VAT Report</title>');
    printWindow.document.write('<link rel="stylesheet" href="<?php echo base_url("assets/css/bootstrap.min.css"); ?>">');
    printWindow.document.write(`
        <style>
            body { font-family: Arial, sans-serif; margin: 20px; font-size: 12px; }
            table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
            th, td { padding: 6px; border: 1px solid #000; vertical-align: top; font-size: 12px; }
            th { text-align: center; background-color: #f8f9fa !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            td.text-end, th.text-end { text-align: right !important; }
            tr.fw-bold td { font-weight: bold; border-top: 2px solid #000; }
            .print-header, .print-footer { text-align: center; width: 100%; }
            .print-header img { width: 100%; max-height: 120px; margin-bottom: 10px; }
            .print-footer img { width: 100%; }
            @media print {
                @page { size: A4 portrait; margin: 15mm 10mm; }
                thead { display: table-header-group; }
                tfoot { display: table-footer-group; }
            }
        </style>
    `);
    printWindow.document.write('</head><body>');
    printWindow.document.write('<div class="print-header"><img src="<?php echo base_url("public/header/2.png"); ?>" alt="Header"></div>');
    printWindow.document.write(reportContent);
    printWindow.document.write('<div class="print-footer"><img src="<?php echo base_url("public/footer/2.png"); ?>" alt="Footer"></div>');
    printWindow.document.write('</body></html>');

    printWindow.document.close();

    setTimeout(function() {
        printWindow.focus();
        printWindow.print();
        printWindow.close();
    }, 500);
}
</script>