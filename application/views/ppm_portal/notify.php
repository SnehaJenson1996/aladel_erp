<?php
// Success / error toast and confirm dialog for the PPM visit screens
$ok  = $this->session->flashdata('success');
$err = $this->session->flashdata('error');
if ($ok)  echo '<div class="alert alert-success no-print ppm-flash">' . htmlspecialchars($ok) . '</div>';
if ($err) echo '<div class="alert alert-danger no-print ppm-flash">' . htmlspecialchars($err) . '</div>';
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// if the library cannot be loaded, the plain message and the browser's confirm box are used
function ppmConfirm(text, yesLabel, onYes) {
  if (!window.Swal) { if (confirm(text)) onYes(); return; }
  Swal.fire({ title: text, icon: 'question', showCancelButton: true, confirmButtonText: yesLabel, cancelButtonText: 'Cancel' })
    .then(function (r) { if (r.isConfirmed) onYes(); });
}
(function () {
  var ok = <?php echo json_encode((string)$ok, JSON_HEX_TAG); ?>, err = <?php echo json_encode((string)$err, JSON_HEX_TAG); ?>;
  if (!window.Swal || (!ok && !err)) return;
  [].forEach.call(document.querySelectorAll('.ppm-flash'), function (el) { el.style.display = 'none'; });
  if (err) Swal.fire({ icon: 'error', title: err });
  else Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: ok, showConfirmButton: false, timer: 3500, timerProgressBar: true });
})();
</script>
