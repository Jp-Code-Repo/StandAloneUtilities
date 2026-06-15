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
                                        <input type="text" class="form-control" name="searched_year" placeholder="Year" autocomplete="on" id="searched_year">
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
            $searched_year = 2023;

            if(isset($_POST['submit']))
            {
                // print_r($_POST);
                if($_POST['searched_year'] == ""){

                    echo "<div class=\"text-center alert alert-primary alert-dismissible fade show\" role=\"alert\">".
                    "<button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Close\"></button>".
                    "<strong>Empty OR!</strong> Please enter OR first.".
                    "</div>";

                }else{
                    $searched_year = $_POST['searched_year'];
                    $searched_year1 = $_POST['searched_year'];
                }
                
            }


            $sql_or = "SELECT * FROM accounting.cancelled_payments WHERE orno != ?";

            $result = $pdo -> prepare($sql_or);
            $result -> execute([""]);
            $record = $result -> fetchAll(PDO::FETCH_ASSOC);
            // print_r($record);
            rsort($record);   

    ?>



        <!-- start of Body -->
        <div class="container px-2">
            <div class="row" id="printarea">
                <?php
                    if(isset($searched_year) && $record == null){
                        
                    }else{
                ?>
                <h3 class="text-center pt-3">Cancelled OR of.&nbsp;<?php echo $searched_year; ?></h3>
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
                            <th scope="col">Name</th>
                            <th scope="col">Mode</th>
                            <th scope="col">Amount</th>
                            <th scope="col">Date paid</th>
                            <th scope="col">Bank</th>
                            <th scope="col">User</th>
                            <th scope="col">Date Cancelled</th>
                            <th scope="col">Reason</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php 
                            $count = 0; 
                            
                            foreach($record as $x) { 
                            $count++;

                            // Get Name
                            $spn = $x['spn'];

                            $sql_name = "SELECT lastname, firstname, middlename FROM student_records.masterlist WHERE spn = ?";

                            $result = $pdo -> prepare($sql_name);
                            $result -> execute(["$spn"]);
                            $name = $result -> fetch(PDO::FETCH_ASSOC);
                            

                            $dd = date_format(date_create($x['delete_date']), "Y/m/d");
                
                            $dd_explode = explode("/",$dd);
                            $dy = $dd_explode[0];

                            if($searched_year == $dy){
   
                        ?>
                        <tr>
                            <td><?php echo $count; ?></td>
                            <td><?php echo $x['orno']; ?></td>
                            <td><?php echo $x['spn']; ?></td>   
                            <td><?= $name['lastname'] .', '. $name['firstname'] .' '. $name['middlename']; ?></td>
                            <td><?php echo $x['mode']; ?></td>
                            <td><?php echo $x['amount']; ?></td>
                            <td><?php echo $x['date_paid']; ?></td>
                            <td><?php echo $x['bank']; ?></td>
                            <td><?php echo $x['deleted_by']; ?></td>
                            <td><?php echo $x['delete_date']; ?></td>
                            <td><?php echo $x['delete_desc']; ?></td>
                        </tr>
                        <?php } } ?>
                    </tbody>
                    <?php } ?>
            </div>
        </div>     

        <!-- end of Body -->







    <!-- footer -->
<?php 
  include "/includes/footer.inc.php";
?>