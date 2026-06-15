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
                                        <input type="text" class="form-control" name="sy" placeholder="School Year" autocomplete="on" id="sy">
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
            $sy1 = null;

            if(isset($_POST['submit']))
            {
                if($_POST['sy'] == null){

                    echo "<div class=\"text-center alert alert-primary alert-dismissible fade show\" role=\"alert\">".
                    "<button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Close\"></button>".
                    "<strong>Empty School Year!</strong> Please enter school year.".
                    "</div>";

                }else{
                    $sy1 = $_POST['sy'];
                }
                
            }

            $sql = "SELECT spn, firstname, lastname, middlename, level FROM accounting.paid WHERE sy1 = ? AND full_payment = ?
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
            $result -> execute([$sy1, 1]);
            $full_students = $result -> fetchAll(PDO::FETCH_ASSOC);

            $sql = "SELECT spn, firstname, lastname, middlename, level FROM accounting.paid_shs WHERE sy1 = ? AND full_payment = ?
                                    ORDER BY CASE
                                        WHEN level = 'Grade 11' then 14
                                        WHEN level = 'Grade 12' then 15
                                    END ASC";
            $result = $pdo -> prepare($sql);
            $result -> execute([$sy1, 1]);
            $full_shs_students = $result -> fetchAll(PDO::FETCH_ASSOC); 

            $all_full_students = array_merge($full_students, $full_shs_students);

            // print_r($full_students);

        ?>


        <div class="container">
            <div class="row" id="printarea">
                <?php
                    if($sy1 == null){
                        // echo "<h3 class=\"text-center pt-3\">-- No Results --</h3>";
                    }else{
                ?>
                <h3 class="text-center pt-3">Fully Paid Students</h3>
                
                <table class="table table-sm table-hover table-bordered text-center mx-auto" style="font-size: 12px; align-self: center;">
                    <thead>
                        <tr>
                            <th scope="col">No.</th>
                            <th scope="col">spn</th>
                            <th scope="col">Student Name</th>
                            <th scope="col">Level</th>
    
                            </tr>
                    </thead>

                    <tbody>
                        <?php $count = 0; foreach($all_full_students as $s) { $count++; ?>
                        <tr>
                            <td><?php echo $count; ?></td>
                            <td><?php echo $s['spn']; ?></td>
                            <td align="left"><?php echo $s['lastname'] .', '. $s['firstname'].''.$s['middlename']; ?></td>
                            <td><?php echo $s['level']; ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                    <?php } ?>
            </div>
        </div>     


<?php 
  include "/includes/footer.inc.php";
?>