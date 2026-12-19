<!-- jQuery -->
<script src="<?= base_url('plugins/jquery/jquery.min.js') ?>"></script>
<!-- Bootstrap 4 -->
<script src="<?= base_url('plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<?= $scripts_data_tables ?>
<!-- AdminLTE -->
<script src="<?= base_url('dist/js/adminlte.min.js') ?>"></script>
<!-- SweetAlert2 -->
<script src="<?= base_url('plugins/sweetalert2/sweetalert2.min.js') ?>"></script>
<?= $scripts_data_tables_function ?>
<?php if (session('mensaje')): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
  if (window.Swal) Swal.fire({icon:'success',title:'¡Acción realizada!',text:<?= json_encode(session('mensaje')) ?>,showConfirmButton:false,timer:2000});
});
</script>
<?php endif; ?>
