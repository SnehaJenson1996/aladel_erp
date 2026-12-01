<?php // Requires the two dates and calculates the read-only notice period on all resignation forms ?>
<script>
window.addEventListener('load', function () {
    var $ = window.jQuery;
    var $form = $('#main');
    var $from = $form.find('[name="resignation_date"]');
    var $to = $form.find('[name="last_working_date"]');
    var $days = $form.find('[name="notice_days"]');

    // accepts yyyy-mm-dd (date inputs) and dd-mm-yyyy (datepicker)
    var parse = function (value) {
        var p = (value || '').split('-');
        if (p.length !== 3) {
            return null;
        }
        return p[0].length === 4 ? Date.UTC(p[0], p[1] - 1, p[2]) : Date.UTC(p[2], p[1] - 1, p[0]);
    };
    var calculate = function () {
        var from = parse($from.val()), to = parse($to.val());
        $days.val(from !== null && to !== null && to >= from ? (to - from) / 86400000 : '');
    };

    $from.add($to).prop('required', true).on('input change dp.change', calculate).on('blur', calculate);
    $days.prop('readonly', true).prop('required', false);
    calculate();
});
</script>
