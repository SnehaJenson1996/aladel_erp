<?php // Marks mandatory fields on the add/edit employee form. Expects $rules_form, $has_labor, $has_eid ?>
<script>
window.addEventListener('load', function () {
    var $ = window.jQuery;
    var $form = $(<?= json_encode($rules_form) ?>);
    var field = function (name) { return $form.find('[name="' + name + '"]'); };

    var mark = function (name, on) {
        var $input = field(name).prop('required', on);
        var $label = $input.parent().prev('label');
        $label.find('.text-danger, .required, .req-mark').remove();
        if (on) {
            $label.append(' <span class="text-danger req-mark">*</span>');
        }
    };

    var names = ['employee_name', 'branch_id', 'mobile', 'gender', 'birth_date', 'nationality', 'joining_date',
        'designation_id', 'uid_number', 'passport_name', 'passport_number', 'passport_issue_date',
        'passport_expiry_date', 'passport_issue_place', 'work_permit_no', 'personal_id_no', 'labor_issue_date',
        'labor_expiry_date', 'eid_number', 'eid_issue_date', 'eid_expiry_date', 'salary_mode'];
    $.each(names, function (i, name) { mark(name, true); });

    // an upload already on file satisfies the requirement
    mark('labor_card_image', <?= empty($has_labor) ? 'true' : 'false' ?>);
    mark('eid_image', <?= empty($has_eid) ? 'true' : 'false' ?>);

    var cardRule = function () { mark('card_number', field('salary_mode').val() === 'Card'); };
    field('salary_mode').on('change', cardRule);
    cardRule();

    field('birth_date').add(field('joining_date')).attr('max', <?= json_encode(date('Y-m-d')) ?>);
    field('mobile').attr('placeholder', '05XXXXXXXX or +9715XXXXXXXX');
    field('eid_number').attr('placeholder', '784-YYYY-NNNNNNN-N');
});
</script>
