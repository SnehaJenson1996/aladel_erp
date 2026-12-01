<?php // Checks corporate file uploads as they are picked; the server checks again ?>
<script>
(function () {
    var form = document.getElementById('main');
    var problem = function (file) {
        if (!/\.(jpe?g|png|doc|pdf)$/i.test(file.name)) {
            return file.name + ': only jpeg, jpg, png, doc and pdf files are allowed.';
        }
        return file.size >= 15728640 ? file.name + ': file must be under 15 MB.' : '';
    };

    form.addEventListener('change', function (e) {
        if (e.target.type !== 'file' || !e.target.files.length) {
            return;
        }
        var message = problem(e.target.files[0]);
        if (message) {
            alert(message);
            e.target.value = ''; // clear only the bad file; the rest of the form stays filled
        }
    });
})();
</script>
