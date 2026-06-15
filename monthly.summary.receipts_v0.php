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

        $date1 = "";
        $date2 = "";
        // print_r($_POST);
        
        if(isset($_POST['submit'])){

            // print_r($_POST);
            $date1 = $_POST['date1'];
            $date2 = $_POST['date2'];

        } else {
            $date1 = "2023-11-01";
            $date2 = "2023-11-01";
        }

        //Payments 
        $sql_payments = "SELECT cash, orno FROM paid WHERE paid_date BETWEEN ? AND ? AND is_online = 0";

        $result = $pdo -> prepare($sql_payments);
        $result -> execute([$date1, $date2]);
        $payments = $result -> fetchAll(PDO::FETCH_ASSOC);

        // SHS payments
        $sql_payments_shs = "SELECT cash, orno FROM paid_shs WHERE paid_date BETWEEN ? AND ? AND is_online = 0";

        $result = $pdo -> prepare($sql_payments_shs);
        $result -> execute([$date1, $date2]);
        $payments_shs = $result -> fetchAll(PDO::FETCH_ASSOC);
        
        $all_payments = array_merge($payments, $payments_shs);

        // min & max orno
        $orno_array = array_column($all_payments, 'orno');
   
        if(!$orno_array){
            $min_or = 0;
            $max_or = 0;
        } else {
            $min_or = min($orno_array);
            $max_or = max($orno_array);
        }

        // total amount of all or
        $tota_amount_all_or = 0;

        foreach($all_payments as $p){
            $cash = $p['cash'];
            $or = $p['orno'];
            $tota_amount_all_or += $cash;   
        }

        $total_tuition_nursery = 0;
        $total_tuition_kinder = 0;
        $total_tuition_elem = 0;
        $total_tuition_hs = 0;            
        $total_tuition_shs = 0;


       
            
            // Tuition Fees
            $sql_fees_paid_nursery = "SELECT SUM(amounts) as na FROM fees_paid WHERE paid_date BETWEEN ? AND ? AND fees_paid = ? AND level = ? AND is_online = 0"; 

            $result = $pdo -> prepare($sql_fees_paid_nursery);
            $result -> execute([$date1, $date2, "Tuition Fee", "Nursery"]); 
            $fees_paid_nursery = $result -> fetch(PDO::FETCH_ASSOC)['na'];

            $sql_fees_paid_kinder = "SELECT SUM(amounts) as ka FROM fees_paid WHERE paid_date BETWEEN ? AND ? AND fees_paid = ? AND level LIKE ? AND is_online = 0"; 

            $result = $pdo -> prepare($sql_fees_paid_kinder);
            $result -> execute([$date1, $date2, "Tuition Fee", "%Kinder%"]); 
            $fees_paid_kinder = $result -> fetch(PDO::FETCH_ASSOC)['ka'];

            $total_tuition_nursery += $fees_paid_nursery;

            $total_tuition_kinder += $fees_paid_kinder;
            

            $sql_fees_elem = "SELECT SUM(amounts) as ea FROM fees_paid WHERE paid_date BETWEEN ? AND ? AND fees_paid = ? AND level != ? AND level != ? AND level != ? AND level != ? AND level NOT LIKE ? AND level != ? AND is_online = 0"; 

            $result = $pdo -> prepare($sql_fees_elem);
            $result -> execute([$date1, $date2, "Tuition Fee", "Grade 7", "Grade 8", "Grade 9", "Grade 10", "%Kinder%", "Nursery"]); 
            $fees_paid_elem = $result -> fetch(PDO::FETCH_ASSOC)['ea'];

            $total_tuition_elem += $fees_paid_elem;

            $sql_fees_hs = "SELECT SUM(amounts) as ha FROM fees_paid WHERE paid_date BETWEEN ? AND ? AND fees_paid = ? AND level != ? AND level != ? AND level != ? AND level != ? AND level != ? AND level != ? AND level NOT LIKE ? AND level != ? AND is_online = 0"; 

            $result = $pdo -> prepare($sql_fees_hs);
            $result -> execute([$date1, $date2, "Tuition Fee", "Grade 1", "Grade 2", "Grade 3", "Grade 4", "Grade 5", "Grade 6", "%Kinder%", "Nursery"]); 
            $fees_paid_hs = $result -> fetch(PDO::FETCH_ASSOC)['ha'];

            $total_tuition_hs += $fees_paid_hs;

            $sql_fees_shs = "SELECT SUM(amounts) as shsa FROM fees_paid_shs WHERE paid_date BETWEEN ? AND ? AND fees_paid = ? AND is_online = 0"; 

            $result = $pdo -> prepare($sql_fees_shs);
            $result -> execute([$date1, $date2, "Tuition Fee"]); 
            $fees_paid_shs = $result -> fetch(PDO::FETCH_ASSOC)['shsa'];

            $total_tuition_shs += $fees_paid_shs;

            // Student Insurance
            $sql_student_ins = "SELECT SUM(amounts) as ins FROM fees_paid WHERE paid_date BETWEEN ? AND ? AND fees_paid = ? AND is_online = 0"; 

            $result = $pdo -> prepare($sql_student_ins);
            $result -> execute([$date1, $date2, "Student Insurance"]); 
            $student_ins = $result -> fetch(PDO::FETCH_ASSOC)['ins'];

            $sql_student_ins_shs = "SELECT SUM(amounts) as insshs FROM fees_paid_shs WHERE paid_date BETWEEN ? AND ? AND fees_paid = ? AND is_online = 0"; 

            $result = $pdo -> prepare($sql_student_ins_shs);
            $result -> execute([$date1, $date2, "Student Insurance"]); 
            $student_ins_shs = $result -> fetch(PDO::FETCH_ASSOC)['insshs'];

            $total_student_ins = $student_ins + $student_ins_shs;
        
        // Miscellaneous Fees
        $misc_list = array(
            "Registration", 
            "Library Fee", 
            "Medical and Dental Fee", 
            "Science and TLE Laboratory Fee", 
            "Computer Laboratory / IT Fee", 
            "Student Development & Activiti", 
            "Sports & Varsity Program", 
            "Guidance & Testing"
        );

        function getMiscFee($date1, $date2, $fee){
            $pdo = $GLOBALS['pdo'];

            $sql_misc = "SELECT SUM(amounts) as amt FROM misc_paid WHERE paid_date BETWEEN ? AND ? AND fees_paid = ? AND is_online != 1";
            
            $result = $pdo -> prepare($sql_misc);
            $result -> execute([$date1, $date2, $fee]); 
            $misc_paid = $result -> fetch(PDO::FETCH_ASSOC)['amt'];

            return $misc_paid;
        }

        function getMiscFeeSHS($date1, $date2, $fee){
            $pdo = $GLOBALS['pdo'];

            $sql_misc_shs = "SELECT SUM(amounts) as amt FROM misc_paid_shs WHERE paid_date BETWEEN ? AND ? AND fees_paid = ? AND is_online != 1";
            
            $result = $pdo -> prepare($sql_misc_shs);
            $result -> execute([$date1, $date2, $fee]); 
            $misc_paid_shs = $result -> fetch(PDO::FETCH_ASSOC)['amt'];

            return $misc_paid_shs;
        }

        // Other Fees
        function getOtherFeesAmount($date1, $date2, $fee){
            $pdo = $GLOBALS['pdo'];

            $sql_of = "SELECT SUM(amount) as amt
            FROM `otherfees_paid`
            INNER JOIN otherfees_distribution_paid
            ON otherfees_paid.otherfees_id = otherfees_distribution_paid.otherfees_id
            WHERE otherfees_paid.date_paid BETWEEN ? AND ? AND otherfees_distribution_paid.otherfees_name = ? AND otherfees_distribution_paid.is_online != 1";

            $result = $pdo -> prepare($sql_of);
            $result -> execute([$date1, $date2, $fee]);
            $otherfees_amt = $result -> fetch(PDO::FETCH_ASSOC)['amt'];
            
  
            return $otherfees_amt;
        }
        
        $sql_of = "SELECT *
            FROM `otherfees_paid`
            INNER JOIN otherfees_distribution_paid
            ON otherfees_paid.otherfees_id = otherfees_distribution_paid.otherfees_id
            WHERE otherfees_paid.date_paid BETWEEN ? AND ? AND otherfees_paid.is_online = 0";

            $result = $pdo -> prepare($sql_of);
            $result -> execute([$date1, $date2]);
            $otherfees_amt = $result -> fetchAll(PDO::FETCH_ASSOC);

            // print_r($otherfees_amt);

        $otherfees_list = array (   
            "Google Workspace and Worksheets (Nursery to Grade",
            "GOOGLE WORKSPACE AND WORKSHEETS (GRADE 7 TO GRADE",
            "NOPSSCEA Membership",
            "PAASCU, PAPSCU, & AFCSP Membership",
            "ID Card",
            "Student Publication (Grade 4 to Junior High)",
            "Student Publication (Senior High)",
            "Community Outreach",
            "Energy Fee",
            "Energy Fee (Kindergarten)",
            "Student Council",
            "Prime English (Kinder to Grade 6)",
            "Prime Math (Grade 1 to Grade 6)",
            "Prime Math (Kinder)",
            "CONVENIENCE FEE (FOR INSTALLMENT)",
            "FOREIGN STUDENT FEE"
        );
        

        //Old Accounts
        $sql_oldaccount = "SELECT sy1, SUM(amount) as sumoldsy, orno FROM oldaccounts.paid WHERE paid_date BETWEEN ? AND ? AND is_online != 1 GROUP BY sy1";

        $result = $pdo -> prepare($sql_oldaccount);
        $result -> execute([$date1, $date2]);
        $oldaccounts = $result -> fetchAll(PDO::FETCH_ASSOC);

        $sql_oldaccount1 = "SELECT orno, amount FROM oldaccounts.paid WHERE paid_date BETWEEN ? AND ? AND is_online != 1 AND orno != 0";

        $result = $pdo -> prepare($sql_oldaccount1);
        $result -> execute([$date1, $date2]);
        $oldaccounts_or = $result -> fetchAll(PDO::FETCH_ASSOC);
        
        if(!$oldaccounts_or){
            $min_or_old = "";
            $max_or_old = "";
        }else{
            $min_or_old = min(array_column($oldaccounts_or, 'orno'));
            $max_or_old = max(array_column($oldaccounts_or, 'orno'));
        }
        

        // print_r($oldaccounts_or);
        $old_total_amount = 0;
        foreach($oldaccounts_or as $old){
            $old_amount = $old['amount'];
            $old_total_amount += $old_amount;
        }

        // Other Payments
        $sql_otherpayments = "SELECT SUM(amount) as typeamt, otherpayment_type FROM otherpayments WHERE payment_date BETWEEN ? AND ? AND is_online = 0 GROUP BY otherpayment_type";

        $result = $pdo -> prepare($sql_otherpayments);
        $result -> execute([$date1, $date2]);
        $otherpayments = $result -> fetchAll(PDO::FETCH_ASSOC);

        $total_otherpayments1 = 0;
        foreach($otherpayments as $o){
            $amount_op = $o['typeamt'];
            $total_otherpayments1 += $amount_op;
        }
        
        // print_r($otherpayments);
    ?>

    <div class="container">
        <div class="row mt-5"  id="printarea">
            <table class="table table-bordered">
            <thead>
                <tr>
                    <th colspan="5" class="text-center">Bacolod Tay Tung High School, Inc. <br> Summary of Receipts <br><?php echo "From ". $date1 ." to ". $date2; ?></th>
                </tr>
            </thead>
            <tbody>
                
 

        
                <tr>
                    <td colspan="3" rowspan="6" class="align-middle">School Fee Receipts</td>
                    <td>Official Receipt No.(s)</td>
                    <td>Amount</td>
                </tr>
                <tr>
                    <td class="text-end">ORNO</td>
                    <td class="text-end">Amount</td>
                </tr>
                <tr>
                    <td class="text-end"><?php echo $min_or ." - ". $max_or?></td>
                    <td class="text-end"><?php echo number_format($tota_amount_all_or,2)?></td>
                </tr>
                <tr>
                    <td class="text-end"><?php echo $min_or_old .' - '. $max_or_old;?></td>
                    <td class="text-end"><?php echo number_format($old_total_amount, 2); ?></td>
                </tr>
                <tr>
                    <td class="text-end">Other Payments</td>
                    <td class="text-end"><?php echo number_format($total_otherpayments1, 2); ?></td>
                </tr>
                <tr>
                    <td class="text-end">Total</td>
                    <td class="text-end"><?php echo number_format($tota_amount_all_or + $old_total_amount + $total_otherpayments1, 2); ?></td>
                </tr>

                <tr>
                    <td colspan="5">Account Distribution</td>
                </tr>


                <!-- Tuition Fees -->
                <tr>
                    <td colspan="5">Tuition Fees</td>
                </tr>
                <tr>
                    <td colspan="3" class="text-end">Pre-Elementary</td>
                    <td class="text-end"><?php echo number_format($total_tuition_nursery + $total_tuition_kinder, 2); ?></td>
                    <td></td>
                </tr>
                <tr>
                    <td colspan="3" class="text-end">Elementary</td>
                    <td class="text-end"><?php echo number_format($total_tuition_elem, 2); ?></td>
                    <td></td>
                </tr>
                <tr>
                    <td colspan="3" class="text-end">High School</td>
                    <td class="text-end"><?php echo number_format($total_tuition_hs, 2); ?></td>
                    <td></td>
                </tr>
                <tr>
                    <td colspan="3" class="text-end">Senior High School</td>
                    <td class="text-end"><?php echo number_format($total_tuition_shs, 2); ?></td>
                    <td></td>
                </tr>
                <tr>
                    <td colspan="4" class="text-end">Total Tuition Fee</td>
                    <td class="text-end"><b><?php echo number_format($tuition_fee = $total_tuition_nursery + $total_tuition_kinder + $total_tuition_elem + $total_tuition_hs + $total_tuition_shs, 2); ?></b></td>
                </tr>


                <!-- Miscellaneos Fees -->
                <tr>
                    <td colspan="5">Miscellaneous Fees</td>
                </tr>
                        <?php 
                            $total_misc = $total_student_ins;
                            foreach($misc_list as $m){
                                $fee = $m;
                                $combined_misc = 0;
                                $misc_amount = getMiscFee($date1, $date2, $fee);
                                $misc_amountSHS = getMiscFeeSHS($date1, $date2, $fee);
                                $combined_misc += $misc_amount + $misc_amountSHS;
                                $total_misc += $combined_misc;
                        ?>

                        <tr>
                            <td colspan="3" class="text-end"><?php echo $fee; ?></td>
                            <td class="text-end"><?php echo number_format($combined_misc, 2);?></td>
                            <td></td>
                        </tr>

                     <?php } ?> 
                        <tr>
                            <td colspan="3" class="text-end">Student Insurance</td>
                            <td class="text-end"><?php echo number_format($total_student_ins, 2);?></td>
                            <td></td>
                        </tr>
                        
                        <tr>
                            <td colspan="4" class="text-end">Total Miscellaneous Fees</td>
                            <td class="text-end"><b><?php echo number_format($total_misc, 2);?></b></td>
                        </tr>



                <!-- Other Fees -->
                <tr>
                    <td colspan="5">Other Fees</td>
                </tr>
                    <?php 
                    $total_otherfees = 0; 
                    foreach($otherfees_list as $of){ 
                        $fee = $of;
                        $amount = getOtherFeesAmount($date1, $date2, $fee);
                        $total_otherfees += $amount;
                        
                    ?>
                    <tr>
                        <td colspan="3" class="text-end"><?php echo $fee;?></td>
                        <td class="text-end"><?php echo number_format($amount, 2); ?></td>
                        <td></td>
                    </tr>

                    <?php }?>
                    <tr>
                        <td colspan="4" class="text-end">Total Other Fees</td>
                        <td class="text-end"><b><?php echo number_format($total_otherfees, 2); ?></b></td>
                    </tr>

                    <tr>
                    <td colspan="5">Other Receipts</td>
                </tr>
                    
                    <?php $total_oldaccounts = 0;
                    foreach($oldaccounts as $oa){ 
                        $amount = $oa['sumoldsy'];
                        $total_oldaccounts += $amount;    
                    ?>
                    <tr>
                        <td colspan="3" class="text-end"><?php echo 'Old Account of SY '.$oa['sy1']; ?></td>
                        <td class="text-end"><?php echo number_format($oa['sumoldsy'], 2);?></td>
                        <td></td>
                    </tr>
                    <?php  }?>
                    
                    <?php $total_otherpayments = 0;
                    foreach($otherpayments as $op){ 
                        $amount = $op['typeamt'];  
                        $otherpayment_name = $op['otherpayment_type'];
                        $total_otherpayments += $amount;
                    ?>
                    <tr>
                        <td colspan="3" class="text-end"><?php echo $op['otherpayment_type']; ?></td>
                        <td class="text-end"><?php echo number_format($amount, 2);?></td>
                        <td></td>
                    </tr>
                    <?php  }?>

                        <tr>
                            <td colspan="4" class="text-end">Total Other Payments</td>
                            <td class="text-end"><b><?php echo number_format($total_oldaccounts + $total_otherpayments, 2); ?></b></td>
                        </tr>

                        <tr>
                            <?php $grand_total = $tuition_fee +
                                                + $total_misc 
                                                + $total_otherfees
                                                + $total_oldaccounts
                                                + $total_otherpayments; ?>
                            <td colspan="4" class="text-end">Grand Total</td>
                            <td class="text-end"><b><?php echo number_format($grand_total,2); ?></b></td>
                        </tr>

            </tbody>
            </table>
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