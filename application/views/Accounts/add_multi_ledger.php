<div class="x_panel">
  <div class="x_content">
    <form id="multi_ledger_form" method="post"  action="<?php echo base_url().'index.php/Accounts/save_multi_ledger'; ?>" >
      
      <!-- Hidden Branch ID if needed -->
      <!-- Top Form Controls: Branch Selection -->
      <div class="row mb-3">
        <div class="col-md-4">
          <label for="branch_id" class="form-label">Branch <span class="text-danger">*</span></label>
          <select name="branch_id" id="branch_id" class="form-control select2" required>
            <option value="">Select Branch</option>
            <?php foreach ($branch_list as $br) { ?>
              <option value="<?php echo $br->branch_id; ?>"
                <?php echo (!empty($branch_id) && $branch_id == $br->branch_id) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($br->branch_name); ?>
              </option>
            <?php } ?>
          </select>
        </div>
      </div>

      <table class="table table-bordered" id="ledger_table">
        <thead>
          <tr class="bg-primary text-white">
            <th width="5%">#</th>
            <th width="35%">Ledger Name <span class="text-danger">*</span></th>
            <th width="30%">Under (Group) <span class="text-danger">*</span></th>
            <th width="15%">Opening Balance</th>
            <th width="10%">Dr / Cr</th>
            <th width="5%">Action</th>
          </tr>
        </thead>
        <tbody id="ledger_rows">
          <tr>
            <td class="text-center row-no">1</td>
            <td>
              <input type="text" name="ledger_name[]" class="form-control ledger-name" required autocomplete="off">
            </td>
            <td>
              <select name="group_id[]" class="form-control group-select select2" required>
                <option value="">-- Select Group --</option>
                <?php foreach ($groups as $group): ?>
                  <option value="<?= $group->group_no; ?>"><?= htmlspecialchars($group->group_name); ?></option>
                <?php endforeach; ?>
              </select>
            </td>
            <td>
              <input type="number" step="0.01" name="opening_balance[]" class="form-control text-right" value="0.00">
            </td>
            <td>
              <select name="drcr_type[]" class="form-control">
                <option value="Dr">Dr</option>
                <option value="Cr">Cr</option>
              </select>
            </td>
            <td class="text-center">
              <button type="button" class="btn btn-danger btn-sm remove-row"><i class="fa fa-trash"></i></button>
            </td>
          </tr>
        </tbody>
      </table>

      <div class="row">
        <div class="col-md-6">
          <button type="button" id="add_row_btn" class="btn btn-info"><i class="fa fa-plus"></i> Add Row (Alt + A)</button>
        </div>
        <div class="col-md-6 text-right">
          <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Save All Ledgers (Alt + S)</button>
        </div>
      </div>
    </form>
  </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Ensure Select2 JS is included if not already loaded in your master layout -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {

    // Helper function to initialize Select2 on group dropdowns
    function initSelect2(element) {
        $(element).select2({
            placeholder: "-- Select Group --",
            allowClear: true,
            width: '100%'
        });
    }

    // Initialize Select2 on initial page load
    initSelect2('#branch_id');
    initSelect2('#ledger_rows .group-select');

    function addNewRow() {
        var rowCount = $('#ledger_rows tr').length + 1;

        // Destroy Select2 on the template row temporarily to copy clean HTML options
        $('#ledger_rows tr:first .group-select').select2('destroy');
        var groupOptions = $('#ledger_rows tr:first .group-select').html();
        initSelect2('#ledger_rows tr:first .group-select'); // Re-initialize first row Select2

        var newRow = `
            <tr>
                <td class="text-center row-no">${rowCount}</td>
                <td><input type="text" name="ledger_name[]" class="form-control ledger-name" required autocomplete="off"></td>
                <td>
                    <select name="group_id[]" class="form-control group-select select2" required>
                        ${groupOptions}
                    </select>
                </td>
                <td><input type="number" step="0.01" name="opening_balance[]" class="form-control text-right" value="0.00"></td>
                <td>
                    <select name="drcr_type[]" class="form-control">
                        <option value="Dr">Dr</option>
                        <option value="Cr">Cr</option>
                    </select>
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-danger btn-sm remove-row"><i class="fa fa-trash"></i></button>
                </td>
            </tr>
        `;

        var $addedRow = $(newRow).appendTo('#ledger_rows');
        
        // Initialize Select2 on the newly added row dropdown
        initSelect2($addedRow.find('.group-select'));

        $addedRow.find('.ledger-name').focus();
    }

    $('#add_row_btn').click(function() {
        addNewRow();
    });

    $(document).on('click', '.remove-row', function() {
        if ($('#ledger_rows tr').length > 1) {
            $(this).closest('tr').remove();
            updateRowNumbers();
        } else {
            alert('At least one row is required.');
        }
    });

    function updateRowNumbers() {
        $('#ledger_rows tr').each(function(index) {
            $(this).find('.row-no').text(index + 1);
        });
    }

    // Enter Key Navigation (supporting Select2 elements)
    $(document).on('keydown', '#multi_ledger_form input, #multi_ledger_form select', function(e) {
        if (e.which === 13) {
            e.preventDefault();
            var $canFocus = $('#multi_ledger_form input:visible:enabled, #multi_ledger_form select:visible:enabled');
            var index = $canFocus.index(this);

            if (index === $canFocus.length - 1) {
                addNewRow();
            } else if (index >= 0) {
                $canFocus.eq(index + 1).focus().select();
            }
        }
    });

    // Arrow Key Grid Navigation
    $(document).on('keydown', '#ledger_table input, #ledger_table select', function(e) {
        var $td = $(this).closest('td');
        var colIndex = $td.index();
        var $tr = $td.closest('tr');

        if (e.which === 38) { // Up
            e.preventDefault();
            $tr.prev('tr').find('td').eq(colIndex).find('input, select').focus().select();
        } else if (e.which === 40) { // Down
            e.preventDefault();
            $tr.next('tr').find('td').eq(colIndex).find('input, select').focus().select();
        }
    });

    // Hotkeys (Alt + A, Alt + S)
    $(document).keydown(function(e) {
        if (e.altKey && (e.key === 'a' || e.key === 'A')) {
            e.preventDefault();
            addNewRow();
        }
        if (e.altKey && (e.key === 's' || e.key === 'S')) {
            e.preventDefault();
            $('#multi_ledger_form').submit();
        }
    });
});
</script>