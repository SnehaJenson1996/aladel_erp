<?php // Expects $leave_form (element id) and $joined_field (name of the Joining Date From Last Leave input) ?>
<script>
(function () {
    var form = document.getElementById(<?= json_encode($leave_form) ?>);
    var field = function (name) { return form.querySelector('[name="' + name + '"]'); };
    var from = field('start_date'), to = field('end_date'), joined = field(<?= json_encode($joined_field) ?>);


    form.addEventListener('submit', function (e) {
        var errors = [];
        // Y-m-d strings compare correctly as text
        if (from.value && to.value && to.value < from.value) {
            errors.push('Leave To cannot be before Leave From.');
        }
        if (to.value && joined.value && joined.value < to.value) {
            errors.push('Joining Date From Last Leave cannot be before Leave To.');
        }
        var handedTo = field('replcement').value;
        if (handedTo && handedTo === field('employee_id').value) {
            errors.push('Charge Handed To cannot be the same Employee.');
        }
        if (errors.length) {
            e.preventDefault();
            alert(errors.join('\n'));
        }
    });
    from.required = to.required = true;
})();
</script>
