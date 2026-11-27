<style>
    #datatable-responsive {
        width: 100% !important;
        table-layout: fixed;
    }

    #datatable-responsive th,
    #datatable-responsive td {
        vertical-align: middle;
        white-space: normal !important;
        word-wrap: break-word;
        overflow-wrap: break-word;
    }

    #datatable-responsive th:nth-child(1),
    #datatable-responsive td:nth-child(1) {
        width: 5%;
        text-align: center;
    }

    #datatable-responsive th:nth-child(2),
    #datatable-responsive td:nth-child(2) {
        width: 15%;
    }

    #datatable-responsive th:nth-child(3),
    #datatable-responsive td:nth-child(3) {
        width: 20%;
    }

    #datatable-responsive th:nth-child(4),
    #datatable-responsive td:nth-child(4) {
        width: 22%;
    }

    #datatable-responsive th:nth-child(5),
    #datatable-responsive td:nth-child(5) {
        width: 14%;
    }

    #datatable-responsive th:nth-child(6),
    #datatable-responsive td:nth-child(6) {
        width: 14%;
    }

    #datatable-responsive th:nth-child(7),
    #datatable-responsive td:nth-child(7) {
        width: 10%;
        text-align: center;
        white-space: nowrap !important;
    }

    .print-btn {
        padding: 2px 5px !important;
    }

    .print-btn i {
        color: black !important;
    }
</style>
<div class="container-fluid">

    <div class="card">
        
        <div class="card-body">

            <table id="datatable-responsive" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>SL</th>
                        <th>Invoice No</th>
                        <th>Customer Name</th>
                        <th>Site Location</th>
                        <th>Installation Date</th>
                        <th>Warranty Period</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $i = 1; foreach($records as $row){ ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= $row->invoice_code ?></td>
                            <td><?= $row->customer_name ?></td>
                            <td><?= $row->site_location ?></td>
                            <td><?= date('d-m-Y', strtotime($row->installation_date)) ?></td>
                            <td><?= $row->warranty_period ?></td>

                            <td>
                                <a href="<?= base_url('index.php/Sales/print_warranty/'.$row->warranty_id) ?>"
                                   class="btn btn-sm print-btn">
                                    <i class="fa fa-print"></i>
                                </a>

                                <!-- <a href="<?= base_url('Warranty/edit/'.$row->warranty_id) ?>"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a> -->
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>

            </table>

        </div>
    </div>

</div>