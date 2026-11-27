<!-- Product lookup, opened by the search icon on a product row -->
<div class="modal fade" id="productLookupModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Search Product</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body">
        <input type="search" id="productLookupSearch" class="form-control" placeholder="Search by code, name, brand or description" autocomplete="off">
        <div style="max-height:55vh; overflow:auto; margin-top:10px;">
          <table class="table table-bordered table-hover">
            <thead>
              <tr><th>Product Code</th><th>Product Name</th><th>Brand</th><th>Description</th><th></th></tr>
            </thead>
            <tbody id="productLookupBody">
              <?php foreach ($active_items as $item): ?>
                <tr data-id="<?= $item->item_id ?>">
                  <td><?= html_escape($item->item_code) ?></td>
                  <td><?= html_escape($item->item_name) ?></td>
                  <td><?= html_escape($item->brand_name) ?></td>
                  <td><?= html_escape(strip_tags((string) $item->item_description)) ?></td>
                  <td><button type="button" class="btn btn-sm btn-primary">Select</button></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
          <p id="productLookupEmpty" class="text-center" style="display:none;">No matching product.</p>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
// Bound on load so it uses the same jQuery as select2 and the modal
window.addEventListener('load', function () {
    var modal = $('#productLookupModal'), search = $('#productLookupSearch');
    var targetRow = null;

    function filter() {
        var words = search.val().toLowerCase().split(/\s+/).filter(Boolean);
        var found = 0;
        $('#productLookupBody tr').each(function () {
            var text = $(this).text().toLowerCase();
            var match = words.every(function (w) { return text.indexOf(w) > -1; });
            this.style.display = match ? '' : 'none';
            if (match) { found++; }
        });
        $('#productLookupEmpty').toggle(found === 0);
    }

    $(document).on('click', '.itemSearch', function (e) {
        e.preventDefault();
        targetRow = $(this).closest('tr');
        // Include products added with "+ Add New Product" since the page loaded
        targetRow.find('select[name="item[]"] option').each(function () {
            if (this.value && this.value !== 'new' && !$('#productLookupBody tr[data-id="' + this.value + '"]').length) {
                $('<tr>').attr('data-id', this.value)
                    .append($('<td>'), $('<td>').text(this.text), $('<td>'), $('<td>'),
                        $('<td><button type="button" class="btn btn-sm btn-primary">Select</button></td>'))
                    .appendTo('#productLookupBody');
            }
        });
        search.val('');
        filter();
        modal.modal('show');
    });

    modal.on('shown.bs.modal', function () { search.trigger('focus'); });
    search.on('input search', filter);

    $('#productLookupBody').on('click', 'tr', function () {
        var id = String($(this).data('id'));
        var select = targetRow.find('select[name="item[]"]');
        if (!select.find('option[value="' + id + '"]').length) {
            select.append(new Option($(this).children().eq(1).text(), id));
        }
        // "change" fills Brand, Description and Unit for the row
        select.val(id).trigger('change');
        modal.modal('hide');
    });
});
</script>
