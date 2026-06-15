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
                                        <input type="text" class="form-control" name="spn" id="spn" placeholder="SPN">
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

        $spn = "";
        
        if(isset($_POST['submit'])){
            
            // print_r($_POST);
            $spn = $_POST['spn'];

        } else {
            
            $spn = "";
        }

        // print_r($_POST);

        $sql = "SELECT lastname, firstname, spn, level, is_online, cash, paid_date, sy1, orno FROM accounting.paid WHERE spn = ? order by sy1";

        $result = $pdo -> prepare($sql);
        $result -> execute([$spn]);
        $payments = $result -> fetchAll(PDO::FETCH_ASSOC);

        $sql_shs = "SELECT lastname, firstname, spn, level, is_online, cash, paid_date, sy1, orno FROM accounting.paid_shs WHERE spn = ? order by sy1";

        $result = $pdo -> prepare($sql_shs);
        $result -> execute([$spn]);
        $payments_shs = $result -> fetchAll(PDO::FETCH_ASSOC);

        $sql_old = "SELECT lastname, firstname, spn, Level, is_online, amount, Paid_Date, sy1, orno FROM oldaccounts.paid WHERE spn = ?";

        $result = $pdo -> prepare($sql_old);
        $result -> execute([$spn]);
        $payments_old = $result -> fetchAll(PDO::FETCH_ASSOC);

        $all_payments = array_merge($payments, $payments_shs);

        // asort($all_payments);

        // $sql = "SELECT lastname, firstname, middlename, spn, level, mode, cash, period, paid_date, sy1, sy2, orno FROM oldaccounts WHERE spn = ?";

        // $result = $pdo -> prepare($sql);
        // $result -> execute([$spn]);
        // $payments = $result -> fetchAll(PDO::FETCH_ASSOC);
        
        // echo "<pre>";
        // print_r($all_payments);
        // echo "</pre>";

    ?>      

    <div class="container-sm">
        <div class="row mt-5"  id="printarea">

        <?php if(empty($all_payments)){ ?>

            <div class="text-center alert alert-primary alert-dismissible fade show" role="alert">
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                <strong>No Results!</strong> Please enter spn and try again . . .
            </div>

        <?php } else { ?>
    
            <ol class="list-group list-group-numbered">
                <h3 class="text-center">Payments of <br><?= $all_payments[0]['lastname'] .', '.$all_payments[0]['firstname']; ?> <br> as of <?= date("Y-m-d") ?></h3>

                <?php foreach($all_payments as $p){ ?>
                    
                    <li class="list-group-item d-flex justify-content-between align-items-start">
                        <div class="ms-2 me-auto">
                        <div class="fw-bold mb-3">Official Receipt No. : <?= $p['orno']; ?></div>
                            <table class="table">
                                <thead>
                                    <tr>
                                    <th scope="col">Level</th>
                                    <th scope="col">Amount</th>
                                    <th scope="col">Mode</th>
                                    <th scope="col">Payment Date</th>
                                    </tr>
                                </thead>
                                    <tbody>
                                        <tr>
                                        <td><?= $p['level']?></td>
                                        <td><?= number_format($p['cash'], 2)?></td>
                                        <td><?= $p['is_online'] == 1 ? "Online" : "Cash"; ?></td>
                                        <td><?= $p['paid_date'];  ?></td>
                                        </tr>
                                    </tbody>
                            </table>
                        </div>
                        <!-- <span class="badge bg-primary rounded-pill">SY <?= $p['sy1']; ?></span> -->
                    </li>

                <?php } ?>

                <?php foreach($payments_old as $oa){ ?>
                    
                    <li class="list-group-item d-flex justify-content-between align-items-start">
                        <div class="ms-2 me-auto">
                        <div class="fw-bold mb-3">Official Receipt No. : <?= $oa['orno']; ?></div>
                            <table class="table">
                                <!-- <h3>Old Account Payments</h3> -->
                                <thead>
                                    <tr>
                                    <th scope="col">Level</th>
                                    <th scope="col">Amount</th>
                                    <th scope="col">Mode</th>
                                    <th scope="col">Payment Date</th>
                                    </tr>
                                </thead>
                                    <tbody>
                                        <tr>
                                        <td><?= $oa['Level']?></td>
                                        <td><?= number_format($oa['amount'], 2)?></td>
                                        <td><?= $oa['is_online'] == 1 ? "Online" : "Cash"; ?></td>
                                        <td><?= $oa['Paid_Date'];  ?></td>
                                        </tr>
                                    </tbody>
                            </table>
                        </div>
                        <span class="badge bg-primary rounded-pill">Old Account of SY <?= $oa['sy1']; ?></span>
                    </li>

                <?php } ?>

            </ol>
                
        <?php }  ?>

        </div>
    </div>


<?php 
  include "/includes/footer.inc.php";
?>