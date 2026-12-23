<footer class="footer"> © 2025 <a href="<?php echo site_url('admin/dashboard'); ?>"> Eco Rider</a> </footer>
</div>
</div>

<script src="<?php echo base_url(); ?>assets/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap tether Core JavaScript -->
<script src="<?php echo base_url(); ?>assets/plugins/bootstrap/js/popper.min.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/bootstrap/js/bootstrap.min.js"></script>
<!-- slimscrollbar scrollbar JavaScript -->
<script src="<?php echo base_url(); ?>assets/js/jquery.slimscroll.js"></script>
<!--Wave Effects -->
<script src="<?php echo base_url(); ?>assets/js/waves.js"></script>
<!--Menu sidebar -->
<script src="<?php echo base_url(); ?>assets/js/sidebarmenu.js"></script>
<!--stickey kit -->
<script src="<?php echo base_url(); ?>assets/plugins/sticky-kit-master/dist/sticky-kit.min.js"></script>
<!--Custom JavaScript -->
<script src="<?php echo base_url(); ?>assets/js/custom.min.js"></script>

<script src="<?php echo base_url(); ?>assets/plugins/sparkline/jquery.sparkline.min.js"></script>
<!--morris JavaScript -->
<script src="<?php echo base_url(); ?>assets/plugins/raphael/raphael-min.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/morrisjs/morris.min.js"></script>
<!-- Chart JS -->

<script src="<?php echo base_url(); ?>assets/js/dashboard1.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/datatables/jquery.dataTables.min.js"></script>
<!-- start - This is for export functionality only -->
<script src="https://cdn.datatables.net/buttons/1.2.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.2.2/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/2.5.0/jszip.min.js"></script>
<!-- <script src="https://cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/pdfmake.min.js"></script>
<script src="https://cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/vfs_fonts.js"></script> -->
<script src="https://cdn.datatables.net/buttons/1.2.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.2.2/js/buttons.print.min.js"></script>

<script src="<?php echo base_url(); ?>assets/plugins/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>


<!-- Date range Plugin JavaScript -->
<script src="<?php echo base_url(); ?>assets/plugins/timepicker/bootstrap-timepicker.min.js"></script>

<script src="<?php echo base_url(); ?>assets/plugins/bootstrap-daterangepicker/daterangepicker.js"></script>

<style>
    .dataTables_wrapper {
        overflow-x: auto !important;
           }

    #point_booking_wrapper .dataTables_scroll {
        overflow-x: auto !important;
          }
</style>
<script>
    $(document).ready(function() {
        $('body').removeClass("mini-sidebar");
    });


    $('#example23').DataTable({
        scrollX: true,
        scrollCollapse: true,
        dom: 'Bfrtip',
        order: [
            [0, 'asc']
        ],
        // buttons: [
        //     // 'copy', 
        //     'csv',
        //     'excel', // Export as Excel
        //     'pdf', // Export as PDF
        //     // 'print' // Print view
        // ],
        buttons: [
            // 'copy', 
            'csv',
            'excel', // Export as Excel
            {
                text: 'PDF',
                className: 'buttons-pdf buttons-html5',
                action: function(e, dt, node, config) {
                    window.location.href = '<?php echo base_url(); ?>admin/export_user_transaction_history_pdf';
                }
            },
            // 'print' // Print view
        ],
        responsive: true,
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search records",
        }
    });


    $('#example232').DataTable({
        dom: 'Bfrtip',
        "order": [
            [0, 'desc']
        ],
        buttons: [

        ],
        responsive: true,
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search records",
        }
    });


    // $('#point_booking').DataTable({
    //     dom: 'Bfrtip',
    //     "order": [
    //         [0, 'DESC']
    //     ],
    //     buttons: [
    //         // 'copy', 
    //         'csv',
    //         'excel', // Export as Excel
    //         'pdf', // Export as PDF
    //         // 'print' // Print view
    //     ],
    //     responsive: true,
    //     language: {
    //         search: "_INPUT_",
    //         searchPlaceholder: "Search records",
    //         processing: "Loading, please wait..." 
    //     },
    //     processing: true
    // });

    $('#point_booking').DataTable({
        scrollX: true,
       scrollCollapse: true,

        dom: 'Bfrtip',
        order: [
            [0, 'DESC']
        ],
        pageLength: 10,
        lengthMenu: [
            [10, 20, 30, 50, -1],
            [10, 20, 30, 50, "All"]
        ],
        // buttons: [{
        //         extend: 'pdfHtml5',
        //         text: 'PDF',
        //         orientation: 'landscape',
        //         pageSize: 'A3',
        //         exportOptions: {
        //             columns: ':not(.no-export)'
        //         },
        //         customize: function(doc) {
        //             doc.defaultStyle.fontSize = 8;
        //             doc.styles.tableHeader.fontSize = 10;
        //             doc.content[1].table.widths = "auto";
        //         }
        //     },
        //     'csv',
        //     'excel'
        // ],
        buttons: [{
                text: 'PDF',
                className: 'buttons-pdf buttons-html5',
                action: function(e, dt, node, config) {
                    window.location.href = '<?php echo base_url(); ?>admin/export_admin_commission_pdf';
                }
            },
            'csv',
            'excel'
        ],
        responsive: true,
        processing: true,
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search records",
            processing: "Loading, please wait..."
        },

    });


    $('#example231').DataTable({

        dom: 'Bfrtip',
        "order": [
            [0, 'asc']
        ],
        buttons: [
            // 'copy', 
            'csv',
            'excel', // Export as Excel
            'pdf', // Export as PDF
            // 'print' // Print view
        ],
        responsive: true,
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search records",
        }
    });


    $('#example2312').DataTable({
        dom: 'Blfrtip',
        "order": [
            [0, 'asc']
        ],
        buttons: [{
                extend: 'csv',
                text: '<i class="fas fa-file-csv"></i> CSV',
                className: 'btn btn-light',
                title: 'Cities_List'
            },
            {
                extend: 'excel',
                text: '<i class="fas fa-file-excel"></i> Excel',
                className: 'btn btn-light',
                title: 'Cities_List'
            },
            {
                extend: 'pdf',
                text: '<i class="fas fa-file-pdf"></i> PDF',
                className: 'btn btn-light',
                title: 'Cities_List'
            }
        ],
        responsive: true,
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search cities by name...",
            lengthMenu: "Show _MENU_ cities",
            info: "Showing _START_ to _END_ of _TOTAL_ cities",
            infoEmpty: "No cities found",
            infoFiltered: "(filtered from _MAX_ total cities)",
            zeroRecords: "No matching cities found",
            paginate: {
                previous: '<i class="fas fa-chevron-left"></i>',
                next: '<i class="fas fa-chevron-right"></i>',
                first: '<i class="fas fa-step-backward"></i>',
                last: '<i class="fas fa-step-forward"></i>'
            }
        },
        pageLength: 10,
        lengthMenu: [10, 25, 50, 100]
    });





    $('#example239').DataTable({
        dom: 'Bfrtip',
        "order": [
            [0, 'desc']
        ],
        buttons: [

        ],
        responsive: true,
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search records",
        }
    });



    $('#example235').DataTable({
        dom: 'Bfrtip',
        "order": [
            [0, 'asc']
        ],
        buttons: [

        ],
        responsive: true,
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search records",
        }
    });
</script>
<script>
    $('#search').change(function() {

        //alert($(this).val())
        if ($(this).val() == '4') {
            $('.divShow').show();
        } else {
            $('.divShow').hide();
        }
    });


    setInterval(function() {
        $.ajax({
            type: "GET",
            url: "<?php echo base_url(); ?>admin/new_order",
            cache: false,

            success: function(data) {
                if (data > 0) {


                    const audio = new Audio('https://alphawizztest.tk/TAXI_APP/WhatsApp%20Audio%202022-03-31%20at%204.42.21%20PM%20(1).mpeg');

                    //  audio.muted = true; // without this line it's not working although I have "muted" in HTML

                    audio.play();
                    document.getElementById("post").innerHTML = data;
                }
            }
        });
    }, 15000);
</script>
<script src="<?php echo base_url(); ?>assets/plugins/styleswitcher/jQuery.style.switcher.js"></script>
<script>
    var uri = window.location.toString();
    if (uri.indexOf("#") > 0) {
        var clean_uri = uri.substring(0, uri.indexOf("#"));
        window.history.replaceState({}, document.title, clean_uri);
    }

    $('#selector').delay(5000).fadeOut('slow');
</script>
<script>
    $('img[data-enlargable]').addClass('img-enlargable').click(function() {
        var src = $(this).attr('src');
        $('<div>').css({
            background: 'RGBA(0,0,0,0) url(' + src + ') no-repeat center',
            backgroundSize: 'contain',
            width: '80%',
            height: '80%',
            position: 'fixed',
            zIndex: '10000',
            top: '10%',
            left: '15%',
            cursor: 'zoom-out'
        }).click(function() {
            $(this).remove();
        }).appendTo('body');
    });
</script>


</body>

</html>