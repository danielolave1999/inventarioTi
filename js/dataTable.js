$(document).ready(function () {
    // Setup - add a text input to each footer cell
    $('#dataTable thead tr')
        // .clone(true)
        .addClass('filters')
        .appendTo('#dataTable thead');
    var table = $('#dataTable').DataTable({
            language: {
                url: 'https://raw.githubusercontent.com/DataTables/Plugins/master/i18n/es-ES.json'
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
                        columns: [ 0,1,2,3,4,5,6,7,8,9]
                    }
                },
                {
                    extend: 'pdf',
                    text: '<i class="fas fa-file-pdf"></i>',
                    titleAttr: 'Exportar a PDF',
                    className: 'btn btn-danger',
                    filename: 'registro_inventario',
                    exportOptions: {
                        modifier: {
                            columns: [ 0,1,2,3,4,5,6,7,8,9]
                        }
                    }
                },
                {
                    extend: 'print',
                    text: '<i class="fa fa-print"></i>',
                    titleAttr: 'Imprimir',
                    className: 'btn btn-primary',
                    exportOptions: {
                        columns: [ 0,1,2,3,4,5,6,7,8,9]
                    }
                },
            ],
            columnDefs: [
                { targets: [0, 1,2,3,4,5,6,7,8,9,10], visible: true},
                { targets: 0, visible: false }
            ],
        
        orderCellsTop: true,
        fixedHeader: true,
        initComplete: function () {
            var api = this.api();

            this.api().columns([0, 1]).every( function () {
                var column = this;
                var select = $('<select><option value=""></option></select>')
                    .appendTo( $(column.footer()).empty() )
                    .on( 'change', function () {
                        var val = $.fn.dataTable.util.escapeRegex(
                            $(this).val()
                        );
 
                        column
                            .search( val ? '^'+val+'$' : '', true, false )
                            .draw();
                    } );
 
                column.data().unique().sort().each( function ( d, j ) {
                    select.append( '<option value="'+d+'">'+d+'</option>' )
                } ) 
            }),
            // For each column
            api
                .columns([1,2,3])
                .eq(0)
                .each(function (colIdx) {
                    // Set the header cell to contain the input element
                    var cell = $('.filters th').eq(
                        $(api.column(colIdx).header()).index()
                    );
                    var title = $(cell).text();
                    if ($(api.column(colIdx).header()).index() >= 0 && $(api.column(colIdx).header()).index() <= 3) {
                        $(cell).html('<input type="text" style="::placeholder { color: black; opacity: 1px; }" placeholder="' + title + '"/>');
                   }
 
                    // On every keypress in this input
                    $(
                        'input',
                        $('.filters th').eq($(api.column(colIdx).header()).index())
                    )
                        .off('keyup change')
                        .on('change', function (e) {
                            // Get the search value
                            $(this).attr('title', $(this).val());
                            var regexr = '({search})'; //$(this).parents('th').find('select').val();
 
                            var cursorPosition = this.selectionStart;
                            // Search the column for that value
                            api
                                .column(colIdx)
                                .search(
                                    this.value != ''
                                        ? regexr.replace('{search}', '(((' + this.value + ')))')
                                        : '',
                                    this.value != '',
                                    this.value == ''
                                )
                                .draw();
                        })
                        .on('keyup', function (e) {
                            e.stopPropagation();
 
                            $(this).trigger('change');
                            $(this)
                                .focus()[0]
                                .setSelectionRange(cursorPosition, cursorPosition);
                        });
                });
        },
    });
});
