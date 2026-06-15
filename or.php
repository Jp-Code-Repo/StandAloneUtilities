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
                                        <input type="text" class="form-control" name="or" placeholder="OR Number" autocomplete="on" id="or">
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
            // print_r($_POST);
            $or = "";

            if(isset($_POST['submit']))
            {
                // print_r($_POST);
                if($_POST['or'] == ""){

                    echo "<div class=\"text-center alert alert-primary alert-dismissible fade show\" role=\"alert\">".
                    "<button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Close\"></button>".
                    "<strong>Empty OR!</strong> Please enter OR first.".
                    "</div>";

                }else{
                    $or = $_POST['or'];
                }
                
            }


            $sql_or = "SELECT * FROM accounting.paid WHERE orno = ? AND orno != ?";

            $result = $pdo -> prepare($sql_or);
            $result -> execute([$or, ""]);
            $or_details = $result -> fetchAll(PDO::FETCH_ASSOC);

            
            $sql_or = "SELECT * FROM accounting.paid_shs WHERE orno = ? AND orno != ?";

            $result = $pdo -> prepare($sql_or);
            $result -> execute([$or, ""]);
            $or_details_shs = $result -> fetchAll(PDO::FETCH_ASSOC); 
            
            $merge_res = array_merge($or_details, $or_details_shs);

            // print_r($or_details);

    ?>



        <!-- start of Body -->
        <div class="container px-2">
            <div class="row" id="printarea">
                <?php
                    if(isset($or) && $merge_res == null){
                        echo "<h3 class=\"text-center pt-3\">-- No Results --</h3>";
                    }else{
                ?>
                <h3 class="text-center pt-3">Details of OR No.&nbsp;(<?php echo $or;?>)</h3>
                <table class="table table-sm table-hover table-bordered text-center mx-auto" style="font-size: 14px; align-self: center;">
                    <thead>
                        <!-- <tr>
                            <th colspan="6" scope="col"></th>
                            <th colspan="9" scope="col">Miscellaneous Fees</th>
                            <th colspan="9" scope="col">Other Fees</th>
                        </tr> -->
                        <tr>
                            <th scope="col">No.</th>
                            <th scope="col">OR No.</th>
                            <th scope="col">SPN</th>
                            <th scope="col">Student Name</th>
                            <th scope="col">Level</th>
                            <th scope="col">Mode of Payment</th>
                            <th scope="col">Cash Amount</th>
                            <th scope="col">Check No.</th>
                            <th scope="col">Bank</th>
                            <th scope="col">Check Amount</th>
                            <th scope="col">Transaction Date</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $count = 0; foreach($merge_res as $s) { $count++; ?>
                        <tr>
                            <td><?php echo $count; ?></td>
                            <td><?php echo $s['orno']; ?></td>
                            <td><?php echo $s['spn']; ?></td>
                            <td><?php echo $s['lastname'] .', '. $s['firstname'].' '.$s['middlename']; ?></td>
                            <td><?php echo $s['level']; ?></td>
                            <td><?php echo $s['mode']; ?></td>
                            <td><?php echo $s['cash']; ?></td>
                            <td><?php echo $s['check_no']; ?></td>
                            <td><?php echo $s['bank']; ?></td>
                            <td><?php echo $s['check_amount']; ?></td>
                            <td><?php echo $s['month'] .' '. $s['day'].', '.$s['year']; ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                    <?php } ?>
            </div>
        </div>     

        <!-- end of Body -->







    <!-- footer -->
<?php 
  include "/includes/footer.inc.php";
?>