<script>
  $(function () {
    $("#example1").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      language:{
        "decimal": "",
        "emptyTable": "No hemos encontrado información para mostrar.",
        "info": "Mostrando _START_ a _END_ de _TOTAL_ elementos",
        "infoEmpty": "Mostrando 0 a 0 de 0 elementos",
        "infoFiltered": "(Filtrado de un total de _MAX_ elementos)",
        "infoPostFix": "",
        "thousands": ",",
        "lengthMenu": "Mostrar _MENU_ elementos",
        "loadingRecords": "Cargando datos...",
        "processing": "Procesando datos...",
        "search": "Buscar:",
        "zeroRecords": "No hemos encontrado resultados",
        "paginate":{
          "first": "Primero",
          "last": "Último",
          "previous": "<?="<i class='fa fa-arrow-left'></i>"?>",
          "next": "<?="<i class='fa fa-arrow-right'></i>"?>",
        }
      },
      dom: 'Bfrtip',
      buttons: [
        {
          extend: 'copy',
          text: 'Copiar',
          exportOptions: {
            columns: [0,1,2,3,4,5,6,7,8,9],
          }
        },
        {
          extend: 'csvHtml5',
          exportOptions: {
            columns: [0,1,2,3,4,5,6,7,8,9],
          }
        },
        {
          extend: 'excelHtml5',
          exportOptions: {
            columns: [0,1,2,3,4,5,6,7,8,9],
          }
        },
        {
          extend: 'pdfHtml5',
          exportOptions: {
            columns: [0,1,2,3,4,5,6,7,8,9],
          }
        },
        {
          extend: 'print',
          text: 'Imprimir',
          exportOptions: {
            columns: [0,1,2,3,4,5,6,7,8,9],
          }
        },
        {
          extend: 'colvis',
          text: 'Columnas visibles',
        },
      ],
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  });
</script>