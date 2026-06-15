<?php 

    require_once "/includes/head.inc.php";
    require_once "/includes/nav.inc.php";

    $sy = "";
    $discount = "";
    
?>

    <div class="container mt-5 pt-5">
        <div class="jumbotron">
        <h1 class="display-6">Hello, welcome!</h1>
        <p class="lead">
            <ol>
                <li>Select SY and click "SET"</li>
                <li>Select for scholarship</li>
                <li>Click "Search"</li>
            </ol>
        </p>
        <hr class="my-4">
 
        </div>
    </div>

<!-- Form -->
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
            <div class="page-content pb-0">
                    
                    <header class="masthead">
                        <div class="container">
                            <div class="row align-items-center">
                                <form class="row g-3" method="POST">
                                    <div class="col-2">
                                        <select class="form-select" name="sy" id="sy">
                                            <option selected>Select School Year</option>
                                            <option value="2017">2017</option>
                                            <option value="2018">2018</option>
                                            <option value="2019">2019</option>
                                            <option value="2020">2020</option>
                                            <option value="2021">2021</option>
                                            <option value="2022">2022</option>
                                            <option value="2023">2023</option>
                                        </select>
                                    </div>

                                    <div class="col-auto">
                                        <button type="submit" class="btn btn-primary mb-3" name="submitsy">Set</button>
                                    </div>
                                </form>

<?php

    if(isset($_POST['submitsy'])){

        $sy = $_POST['sy'];

        $sql_scholarship = "SELECT DISTINCT(scholarship_name) as scholarship FROM accounting.scholars WHERE sy1 = ? AND scholarship_name != ? ";

        $result1 = $pdo -> prepare($sql_scholarship);
        $result1 -> execute([$sy, ""]);
        $scholarships = $result1 -> fetchAll(PDO::FETCH_ASSOC);

        // echo "<pre>";
        // print_r($scholarships);
        // echo "</pre>";
    }

?>

                                <form class="row g-3" method="POST">
                                    <div class="col-4">
                                        <input type="text" id="sy" name="sy" value="<?php echo $sy; ?>" hidden>
                                        <select class="form-select" name="discount" id="discount">
                                            <option value="" selected>Select Scholarship</option>
                                        <?php   
                                            foreach($scholarships as $f) {

                                            $discount = $f['scholarship'];
                                        ?>
                                            <option value="<?php echo $discount; ?>"><?php echo $discount; ?></option>

                                        <?php } ?>
                                        </select>
                                    </div>

                                    <div class="col-auto">
                                        <button type="submit" class="btn btn-primary mb-3" name="submitfee">Search</button>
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
        $discount_selected = "";

        if(isset($_POST['submitfee']) && !$_POST['discount'] == ""){
            
            $discount_selected = $_POST['discount'];
            $sy = $_POST['sy'];

            $sql_scholars = "SELECT COUNT(spn) as numofstd, level FROM accounting.scholars WHERE scholarship_name = ? AND sy1 = ? GROUP BY level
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

            $result1 = $pdo -> prepare($sql_scholars);
            $result1 -> execute([$discount_selected, $sy]);
            $scholars = $result1 -> fetchAll(PDO::FETCH_ASSOC);


            $sql_scholars_list = "SELECT * FROM accounting.scholars WHERE scholarship_name = ?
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

            $result1 = $pdo -> prepare($sql_scholars_list);
            $result1 -> execute(["$discount_selected"]);
            $scholars_list = $result1 -> fetchAll(PDO::FETCH_ASSOC);
            // print_r($scholars_list);
    ?>      

    <div class="container">
        <div class="row mt-5"  id="printarea">
        <h3 class="text-center">No. of Beneficiaries of <?php echo $discount_selected; ?></h3>
        <table class="table table-hover mt-2">
        <thead>
            <tr>
            <th scope="col">Level</th>
            <th scope="col">Count</th>
            </tr>
        </thead>
            <tbody>

            <?php
                foreach($scholars as $s) {
                    $lvl = $s['level'];
                    $nob = $s['numofstd'];
            ?>

                <tr>
                <td><?= $lvl; ?></td>
                <td><?= $nob; ?></td>
                </tr>

            <?php } ?>

            </tbody>
        </table>

        <h3 class="text-center mt-3 pt-3">Detailed list of Beneficiaries</h3>
        <table class="table table-hover mt-2">
        <thead>
            <tr>
            <th scope="col">SPN</th>
            <th scope="col">Name</th>
            <th scope="col">Level</th>
            <th scope="col">Discount</th>
            <th scope="col">Amount</th>
            </tr>
        </thead>
            <tbody>


            <?php
                foreach($scholars_list as $std) {
                    $name = $std['lastname'] .', '. $std['firstname'] .' '. $std['middlename'];
                    $spn = $std['spn'];
                    $level = $std['level'];
                    $scho_name = $std['scholarship_name'];
                    $amt = $std['amount'];
            ?>

                <tr>
                <td><?= $spn; ?></td>
                <td><?= $name; ?></td>
                <td><?= $level; ?></td>
                <td><?= $scho_name; ?></td>
                <td><?= $amt; ?></td>
                </tr>
            

            <?php } ?>

            </tbody>
        </table>

        </div>
    </div>

<?php
    } else {

    }
?>

<?php 
  include "/includes/footer.inc.php";
?>