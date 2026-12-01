<?php
// Success / error toast and confirmation for the PPM visit screens
$ok  = $this->session->flashdata('success');
$err = $this->session->flashdata('error');
if ($ok)  echo '<div class="alert alert-success no-print ppm-flash">' . htmlspecialchars($ok) . '</div>';
if ($err) echo '<div class="alert alert-danger no-print ppm-flash">' . htmlspecialchars($err) . '</div>';
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// same browser confirmation box as the other pages (OK / Cancel)
function ppmConfirm(text, yesLabel, onYes) {
  if (confirm(text)) onYes();
}
(function () {
  var ok = <?php echo json_encode((string)$ok, JSON_HEX_TAG); ?>, err = <?php echo json_encode((string)$err, JSON_HEX_TAG); ?>;
  if (!window.Swal || (!ok && !err)) return;
  [].forEach.call(document.querySelectorAll('.ppm-flash'), function (el) { el.style.display = 'none'; });
  if (err) Swal.fire({ icon: 'error', title: err });
  else Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: ok, showConfirmButton: false, timer: 3500, timerProgressBar: true });
})();
</script>
