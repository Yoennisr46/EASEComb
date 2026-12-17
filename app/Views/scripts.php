<!-- jQuery -->
<script src="<?php echo base_url('misc/dist/plugins/jquery/jquery.min.js')?>"></script>
<!-- Bootstrap 4 -->
<script src="<?php echo base_url('misc/dist/plugins/bootstrap/js/bootstrap.bundle.min.js')?>"></script>
<script src="<?php echo base_url('misc/dist/plugins/bootstrap/js/bootstrap.min.js')?>"></script>
<script src="<?php echo base_url('misc/dist/plugins/bootstrap/js/bootstrap.bundle.js')?>"></script>
<?php echo $scripts_data_tables?>
<!-- AdminLTE App -->
<script src="<?php echo base_url('misc/dist/js/adminlte.min.js')?>"></script>
<!-- SweetAlert2 -->
<script src="<?php echo base_url('misc/dist/plugins/sweetalert2/sweetalert2.min.js')?>"></script>
<!-- AdminLTE for demo purposes -->
<script src="<?php echo base_url('misc/dist/js/demo.js')?>"></script>

<script src="<?php echo base_url('misc/dist/js/demo.js')?>"></script>
<?php echo $scripts_data_tables_function?>

<?php if(session('mensaje')): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: '¡Acción realizada!',
            text: '<?= session('mensaje') ?>',
            showConfirmButton: false,
            timer: 2000
        });
    </script>
<?php endif; ?>

