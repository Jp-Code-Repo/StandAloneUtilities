<?php 
    require_once "/includes/head.inc.php";
    require_once "/includes/nav.inc.php";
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
                                        <input type="text" class="form-control" name="sy" id="sy" placeholder="School Year">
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
        // Get list of student for given SY

        $sy = "";
        
        if(isset($_POST['submit'])){
            
            // print_r($_POST);
            $sy = $_POST['sy'];

        } else {
            
            $sy = "";
        }

        $sql = "SELECT spn, lastname, firstname, middlename, gender, level, section, schoolyear FROM student_records.masterlist WHERE schoolyear = ?
        ORDER BY CASE
            WHEN level = 'Nursery' then 1
            WHEN level = 'Kinder 1' then 2 
            WHEN level = 'Kinder 2' then 3
            WHEN level = 'Grade 1' then 4
            WHEN level = 'Grade 2' then 5
            WHEN level = 'Grade 3' then 6
            WHEN level = 'Grade 4' then 7
            WHEN level = 'Grade 5' then 8
            WHEN level = 'Grade 6' then 9
            WHEN level = 'Grade 7' then 10
            WHEN level = 'Grade 8' then 11
            WHEN level = 'Grade 9' then 12
            WHEN level = 'Grade 10' then 13
            WHEN level = 'Grade 11' then 14
            WHEN level = 'Grade 12' then 15
        END ASC";

        $result = $pdo -> prepare($sql);
        $result -> execute([$sy]);
        $students = $result -> fetchAll(PDO::FETCH_ASSOC);

    ?>
    <!-- for scrolling us class tableFixHead -->
    <div class="container">
        <!-- <div class="btn-group">
            <button class="btn btn-secondary dropdown-toggle" type="button" id="filterdropdown" data-bs-toggle="dropdown" data-bs-auto-close="true" aria-expanded="false">
                Filter by
            </button>
            <ul class="dropdown-menu" aria-labelledby="filterdropdown">
                <li><a class="dropdown-item" href="#">All</a></li>
                <li><a class="dropdown-item" href="#">No Balance</a></li>
                <li><a class="dropdown-item" href="#">Remaining Bal</a></li>
                <li><a class="dropdown-item" href="#">Over Payment</a></li>
            </ul>
        </div> -->
        <div class="row"  id="printarea">
            <table class="table table-bordered" >
            <thead class="header" id="theader">
                <tr class="text-center">
                <th scope="col">#</th>
                <th scope="col">Student Name</th>
                <th scope="col">Level</th>
                <th scope="col">Tuition Fee</th>
                <!-- <th scope="col">Student Insurance</th> -->
                <th scope="col">Miscellaneous Fees</th>
                <th scope="col">Other Fees</th>
                <th scope="col">Total</th>
                <th scope="col">Convenience Fee</th>
                <th scope="col">Foreign Fee</th>
                <th scope="col">Discounts</th>
                <th scope="col">Net Total</th>
                <th scope="col" class="text-center">Payments</th>
                <th scope="col">Balance</th>
                <th scope="col">Status</th>
                </tr>
            </thead>
            <tbody>

                <?php 
                $count = 0;

                foreach($students as $s){
                    $count++;

                    $spn = $s['spn'];
                    $name = $s['lastname'] .', '. $s['firstname'] .' '. $s['middlename'];
                    $lvl = $s['level'];
                    $sy = $s['schoolyear'];

                    // Condition for insurance because fee name differs
                    $insrance_name = "";

                    if($sy >= 2021){
                        $insrance_name = "Student Insurance";
                    }else{
                        $insrance_name = "Insurance Fee";
                    }

                    $total = 0;
                    $total_plus_exempts = 0;
                    $net_total = 0;

                    $convenience = 0;
                    $foreigner = 0;

                    $balance = 0;

                    if($lvl == "Nursery"){

                        // Tuition Fee
                        $sql_tuition = "SELECT amount FROM accounting.tuition WHERE sy1 = ? AND level = ?  AND fees_name = ? AND spn = ?";
        
                        $result = $pdo -> prepare($sql_tuition);
                        $result -> execute([$sy, $lvl, "Tuition Fee", ""]);
                        $tuition_fee_elem = $result -> fetch(PDO::FETCH_ASSOC)['amount'];

                        // Student Insurance
                        $sql_insurance = "SELECT amount FROM accounting.tuition WHERE sy1 = ? AND level = ? AND fees_name = ? AND spn = ?";
            
                        $result = $pdo -> prepare($sql_insurance);
                        $result -> execute([$sy, $lvl, $insrance_name, ""]);
                        $insurance_fee = $result -> fetch(PDO::FETCH_ASSOC)['amount'];

                        // MISC fees
                        $sql_misc = "SELECT SUM(amount) as misc_sum FROM accounting.misc_fees WHERE sy1 = ? AND level = ? AND spn = ?";
            
                        $result = $pdo -> prepare($sql_misc);
                        $result -> execute([$sy, $lvl, ""]);
                        $misc_elem = $result -> fetch(PDO::FETCH_ASSOC)['misc_sum'];

                        // Other Fees
                        $sql_of = "SELECT fees, SUM(amount) as ofamt FROM other_fees WHERE sy1 = ? 
                        AND fees != 'Google Workspace and Worksheets (Grade 7 to Grade ' 
                        AND fees != 'Student Publication (Senior High)' 
                        AND fees != 'Student Publication (Grade 4 to Junior High)' 
                        AND fees != 'Community Outreach'
                        AND fees != 'Energy Fee'
                        AND fees != 'Student Council'
                        AND fees != 'Foreign Student Fee'
                        AND fees != 'Prime Math (Grade 1 to Grade 6)'
                        AND fees != 'Convenience Fee (For Installment)'  
                        AND fees != 'Prime English (Kinder to Grade 6)'  
                        AND fees != 'Prime Math (Kinder)'  ";
        
                        $result = $pdo -> prepare($sql_of);
                        $result -> execute([$sy]);
                        $otherfees = $result -> fetch(PDO::FETCH_ASSOC)['ofamt'];

                        $total = $tuition_fee_elem + $insurance_fee + $misc_elem + $otherfees;  

                    }
                    if($lvl == "Kinder 1" || $lvl == "Kinder 2"){

                        // Tuition Fee
                        $sql_tuition = "SELECT amount FROM accounting.tuition WHERE sy1 = ? AND level = ?  AND fees_name = ? AND spn = ?";
        
                        $result = $pdo -> prepare($sql_tuition);
                        $result -> execute([$sy, $lvl, "Tuition Fee", ""]);
                        $tuition_fee_elem = $result -> fetch(PDO::FETCH_ASSOC)['amount'];

                        // Student Insurance
                        $sql_insurance = "SELECT amount FROM accounting.tuition WHERE sy1 = ? AND level = ? AND fees_name = ? AND spn = ?";
            
                        $result = $pdo -> prepare($sql_insurance);
                        $result -> execute([$sy, $lvl, $insrance_name, ""]);
                        $insurance_fee = $result -> fetch(PDO::FETCH_ASSOC)['amount'];

                        // MISC fees
                        $sql_misc = "SELECT SUM(amount) as misc_sum FROM accounting.misc_fees WHERE sy1 = ? AND level = ? AND spn = ?";
            
                        $result = $pdo -> prepare($sql_misc);
                        $result -> execute([$sy, $lvl, ""]);
                        $misc_elem = $result -> fetch(PDO::FETCH_ASSOC)['misc_sum'];

                        // Other Fees
                        $sql_of = "SELECT fees, SUM(amount) as ofamt FROM other_fees WHERE sy1 = ? 
                        AND fees != 'Google Workspace and Worksheets (Grade 7 to Grade ' 
                        AND fees != 'Student Publication (Senior High)' 
                        AND fees != 'Student Publication (Grade 4 to Junior High)' 
                        AND fees != 'Community Outreach'
                        AND fees != 'Energy Fee'
                        AND fees != 'Student Council'
                        AND fees != 'Foreign Student Fee'
                        AND fees != 'Prime Math (Grade 1 to Grade 6)'
                        AND fees != 'Convenience Fee (For Installment)'  ";
        
                        $result = $pdo -> prepare($sql_of);
                        $result -> execute([$sy]);
                        $otherfees = $result -> fetch(PDO::FETCH_ASSOC)['ofamt'];

                        $total = $tuition_fee_elem + $insurance_fee + $misc_elem + $otherfees;

                    }elseif($lvl == "Grade 1" || $lvl == "Grade 2" || $lvl == "Grade 3"){

                        // Tuition Fee
                        $sql_tuition = "SELECT amount FROM accounting.tuition WHERE sy1 = ? AND level = ?  AND fees_name = ? AND spn = ?";
        
                        $result = $pdo -> prepare($sql_tuition);
                        $result -> execute([$sy, $lvl, "Tuition Fee", ""]);
                        $tuition_fee_elem = $result -> fetch(PDO::FETCH_ASSOC)['amount'];

                        // Student Insurance
                        $sql_insurance = "SELECT amount FROM accounting.tuition WHERE sy1 = ? AND level = ? AND fees_name = ? AND spn = ?";
            
                        $result = $pdo -> prepare($sql_insurance);
                        $result -> execute([$sy, $lvl, $insrance_name, ""]);
                        $insurance_fee = $result -> fetch(PDO::FETCH_ASSOC)['amount'];

                        // MISC fees
                        $sql_misc = "SELECT SUM(amount) as misc_sum FROM accounting.misc_fees WHERE sy1 = ? AND level = ? AND spn = ?";
            
                        $result = $pdo -> prepare($sql_misc);
                        $result -> execute([$sy, $lvl, ""]);
                        $misc_elem = $result -> fetch(PDO::FETCH_ASSOC)['misc_sum'];

                        // Other Fees
                        $sql_of = "SELECT fees, SUM(amount) as ofamt FROM other_fees WHERE sy1 = ? 
                        AND fees != ? 
                        AND fees != ? 
                        AND fees != ? 
                        AND fees != ?
                        AND fees != ?
                        AND fees != ?
                        AND fees != ?
                        AND fees != ?
                        ";
        
                        $result = $pdo -> prepare($sql_of);
                        $result -> execute([$sy, "Google Workspace and Worksheets (Grade 7 to Grade ", "Student Publication (Grade 4 to Junior High)", "Student Publication (Senior High)", "Community Outreach", "Energy Fee (Kindergarten)", "Foreign Student Fee", "Convenience Fee (For Installment)", "Prime Math (Kinder)"]);
                        $otherfees = $result -> fetch(PDO::FETCH_ASSOC)['ofamt'];

                        $total = $tuition_fee_elem + $insurance_fee + $misc_elem + $otherfees;

                    }elseif($lvl == "Grade 4" || $lvl == "Grade 5"){

                        // Tuition Fee
                        $sql_tuition = "SELECT amount FROM accounting.tuition WHERE sy1 = ? AND level = ?  AND fees_name = ? AND spn = ?";
        
                        $result = $pdo -> prepare($sql_tuition);
                        $result -> execute([$sy, $lvl, "Tuition Fee", ""]);
                        $tuition_fee_elem = $result -> fetch(PDO::FETCH_ASSOC)['amount'];

                        // Student Insurance
                        $sql_insurance = "SELECT amount FROM accounting.tuition WHERE sy1 = ? AND level = ? AND fees_name = ? AND spn = ?";
            
                        $result = $pdo -> prepare($sql_insurance);
                        $result -> execute([$sy, $lvl, $insrance_name, ""]);
                        $insurance_fee = $result -> fetch(PDO::FETCH_ASSOC)['amount'];

                        // MISC fees
                        $sql_misc = "SELECT SUM(amount) as misc_sum FROM accounting.misc_fees WHERE sy1 = ? AND level = ? AND spn = ?";
            
                        $result = $pdo -> prepare($sql_misc);
                        $result -> execute([$sy, $lvl, ""]);
                        $misc_elem = $result -> fetch(PDO::FETCH_ASSOC)['misc_sum'];

                        // Other Fees
                        $sql_of = "SELECT fees, SUM(amount) as ofamt FROM other_fees WHERE sy1 = ? 
                        AND fees != ? 
                        AND fees != ? 
                        AND fees != ? 
                        AND fees != ?
                        AND fees != ?
                        AND fees != ?
                        ";
        
                        $result = $pdo -> prepare($sql_of);
                        $result -> execute([$sy, "Google Workspace and Worksheets (Grade 7 to Grade ", "Student Publication (Senior High)", "Energy Fee (Kindergarten)", "Foreign Student Fee", "Convenience Fee (For Installment)", "Prime Math (Kinder)"]);
                        $otherfees = $result -> fetch(PDO::FETCH_ASSOC)['ofamt'];

                        $total = $tuition_fee_elem + $insurance_fee + $misc_elem + $otherfees;

                    }elseif($lvl == "Grade 6"){

                        // Tuition Fee
                        $sql_tuition = "SELECT amount FROM accounting.tuition WHERE sy1 = ? AND level = ?  AND fees_name = ? AND spn = ?";
        
                        $result = $pdo -> prepare($sql_tuition);
                        $result -> execute([$sy, $lvl, "Tuition Fee", ""]);
                        $tuition_fee_elem = $result -> fetch(PDO::FETCH_ASSOC)['amount'];

                        // Student Insurance
                        $sql_insurance = "SELECT amount FROM accounting.tuition WHERE sy1 = ? AND level = ? AND fees_name = ? AND spn = ?";
            
                        $result = $pdo -> prepare($sql_insurance);
                        $result -> execute([$sy, $lvl, $insrance_name, ""]);
                        $insurance_fee = $result -> fetch(PDO::FETCH_ASSOC)['amount'];

                        // MISC fees
                        $sql_misc = "SELECT SUM(amount) as misc_sum FROM accounting.misc_fees WHERE sy1 = ? AND level = ? AND spn = ?";
            
                        $result = $pdo -> prepare($sql_misc);
                        $result -> execute([$sy, $lvl, ""]);
                        $misc_elem = $result -> fetch(PDO::FETCH_ASSOC)['misc_sum'];

                        // Other Fees
                        $sql_of = "SELECT fees, SUM(amount) as ofamt FROM other_fees WHERE sy1 = ? 
                        AND fees != ? 
                        AND fees != ? 
                        AND fees != ? 
                        AND fees != ?
                        AND fees != ?
                        AND fees != ?
                        ";
        
                        $result = $pdo -> prepare($sql_of);
                        $result -> execute([$sy, "Google Workspace and Worksheets (Grade 7 to Grade ", "Student Publication (Senior High)", "Energy Fee (Kindergarten)", "Foreign Student Fee", "Convenience Fee (For Installment)", "Prime Math (Kinder)"]);
                        $otherfees = $result -> fetch(PDO::FETCH_ASSOC)['ofamt'];

                        $total = $tuition_fee_elem + $insurance_fee + $misc_elem + $otherfees;

                    }elseif($lvl == "Grade 7" || $lvl == "Grade 8"){

                        // Tuition Fee
                        $sql_tuition = "SELECT amount FROM accounting.tuition WHERE sy1 = ? AND level = ?  AND fees_name = ? AND spn = ?";
        
                        $result = $pdo -> prepare($sql_tuition);
                        $result -> execute([$sy, $lvl, "Tuition Fee", ""]);
                        $tuition_fee_elem = $result -> fetch(PDO::FETCH_ASSOC)['amount'];

                        // Student Insurance
                        $sql_insurance = "SELECT amount FROM accounting.tuition WHERE sy1 = ? AND level = ? AND fees_name = ? AND spn = ?";
            
                        $result = $pdo -> prepare($sql_insurance);
                        $result -> execute([$sy, $lvl, $insrance_name, ""]);
                        $insurance_fee = $result -> fetch(PDO::FETCH_ASSOC)['amount'];

                        // MISC fees
                        $sql_misc = "SELECT SUM(amount) as misc_sum FROM accounting.misc_fees WHERE sy1 = ? AND level = ? AND spn = ?";
            
                        $result = $pdo -> prepare($sql_misc);
                        $result -> execute([$sy, $lvl, ""]);
                        $misc_elem = $result -> fetch(PDO::FETCH_ASSOC)['misc_sum'];

                        // Other Fees
                        $sql_of = "SELECT fees, SUM(amount) as ofamt FROM other_fees WHERE sy1 = ? 
                        AND fees != ? 
                        AND fees != ? 
                        AND fees != ? 
                        AND fees != ?
                        AND fees != ?
                        AND fees != ?
                        AND fees != ?
                        AND fees != ?
                        ";
        
                        $result = $pdo -> prepare($sql_of);
                        $result -> execute([$sy, "Google Workspace and Worksheets (Nursery to Grade ", "Student Publication (Senior High)", "Energy Fee (Kindergarten)", "Foreign Student Fee", "Convenience Fee (For Installment)", "Prime Math (Kinder)", "Prime English (Kinder to Grade 6)", "Prime Math (Grade 1 to Grade 6)"]);
                        $otherfees = $result -> fetch(PDO::FETCH_ASSOC)['ofamt'];

                        $total = $tuition_fee_elem + $insurance_fee + $misc_elem + $otherfees;

                    }elseif($lvl == "Grade 9"){

                        // Tuition Fee
                        $sql_tuition = "SELECT amount FROM accounting.tuition WHERE sy1 = ? AND level = ?  AND fees_name = ? AND spn = ?";
        
                        $result = $pdo -> prepare($sql_tuition);
                        $result -> execute([$sy, $lvl, "Tuition Fee", ""]);
                        $tuition_fee_elem = $result -> fetch(PDO::FETCH_ASSOC)['amount'];

                        // Student Insurance
                        $sql_insurance = "SELECT amount FROM accounting.tuition WHERE sy1 = ? AND level = ? AND fees_name = ? AND spn = ?";
            
                        $result = $pdo -> prepare($sql_insurance);
                        $result -> execute([$sy, $lvl, $insrance_name, ""]);
                        $insurance_fee = $result -> fetch(PDO::FETCH_ASSOC)['amount'];

                        // MISC fees
                        $sql_misc = "SELECT SUM(amount) as misc_sum FROM accounting.misc_fees WHERE sy1 = ? AND level = ? AND spn = ?";
            
                        $result = $pdo -> prepare($sql_misc);
                        $result -> execute([$sy, $lvl, ""]);
                        $misc_elem = $result -> fetch(PDO::FETCH_ASSOC)['misc_sum'];

                        // Other Fees
                        $sql_of = "SELECT fees, SUM(amount) as ofamt FROM other_fees WHERE sy1 = ? 
                        AND fees != ? 
                        AND fees != ? 
                        AND fees != ? 
                        AND fees != ?
                        AND fees != ?
                        AND fees != ?
                        AND fees != ?
                        AND fees != ?
                        ";
        
                        $result = $pdo -> prepare($sql_of);
                        $result -> execute([$sy, "Google Workspace and Worksheets (Nursery to Grade ", "Student Publication (Senior High)", "Energy Fee (Kindergarten)", "Foreign Student Fee", "Convenience Fee (For Installment)", "Prime Math (Kinder)", "Prime English (Kinder to Grade 6)", "Prime Math (Grade 1 to Grade 6)"]);
                        $otherfees = $result -> fetch(PDO::FETCH_ASSOC)['ofamt'];

                        $total = $tuition_fee_elem + $insurance_fee + $misc_elem + $otherfees;

                    }elseif($lvl == "Grade 10"){

                        // Tuition Fee
                        $sql_tuition = "SELECT amount FROM accounting.tuition WHERE sy1 = ? AND level = ?  AND fees_name = ? AND spn = ?";
        
                        $result = $pdo -> prepare($sql_tuition);
                        $result -> execute([$sy, $lvl, "Tuition Fee", ""]);
                        $tuition_fee_elem = $result -> fetch(PDO::FETCH_ASSOC)['amount'];

                        // Student Insurance
                        $sql_insurance = "SELECT amount FROM accounting.tuition WHERE sy1 = ? AND level = ? AND fees_name = ? AND spn = ?";
            
                        $result = $pdo -> prepare($sql_insurance);
                        $result -> execute([$sy, $lvl, $insrance_name, ""]);
                        $insurance_fee = $result -> fetch(PDO::FETCH_ASSOC)['amount'];

                        // MISC fees
                        $sql_misc = "SELECT SUM(amount) as misc_sum FROM accounting.misc_fees WHERE sy1 = ? AND level = ? AND spn = ?";
            
                        $result = $pdo -> prepare($sql_misc);
                        $result -> execute([$sy, $lvl, ""]);
                        $misc_elem = $result -> fetch(PDO::FETCH_ASSOC)['misc_sum'];

                        // Other Fees
                        $sql_of = "SELECT fees, SUM(amount) as ofamt FROM other_fees WHERE sy1 = ? 
                        AND fees != ? 
                        AND fees != ? 
                        AND fees != ? 
                        AND fees != ?
                        AND fees != ?
                        AND fees != ?
                        AND fees != ?
                        AND fees != ?
                        ";
        
                        $result = $pdo -> prepare($sql_of);
                        $result -> execute([$sy, "Google Workspace and Worksheets (Nursery to Grade ", "Student Publication (Senior High)", "Energy Fee (Kindergarten)", "Foreign Student Fee", "Convenience Fee (For Installment)", "Prime Math (Kinder)", "Prime English (Kinder to Grade 6)", "Prime Math (Grade 1 to Grade 6)"]);
                        $otherfees = $result -> fetch(PDO::FETCH_ASSOC)['ofamt'];

                        $total = $tuition_fee_elem + $insurance_fee + $misc_elem + $otherfees;

                    }elseif($lvl == "Grade 11"){

                        // Tuition Fee
                        $sql_tuition = "SELECT amount FROM accounting.tuition_shs WHERE sy1 = ? AND level = ?  AND fees_name = ? AND spn = ?";
        
                        $result = $pdo -> prepare($sql_tuition);
                        $result -> execute([$sy, $lvl, "Tuition Fee", ""]);
                        $tuition_fee_shs = $result -> fetch(PDO::FETCH_ASSOC)['amount'];

                        // Student Insurance SHS
                        $sql_insurance_shs = "SELECT amount FROM accounting.tuition_shs WHERE sy1 = ? AND level = ? AND fees_name = ? AND spn = ?";
        
                        $result = $pdo -> prepare($sql_insurance_shs);
                        $result -> execute([$sy, $lvl, $insrance_name, ""]);
                        $insurance_fee_shs = $result -> fetch(PDO::FETCH_ASSOC)['amount'];

                        // MISC fees SHS
                        $sql_misc = "SELECT SUM(amount) as shsmsc FROM accounting.misc_fees_shs WHERE sy1 = ? AND level = ? AND spn = ? AND amount > ? AND major = ?";
                    
                        $result = $pdo -> prepare($sql_misc);
                        $result -> execute([$sy, $lvl, "", 0, "STEM"]);
                        $misc_shs = $result -> fetch(PDO::FETCH_ASSOC)['shsmsc'];

                        // Other Fees
                        $sql_of = "SELECT fees, SUM(amount) as ofamt FROM other_fees WHERE sy1 = ? 
                        AND fees != ? 
                        AND fees != ? 
                        AND fees != ? 
                        AND fees != ?
                        AND fees != ?
                        AND fees != ?
                        AND fees != ?
                        AND fees != ?
                        ";
        
                        $result = $pdo -> prepare($sql_of);
                        $result -> execute([$sy, "Google Workspace and Worksheets (Nursery to Grade ", "Student Publication (Grade 4 to Junior High)", "Energy Fee (Kindergarten)", "Foreign Student Fee", "Convenience Fee (For Installment)", "Prime Math (Kinder)", "Prime English (Kinder to Grade 6)", "Prime Math (Grade 1 to Grade 6)"]);
                        $otherfees = $result -> fetch(PDO::FETCH_ASSOC)['ofamt'];

                        $total = $tuition_fee_elem + $insurance_fee + $misc_elem + $otherfees;

                    }elseif($lvl == "Grade 12"){

                        // Tuition Fee
                        $sql_tuition = "SELECT amount FROM accounting.tuition_shs WHERE sy1 = ? AND level = ?  AND fees_name = ? AND spn = ?";
        
                        $result = $pdo -> prepare($sql_tuition);
                        $result -> execute([$sy, $lvl, "Tuition Fee", ""]);
                        $tuition_fee_shs = $result -> fetch(PDO::FETCH_ASSOC)['amount'];

                        // Student Insurance SHS
                        $sql_insurance_shs = "SELECT amount FROM accounting.tuition_shs WHERE sy1 = ? AND level = ? AND fees_name = ? AND spn = ?";
        
                        $result = $pdo -> prepare($sql_insurance_shs);
                        $result -> execute([$sy, $lvl, $insrance_name, ""]);
                        $insurance_fee_shs = $result -> fetch(PDO::FETCH_ASSOC)['amount'];

                        // MISC fees SHS
                        $sql_misc_g12 = "SELECT SUM(amount) as shsmsc12 FROM accounting.misc_fees_shs WHERE sy1 = ? AND level = ? AND spn = ? AND major = ?";
                    
                        $result = $pdo -> prepare($sql_misc_g12);
                        $result -> execute([$sy, "Grade 12", "", "STEM"]);
                        $misc_shs12 = $result -> fetch(PDO::FETCH_ASSOC)['shsmsc12'];
                        // print_r($misc_shs12);

                        // Other Fees
                        $sql_of = "SELECT fees, SUM(amount) as ofamt FROM other_fees WHERE sy1 = ? 
                        AND fees != ? 
                        AND fees != ? 
                        AND fees != ? 
                        AND fees != ?
                        AND fees != ?
                        AND fees != ?
                        AND fees != ?
                        AND fees != ?
                        ";
        
                        $result = $pdo -> prepare($sql_of);
                        $result -> execute([$sy, "Google Workspace and Worksheets (Nursery to Grade ", "Student Publication (Grade 4 to Junior High)", "Energy Fee (Kindergarten)", "Foreign Student Fee", "Convenience Fee (For Installment)", "Prime Math (Kinder)", "Prime English (Kinder to Grade 6)", "Prime Math (Grade 1 to Grade 6)"]);
                        $otherfees = $result -> fetch(PDO::FETCH_ASSOC)['ofamt'];

                        $total = $tuition_fee_elem + $insurance_fee + $misc_elem + $otherfees;

                    }

                    // Get discounts / scholarship
                    // Convenience fees SHS
                    $sql_exempt = "SELECT amount FROM accounting.otherfees_exempt WHERE sy1 = ? AND spn = ? AND otherfees_name = ? ";
                    
                    $result = $pdo -> prepare($sql_exempt);
                    $result -> execute([$sy, $spn, "Convenience Fee (For Installment)"]);
                    $exempt_con = $result -> fetch(PDO::FETCH_ASSOC)['amount'];

                    if($exempt_con == ""){
                        $convenience = 300;
                    }

                    // Convenience fees SHS
                    $sql_exempt_forg = "SELECT amount FROM accounting.otherfees_exempt WHERE sy1 = ? AND spn = ? AND otherfees_name = ? ";
                    
                    $result = $pdo -> prepare($sql_exempt_forg);
                    $result -> execute([$sy, $spn, "Foreign Student Fee"]);
                    $exempt_forg = $result -> fetch(PDO::FETCH_ASSOC)['amount'];

                    if($exempt_forg == ""){
                        $foreigner = 2500;
                    }


                    // Discounts
                    $sql_discount = "SELECT scholarship_name, amount FROM accounting.scholars WHERE sy1 = ? AND spn = ? AND scholarship_name != ? ";
                    
                    $result = $pdo -> prepare($sql_discount);
                    $result -> execute([$sy, $spn, ""]);
                    $discount = $result -> fetchAll(PDO::FETCH_ASSOC);

                    // print_r($discount);
                    

                    // Net Total
                    $total_plus_exempts = $total + $convenience + $foreigner;


                    // Payments
                    if($lvl == "Grade 11" || $lvl == "Grade 12"){

                        $sql_payments = "SELECT COUNT(orno) as numofpayments, orno, cash, paid_date, SUM(cash) as amtpd FROM accounting.paid_shs WHERE spn = ? AND sy1 = ? ORDER BY paid_date ASC";
                    
                        $result = $pdo -> prepare($sql_payments);
                        $result -> execute([$spn, $sy]);
                        $payments = $result -> fetchAll(PDO::FETCH_ASSOC);
                        
                    }else{

                        $sql_payments = "SELECT COUNT(orno) as numofpayments, orno, cash, paid_date, SUM(cash) as amtpd FROM accounting.paid WHERE spn = ? AND sy1 = ? ORDER BY paid_date ASC";
                    
                        $result = $pdo -> prepare($sql_payments);
                        $result -> execute([$spn, $sy]);
                        $payments = $result -> fetchAll(PDO::FETCH_ASSOC);
                        // print_r($payments);
                    }

                    // Calculate Balance
                    
                    
            ?>
                    <tr>
                    <th scope="row"><?=$count;?></th>
                    <td><?=strtoupper($name);?></td>
                    <td><?=$lvl;?></td>
                    <td><?php echo $tuition_fee_elem == "" ? number_format($tuition_fee_shs, 2) : number_format($tuition_fee_elem, 2); ?></td>
                    <!-- <td><?php echo $insurance_fee == "" ? $insurance_fee_shs : $insurance_fee; ?></td> -->
                    <td><?php if($lvl != "Grade 11" && $lvl != "Grade 12"){ echo number_format($misc_elem, 2); }elseif($lvl == "Grade 11") { echo number_format($misc_shs, 2); }elseif($lvl == "Grade 12") { echo number_format($misc_shs12, 2); } ?></td>
                    <td><?php echo number_format($otherfees + $insurance_fee, 2); ?></td>
                    <td><?php echo number_format($total, 2); ?></td>
                    <td><?php echo number_format($convenience, 2); ?></td>
                    <td><?php echo number_format($foreigner, 2); ?></td>
                    <td><?php 
                    $discount_total_amount = 0;

                    foreach($discount as $d){
                    $dis_name = $d['scholarship_name'];
                    $dis_indiv_amt = $d['amount'];
                     
                    $discount_total_amount+= $dis_indiv_amt;
                    echo $dis_name.' - '. number_format($dis_indiv_amt, 2) .'<br>';

                    }?></td>
                    <td><?php echo number_format($net_total = $total_plus_exempts -  $discount_total_amount, 2); ?></td>
                    <td class="text-center">
                        <table class="text-center">
                            <thead>
                                <tr>
                                    <td>No. of Payments</td>
                                    <td>Total Payment</td>
                                </tr>
                            </thead>
                            <tbody>
                        <?php foreach($payments as $p){ 
                            $paycount = $p['numofpayments'];
                            $sumpayments = $p['amtpd'];
                        ?>

                            <tr>
                                <td><?php echo $paycount ?></td>
                                <td><?php echo number_format($sumpayments, 2) ?></td>
                            </tr>
        
                        <?php } ?>
                            </tbody>
                        </table>
                    </td>
                    <td><?php echo number_format($balance = $net_total - $sumpayments, 2); ?></td>
                    <td>
                        <?php 
                            if($balance == 0){
                                // Zero Balance
                                echo "<div class=\"alert alert-success\" role=\"alert\">
                                    No Balance
                                    </div>";
                            }elseif($balance < 0){
                                // Over payment
                                echo "<div class=\"alert alert-warning\" role=\"alert\">
                                    Over Payment
                                    </div>";
                            }
                            elseif($balance > 0){
                                // Balance
                                echo "<div class=\"alert alert-danger\" role=\"alert\">
                                    Remaining Bal
                                    </div>";
                            }
                        ?>
                    </td>
                    </tr>
                <?php } ?>

            </tbody>
            </table>
        </div>
    </div>


<?php 
  include "/includes/footer.inc.php";
?>