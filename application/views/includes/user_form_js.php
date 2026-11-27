<script>
// Shared checks for the user forms: show every problem at once, DOB as dd-mm-yyyy
window.addEventListener('load', function () {
    var login = document.querySelector('input[name="user_login"]');
    if (!login) { return; }
    var form = login.form;
    var isEdit = !!form.elements.user_id;
    form.noValidate = true;

    var dob = form.elements.dob;
    $(dob).daterangepicker({
        singleDatePicker: true,
        showDropdowns: true,
        autoUpdateInput: false,
        minYear: 1930,
        maxYear: new Date().getFullYear(),
        maxDate: moment().subtract(1, 'day'),
        locale: { format: 'DD-MM-YYYY' }
    }).on('apply.daterangepicker', function (e, picker) {
        this.value = picker.startDate.format('DD-MM-YYYY');
    });

    function value(name) {
        var field = form.elements[name];
        return field ? field.value.trim() : '';
    }

    function problems() {
        var errors = {};
        if (!value('user_name')) { errors.user_name = 'Name is required.'; }

        var id = value('user_login');
        // An existing Login ID (e.g. "admin") may stay as it is
        if (!id) {
            errors.user_login = 'Login ID is required.';
        } else if (!(isEdit && id === login.defaultValue.trim()) && !/^[^\s@]+@[^\s@]+\.[A-Za-z]{2,}$/.test(id)) {
            errors.user_login = 'Enter a valid Email for Login ID.';
        }

        var passwordName = isEdit ? 'new_password' : 'user_password';
        if (form.elements[passwordName]) {
            var password = form.elements[passwordName].value;
            if (!password && !isEdit) {
                errors[passwordName] = 'Password is required.';
            } else if (password && !(password.length >= 8 && /[A-Za-z]/.test(password) && /[0-9]/.test(password))) {
                errors[passwordName] = 'Password must be at least 8 characters, with a letter and a number.';
            }
            if (isEdit && password !== form.elements.confirm_password.value) {
                errors.confirm_password = 'Password and Confirm Password do not match.';
            }
        }

        if (!form.querySelector('input[name="gender"]:checked')) { errors.gender = 'Gender is required.'; }

        var date = moment(value('dob'), 'DD-MM-YYYY', true);
        if (!value('dob')) {
            errors.dob = 'Date Of Birth is required.';
        } else if (!date.isValid()) {
            errors.dob = 'Enter Date Of Birth as dd-mm-yyyy.';
        } else if (!date.isBefore(moment(), 'day')) {
            errors.dob = 'Date Of Birth cannot be today or a future date.';
        }
        return errors;
    }

    function clearErrors() {
        $(form).find('.field-error').remove();
        $(form).find('.is-invalid').removeClass('is-invalid');
    }

    form.addEventListener('reset', clearErrors);
    form.addEventListener('submit', function (e) {
        clearErrors();
        var errors = problems(), first = null;
        Object.keys(errors).forEach(function (name) {
            var field = form.querySelector('[name="' + name + '"]');
            if (name !== 'gender') { field.classList.add('is-invalid'); }
            $('<small class="text-danger field-error d-block"></small>')
                .text(errors[name])
                .appendTo($(field).closest('.form-group').children('div').first());
            if (!first) { first = field; }
        });
        if (first) {
            e.preventDefault();
            // Focusing the date field would open the calendar over the messages
            if (first !== dob) {
                first.removeAttribute('readonly');
                first.focus();
            }
        }
    });
});
</script>
