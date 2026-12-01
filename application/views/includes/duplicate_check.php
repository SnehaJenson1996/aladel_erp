<?php // Expects $dup_form (form selector), $dup_type and, on edit pages, $dup_id ?>
<script>
// Runs after all scripts load, so it binds to the jQuery instance the page ends up using
window.addEventListener('load', function () {
    var $ = window.jQuery;
    var $form = $(<?= json_encode($dup_form) ?>);

    $form.on('submit', function (e) {
        if (e.isDefaultPrevented()) {
            return; // another validation already stopped the submit
        }
        e.preventDefault();

        var form = this;
        var data = $form.serializeArray();
        data.push({ name: 'record_id', value: <?= json_encode(isset($dup_id) ? (string) $dup_id : '') ?> });

        // native submit skips these handlers; the server checks again on save
        var send = function () { HTMLFormElement.prototype.submit.call(form); };

        $.post(<?= json_encode(base_url('index.php/Company/check_duplicates/' . $dup_type)) ?>, $.param(data), null, 'json')
            .done(function (res) {
                if (res.errors && res.errors.length) {
                    alert(res.errors.join('\n'));
                    $('#saveBtn').prop('disabled', false).text('Save');
                    return;
                }
                if (res.warnings && res.warnings.length && !confirm(res.warnings.join('\n') + '\nSave anyway?')) {
                    $('#saveBtn').prop('disabled', false).text('Save');
                    return;
                }
                send();
            })
            .fail(send);
    });
});
</script>
