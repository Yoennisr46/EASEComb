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
            columns: ':not(.no-export)',
          }
        },
        {
          extend: 'csvHtml5',
          exportOptions: {
            columns: ':not(.no-export)',
          }
        },
        {
          extend: 'excelHtml5',
          exportOptions: {
            columns: ':not(.no-export)',
          }
        },
        {
          extend: 'pdfHtml5',
          exportOptions: {
            columns: ':not(.no-export)',
          }
        },
        {
          extend: 'print',
          text: 'Imprimir',
          exportOptions: {
            columns: ':not(.no-export)',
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
    // Dashboard: mantener tablas resumidas con diseño responsive uniforme.
    [
      '#dashboardMovimientos',
      '#dashboardViajes',
      '#dashboardPrecios'
    ].forEach(function (selector) {
      if ($(selector).length && !$.fn.DataTable.isDataTable(selector)) {
        $(selector).DataTable({
          responsive: true,
          lengthChange: false,
          searching: false,
          paging: false,
          ordering: false,
          info: false,
          autoWidth: false,
          dom: 't'
        });
      }
    });
  });
</script>