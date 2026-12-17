<script>
$(function () {
  $("#example1").DataTable({
    responsive: true,
    lengthChange: false,
    autoWidth: false,
    language: {
      emptyTable:    "No se encontraron vehículos registrados.",
      info:          "Mostrando _START_ a _END_ de _TOTAL_ vehículos",
      infoEmpty:     "Mostrando 0 a 0 de 0 vehículos",
      infoFiltered:  "(Filtrado de un total de _MAX_ vehículos)",
      lengthMenu:    "Mostrar _MENU_ vehículos",
      loadingRecords:"Cargando datos...",
      processing:    "Procesando datos...",
      search:        "Buscar:",
      zeroRecords:   "No se encontraron vehículos que coincidan con la búsqueda",
      paginate: {
        first:    "Primero",
        last:     "Último",
        previous: "<i class='fa fa-arrow-left'></i>",
        next:     "<i class='fa fa-arrow-right'></i>"
      }
    },
    dom: 'Bfrtip',
    buttons: [
      { extend: 'copy',      text: 'Copiar',   exportOptions: { columns: [0,1,2,3,4,5,6,7,8,9,10] } },
      { extend: 'csvHtml5',  text: 'CSV',      exportOptions: { columns: [0,1,2,3,4,5,6,7,8,9,10] } },
      { extend: 'excelHtml5',text: 'Excel',    exportOptions: { columns: [0,1,2,3,4,5,6,7,8,9,10] } },
      { extend: 'pdfHtml5',  text: 'PDF',      exportOptions: { columns: [0,1,2,3,4,5,6,7,8,9,10] } },
      { extend: 'print',     text: 'Imprimir', exportOptions: { columns: [0,1,2,3,4,5,6,7,8,9,10] } },
      { extend: 'colvis',    text: 'Columnas visibles' }
    ]
  }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
});
</script>