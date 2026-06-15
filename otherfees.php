<?php 

    require_once "/includes/head.inc.php";
    require_once "/includes/nav.inc.php";

?>

<!-- Form -->
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
            <div class="page-content pb-0">
                    
                    <header class="masthead mt-3 pt-5">
                        <div class="container">
                            <div class="row align-items-center">
                                <form class="row g-3" method="POST">
                                    <div class="col-2">
                                        <input type="date" class="form-control" name="date1" id="date1">
                                    </div>
                                    <div class="col-2">
                                        <input type="date" class="form-control" name="date2" id="date2">
                                    </div>

                                    <div class="col-auto">
                                        <button type="submit" class="btn btn-primary mb-3" name="submit">Submit</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </header>

                </div>
            </div>
        </div>
    </div>

<!-- Form End -->
    <?php

        $date1 = date("Y-m-d");
        $date2 = date("Y-m-d");
        
        if(isset($_POST['submit'])){
            
            // print_r($_POST);
            $date1 = $_POST['date1'];
            $date2 = $_POST['date2'];

        } else {
            
            $date1 = date("Y-m-d");
            $date2 = date("Y-m-d");
        }

        
        $sql_otherpayments = "SELECT COUNT(otherpayment_type) as paycount, amount, otherpayment_type, SUM(amount) as subtotal FROM accounting.otherpayments WHERE payment_date BETWEEN ? AND ? AND is_online = 0 GROUP BY otherpayment_type";

        $result = $pdo -> prepare($sql_otherpayments);
        $result -> execute([$date1, $date2]);
        $otherpayments = $result -> fetchAll(PDO::FETCH_ASSOC);

        $sql_otherpayments_list = "SELECT fullname, orno, amount, otherpayment_type FROM accounting.otherpayments WHERE is_online = 0 AND payment_date BETWEEN ? AND ?";

        $result1 = $pdo -> prepare($sql_otherpayments_list);
        $result1 -> execute([$date1, $date2]);
        $otherpayments_list = $result1 -> fetchAll(PDO::FETCH_ASSOC);

        asort($otherpayments_list);
        
        // echo "<pre>";
        // print_r($otherpayments_list);
        // echo "</pre>";

    ?>      

    <div class="container">
        <div class="row mt-5"  id="printarea">

        <?php if(empty($otherpayments)){ ?>

            <div class="text-center alert alert-primary alert-dismissible fade show" role="alert">
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                <strong>No results found!</strong> Please check  date and try again . . .
            </div>

        <?php } else {?>

            <table class="table table-bordered table-md">
            <thead>
                <tr>
                    <th colspan="5" class="text-center">Bacolod Tay Tung High School, Inc. <br> Other Payments List <br><?php echo "From ". $date1 ." to ". $date2; ?></th>
                </tr>
            </thead>

            <tbody>

            <tr>
                <th class="text-center">No.</th>
                <th>Name</th>
                <th class="text-center">Count</th>
                <th>Sub Total</th>
            </tr>

                <?php 

                    $total_otherpayments = 0;
                    $counter = 0;

                    foreach($otherpayments as $op){ 
                        $counter ++;

                        $name = $op['otherpayment_type'];
                        $subtotal = $op['subtotal'];
                        $count = $op['paycount'];

                        $total_otherpayments += $subtotal;
                    ?>

                <tr>
                    <td class="text-center"><?php echo $counter; ?></td>
                    <td><?php echo $name; ?></td>
                    <td class="text-center"><?php echo $count; ?></td>
                    <td><?php echo number_format($subtotal, 2); ?></td>
                </tr>
                

                <?php } ?>
            </tbody>
                <tr>
                    <td colspan=3 class="text-end"><b>Total</td>
                    <td><b><?php echo number_format($total_otherpayments, 2); ?></td>
                </tr>

                <!-- Detailed List -->

                <table class="table table-bordered table-md">
                    <thead>
                        <tr>
                        <th colspan="5" class="text-center">Detailed List</th>
                        </tr>
                        <tr>
                            <td>No.</td>
                            <td>OR/AR #</td>
                            <td>Full Name</td>
                            <td>Fee</td>
                            <td>Amount</td>
                        </tr>
                    </thead>

                    <tbody>
                        <?php 
                             $counter = 0;
                            foreach($otherpayments_list as $o){
                                 $counter ++;
                        ?>
                        <tr>
                            <td><?php echo $counter;?></td>
                            <td><?php echo $o['orno'];?></td>
                            <td><?php echo $o['fullname'];?></td>
                            <td><?php echo $o['otherpayment_type'];?></td>
                            <td><?php echo number_format($o['amount'], 2);?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
        <?php } ?>

        </div>
    </div>

    

<script>
    const date1 = document.getElementById(datepicker1);

    function datepick() {
        datepicker();
    }
</script>

<?php 
  include "/includes/footer.inc.php";
?>