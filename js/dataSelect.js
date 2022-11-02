$(document).ready(function(){
    $('#dataTable').DataTable({
     initComplete: function(){
      this.api().columns([4,5,6]).every(function(i){
       var column = this,
       select = $('<select style="width:200px"><option value=""></option></select>')
       .appendTo( $('#search'+i))
       .on( 'change', function(){
         var val = $.fn.dataTable.util.escapeRegex($(this).val());
         column.search( val ? '^'+val+'$' : '', true, false ).draw();
       });
       column.data().unique().sort().each( function ( d, j ) {
        select.append('<option value="'+d+'">'+d+'</option>');
       });
      });
     }
    });
   });