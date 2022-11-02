$(document).ready(function () {
    // Setup - add a text input to each footer cell
    $('#dataTable thead tr')
        // .clone(true)
        .addClass('filters')
        .appendTo('#dataTable thead');
        
    $('#dataTable').DataTable({
        
            language: {
                url: 'https://raw.githubusercontent.com/DataTables/Plugins/master/i18n/es-ES.json',
                "search": "Filtrar por: Serie / OC / Guía",
            },
            responsive: "true",
            dom: 'Bfrtilp',
            
            buttons:[
                {
                    extend: 'excelHtml5',
                    text: '<i class="fas fa-file-excel"></i>',
                    titleAttr: 'Exportar a Excel',
                    className: 'btn btn-success',
                    filename: 'registro_inventario',
                    autoFilter: true,
                    exportOptions: {
                        columns: [ 1,2,3,4,5,6,7,8,9,10,11]
                    }
                },
                {
                    extend: 'pdf',
                    text: '<i class="fas fa-file-pdf"></i>',
                    titleAttr: 'Exportar a PDF',
                    className: 'btn btn-danger',
                    filename: 'registro_inventario',
                    orientation:'landscape',
                    exportOptions: {
                            columns : [ 1,2,3,4,5,6,7,8,10,11]
                    },
                    pageSize: 'A4',
                },
                {
                    extend: 'print',
                    text: '<i class="fa fa-print"></i>',
                    titleAttr: 'Imprimir',
                    className: 'btn btn-primary',
                    exportOptions: {
                        columns: [ 1,2,3,4,5,6,7,8,9,10,11]
                    }
                },
            ],
        orderCellsTop: true,
        fixedHeader: true,
        initComplete: function () {
            this.api().columns([4,5,6,7,8]).every(function(i){
                var column = this,
                select = $('<select class="form-select form-select-sm" aria-label=".form-select-sm" style="width:200px; "><option value="">Seleccione</option></select>')
                .appendTo( $('#search'+i))
                .on( 'change', function(){
                  var val = $.fn.dataTable.util.escapeRegex($(this).val());
                  column.search( val ? '^'+val+'$' : '', true, false ).draw();
                });
                column.data().unique().sort().each( function ( d, j ) {
                 select.append('<option value="'+d+'">'+d+'</option>');
                });
               });
            // For each column
        },
    });
    $("#serie_equipo").keypress(function(event){
        event.preventDefault;
        if(event.which == 13){
            if($("#orden_compra").val()=='' && $("#guia_despacho").val()==''){
                alert("Debe indicar la orden de compra o la guia de despacho")
                return false;
            }
            
            let valor =  $serie_equipo, $orden_compra, $guia_despacho;
                
            if($(this).val()!=''){
                console.log("hola\n");
                $.ajax({
                type: 'POST', 
                url:  'getDatos.php',
                data: "valor=" + valor,
                success: function(response){
                    console.log(response)
                }
                });
                $(this).val(""); 
            }else{
                alert("Debe indicar un valor válido")
            }
            
            $(this).focus();
            return false;
        }
    })
    $(".oc_serie_btn").click(function(event){
        event.preventDefault;
        if(event.which == 13){
            if($("#orden_compra").val()=='' && $("#guia_despacho").val()==''){
                alert("Debe indicar la orden de compra o la guia de despacho")
                return false;
            }
            
            var valor ={
                prueba : 'valor del objeto'
            }
            if($(this).val()!=''){
                console.log("hola\n");
                $.ajax({
                type: 'POST', 
                url:  'getDatos.php',
                data: "valor=" + valor,
                success: function(response){
                    console.log(response)
                }
                });
                $(this).val(""); 
            }else{
                alert("Debe indicar un valor válido")
            }
            
            $(this).focus();
            return false;
        }
    })

});
