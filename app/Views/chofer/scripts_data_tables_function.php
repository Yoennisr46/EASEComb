<script>
$(function () {
  $("#example1").DataTable({
    responsive: true,
    lengthChange: false,
    autoWidth: false,
    language: {
      emptyTable:    "No se encontraron choferes registrados.",
      info:          "Mostrando _START_ a _END_ de _TOTAL_ choferes",
      infoEmpty:     "Mostrando 0 a 0 de 0 choferes",
      infoFiltered:  "(Filtrado de un total de _MAX_ choferes)",
      lengthMenu:    "Mostrar _MENU_ choferes",
      loadingRecords:"Cargando datos...",
      processing:    "Procesando datos...",
      search:        "Buscar:",
      zeroRecords:   "No se encontraron choferes que coincidan con la búsqueda",
      paginate: {
        first:    "Primero",
        last:     "Último",
        previous: "<i class='fa fa-arrow-left'></i>",
        next:     "<i class='fa fa-arrow-right'></i>"
      }
    },
    dom: 'Bfrtip',
    buttons: [
      { extend: 'copy',      text: 'Copiar',   exportOptions: { columns: [0,1,2,3,4] } },
      { extend: 'csvHtml5',  text: 'CSV',      exportOptions: { columns: [0,1,2,3,4] } },
      { extend: 'excelHtml5',text: 'Excel',    exportOptions: { columns: [0,1,2,3,4] } },
      { extend: 'pdfHtml5',  text: 'PDF',      exportOptions: { columns: [0,1,2,3,4] } },
      { extend: 'print',     text: 'Imprimir', exportOptions: { columns: [0,1,2,3,4] } },
      { extend: 'colvis',    text: 'Columnas visibles' }
    ]
  }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
});
</script>