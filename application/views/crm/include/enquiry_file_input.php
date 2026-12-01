<?php // File picker for enquiry uploads. Limits follow the server's PHP settings; the server checks again.
$to_bytes = function ($v) {
    $units = array('K' => 1024, 'M' => 1048576, 'G' => 1073741824);
    return (int) $v * ($units[strtoupper(substr(trim($v), -1))] ?? 1);
};
$max_file  = min($to_bytes(ini_get('upload_max_filesize')), 10485760);
$max_total = $to_bytes(ini_get('post_max_size')) - 262144; // room for the other form fields
?>
<label>Upload Files</label>
<input type="file" name="enquiry_files[]" id="enquiry_files" class="form-control" multiple
       accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx">
<small class="text-muted">PDF, JPG, PNG, Word or Excel. Up to <?= round($max_file / 1048576, 1) ?> MB per file,
    <?= floor($max_total / 1048576) ?> MB in total.</small>
<script>
document.getElementById('enquiry_files').addEventListener('change', function () {
    var total = 0, message = '';
    Array.prototype.forEach.call(this.files, function (file) {
        total += file.size;
        if (!/\.(pdf|jpe?g|png|docx?|xlsx?)$/i.test(file.name)) {
            message = file.name + ': this file type is not allowed.';
        } else if (file.size > <?= $max_file ?>) {
            message = file.name + ': file is too large.';
        }
    });
    if (!message && total > <?= $max_total ?>) {
        message = 'The selected files are too large together. Upload them in smaller batches.';
    }
    if (message) {
        alert(message);
        this.value = '';
    }
});
</script>
