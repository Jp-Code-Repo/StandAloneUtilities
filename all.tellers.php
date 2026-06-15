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
                                        <input type="date" class="form-control" name="x_date" placeholder="Date" autocomplete="on" id="x_date">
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

            if(isset($_POST['submit']))
            {
                // print_r($_POST);
                if($_POST['x_date'] == ""){

                    echo "<div class=\"text-center alert alert-primary alert-dismissible fade show\" role=\"alert\">".
                    "<button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Close\"></button>".
                    "<strong>Empty Date!</strong> Please enter date first.".
                    "</div>";

                }else{
                    $searched_date = $_POST['x_date'];
                    $searched_date_display = $_POST['x_date'];
                }
                
            }


            // seperate date into yyyy-mm-dd
            // $searched_date_exploded = explode('-', $searched_date);
            
            // search for year, month, day
            // $x_year = $searched_date_exploded[0];
            // $x_month = $searched_date_exploded[1];
            // $x_day = $searched_date_exploded[2];

            // if($x_month == "01"){
            //     $x_month = "January";
            // }elseif($x_month == "02"){
            //     $x_month = "February";
            // }elseif($x_month == "03"){
            //     $x_month = "March";
            // }elseif($x_month == "04"){
            //     $x_month = "April";
            // }elseif($x_month == "05"){
            //     $x_month = "May";
            // }elseif($x_month == "06"){
            //     $x_month = "June";
            // }elseif($x_month == "07"){
            //     $x_month = "July";
            // }elseif($x_month == "08"){
            //     $x_month = "August";
            // }elseif($x_month == "09"){
            //     $x_month = "September";
            // }elseif($x_month == "10"){
            //     $x_month = "October";
            // }elseif($x_month == "11"){
            //     $x_month = "November";
            // }elseif($x_month == "12"){
            //     $x_month = "December";
            // }

            // echo $x_month;
            // echo $x_day;
            // echo $x_year;

            // query for year, month & day
            $sql = "SELECT * FROM accounting.paid WHERE paid_date = ?";

            $result = $pdo -> prepare($sql);
            $result -> execute([$searched_date]);
            $trans_list = $result -> fetchAll(PDO::FETCH_ASSOC);

            foreach($trans_list as $y){
                $teller = $y['user_id'];
                
                $sql_teller = "SELECT firstname, lastname FROM accounting.user WHERE user_id = ?";

                $result = $pdo -> prepare($sql_teller);
                $result -> execute([$teller]);
                $teller_list = $result -> fetch(PDO::FETCH_ASSOC);

            }

            // echo "<pre>";
            // print_r($trans_list);
            // rsort($record);   

    ?>

            <!-- start of Body -->
        <div class="container px-2">
            <div class="row" id="printarea">
                <?php
                    if(isset($searched_date) && $trans_list == ""){
                       echo "<div class=\"text-center alert alert-primary alert-dismissible fade show\" role=\"alert\">".
                    "<button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Close\"></button>".
                    "<strong>No Results</strong>".
                    "</div>";
                    }else{
                ?>
                <h3 class="text-center pt-3">List of Transactions (with teller)&nbsp</h3>
                <table class="table table-sm table-striped table-hover table-bordered text-center mx-auto" style="font-size: 14px; align-self: center;">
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
                            <th scope="col">Level</th>
                            <th scope="col">Mode</th>
                            <th scope="col">Amount</th>
                            <th scope="col">Check No.</th>
                            <th scope="col">Check Amount</th>
                            <th scope="col">Bank</th>
                            <th scope="col">OR</th>
                            <th scope="col">Teller</th>
                            <th scope="col">Date</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php 
                            $count = 0; 
                            
                            foreach($trans_list as $x) { 
                            $count++;

                        ?>
                        <tr>
                            <td><?php echo $count; ?></td>
                            <td><?php echo $x['lastname'] .', '. $x['firstname'] .' '. $x['middlename']; ?></td>
                            <td><?php echo $x['spn']; ?></td>
                            <td><?php echo $x['level']; ?></td>
                            <td><?php echo $x['mode']; ?></td>
                            <td><?php echo $x['cash']; ?></td>
                            <td><?php echo ($x['check_no'] == "") ? "NA" : $x['check_no']; ?></td>
                            <td><?php echo ($x['check_amount'] == "") ? "NA" : $x['check_amount']; ?></td>

                            <!-- bank -->
                            <?php 
                                        $bank = $x['bank'];
                                        
                                        $sql_bank = "SELECT AccountName FROM accounting.chartofaccounts2 WHERE id = ?";

                                        $result = $pdo -> prepare($sql_bank);
                                        $result -> execute([$bank]);
                                        $bank_name = $result -> fetch(PDO::FETCH_ASSOC);

                                        if($bank_name){
                                            echo "<td>". $bank_name['AccountName'] ."</td>";
                                        }else{
                                            echo "<td> NA </td>";
                                        }
                                       
                                    
                            ?>      
                            <!-- end bank -->

                            <td><?php echo $x['orno']; ?></td>

                            <!-- teller -->
                            <?php 
                                        $teller = $x['user_id'];
                                        
                                        $sql_teller = "SELECT firstname, lastname FROM accounting.user WHERE user_id = ?";

                                        $result = $pdo -> prepare($sql_teller);
                                        $result -> execute([$teller]);
                                        $teller_list = $result -> fetch(PDO::FETCH_ASSOC);

                                       echo "<td>". $teller_list['firstname'] ."</td>";
                                    
                            ?>      
                            <!-- end teller -->

                            <td><?php echo $x['month'] ." ". $x['day'] .", ". $x['year'] ; ?></td>
                           
                        <?php  } ?>
                    </tbody>
                    <?php } ?>
            </div>
        </div>     

        <!-- end of Body -->




<?php 
  include "/includes/footer.inc.php";
?>