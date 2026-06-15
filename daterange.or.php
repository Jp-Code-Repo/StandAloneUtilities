<?php 
    include "/includes/head.inc.php";
    include "/includes/nav.inc.php";
?>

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

<?php

    $date1 = date("Y-m-d");
    $date2 = date("Y-m-d");

    if(isset($_POST['submit'])){

        $date1 = $_POST['date1'];
        $date2 = $_POST['date2'];

    }else{

        $date1 = date("Y-m-d");
        $date2 = date("Y-m-d");
    }

    // Payments Nursery - Grade 10

    $sql_payments = "SELECT paid_date, orno, cash, spn, level, firstname, middlename, lastname, mode FROM paid WHERE paid_date BETWEEN ? AND ? ORDER BY paid_date ASC";

    $result = $pdo -> prepare($sql_payments);
    $result -> execute([$date1, $date2]);
    $payments = $result -> fetchAll(PDO::FETCH_ASSOC);

    // Payments Grade 11 - Grade 12

    $sql_payments_shs = "SELECT paid_date, orno, cash, spn, level, firstname, middlename, lastname, mode FROM paid_shs WHERE paid_date BETWEEN ? AND ? ORDER BY paid_date ASC";

    $result = $pdo -> prepare($sql_payments_shs);
    $result -> execute([$date1, $date2]);
    $payments_shs = $result -> fetchAll(PDO::FETCH_ASSOC);

    // Payments Old Accounts

    $sql_payments_old = "SELECT paid_date, orno, cash, spn, level, firstname, middlename, lastname, mode FROM paid_shs WHERE Paid_Date BETWEEN ? AND ? ORDER BY paid_date ASC";

    $result = $pdo -> prepare($sql_payments_old);
    $result -> execute([$date1, $date2]);
    $payments_old = $result -> fetchAll(PDO::FETCH_ASSOC);

    $all_payments = array_merge($payments, $payments_shs, $payments_old);

    asort($all_payments);

    // print_r($payments);
?>

    <div class="container">
        <div class="row mt-5"  id="printarea">
            
            <table class="table table-bordered table-hover table-striped">
            <thead>
                <tr>
                    <th colspan="7" class="text-center">Bacolod Tay Tung High School, Inc. <br> List of Official Receipts <br> by Chronological Order with range date <br></th>
                </tr>
                <tr>
                <th scope="col">#</th>
                <th scope="col">Date</th>
                <th scope="col">OR</th>
                <th scope="col">Amount</th>
                <th scope="col">SPN</th>
                <th scope="col">Student Name</th>
                <th scope="col">Level</th>
                </tr>
            </thead>
            <tbody>
                <!-- Loop Start -->
                <?php  
                    $count = 0;
                    foreach($all_payments as $pay){
                        $count += 1;
                ?>

                <tr>
                    <td><?php echo $count; ?></td>
                    <td><?php echo $pay['paid_date']; ?></td>
                    <td><?php echo $pay['orno']; ?></td>
                    <td><?php if($pay['mode'] == "cash"){ echo number_format(intval($pay['cash']), 2); } else {echo  number_format(intval($pay['cash']), 2);} ?></td>
                    <td><?php echo $pay['spn']; ?></td>
                    <td><?php echo $pay['lastname'].', '.$pay['firstname'].' '.$pay['middlename']; ?></td>
                    <td><?php echo $pay['level']; ?></td>
                </tr>

                <?php } ?>
                <!-- Loop End -->
            </tbody>
            </table>

        </div>
    </div>
<?php 
  include "/includes/footer.inc.php";
?>
