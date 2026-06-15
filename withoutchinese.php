<?php 

 include "includes/head.inc.php";
 include "includes/nav.inc.php";

?> 

    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-content pb-0">
                    
                    <header class="masthead mt-0 pt-5">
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

                    <section style="margin: 0px;">
                        <?php
                        
                            $sy = null;

                            if(isset($_POST['submit'])){

                                if($_POST['sy'] == null){

                                    echo "<div class=\"text-center alert alert-primary alert-dismissible fade show\" role=\"alert\">".
                                    "<button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Close\"></button>".
                                    "<strong>Empty School Year!</strong> Please enter school year.".
                                    "</div>";

                                }else{
                                    $sy = $_POST['sy'];
                                }
                            
                            }

                            $sql = "SELECT m.spn, m.firstname, m.lastname, m.middlename, m.level, m.schoolyear
                            FROM student_records.masterlist m
                            INNER JOIN student_records.student s ON m.spn = s.spn
                            WHERE schoolyear = ? AND s.chinesename = ''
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
                            // $res = $accounting_db->execute($sql,[$sy],PDO::FETCH_ASSOC);
                            // $students = $res->fetchAll();

                            $res = $pdo -> prepare($sql);
                            $res -> execute([$sy]);
                            $students = $res -> fetchAll(PDO::FETCH_ASSOC);
                        ?>

                        <div class="container">
                                <div class="row pt-0" id="printarea">
                                <?php if(!empty($sy)){ $sy2 = $sy+1?>
                                    <h3 class="text-center pt-3">Students' without Chinese Names</h3>
                                    <figure class="text-center" >
                                            <blockquote class="blockquote" style="font-size: 12px;">
                                                <p><b>- <?php echo $sy.' - '.$sy2; ?> -</b></p>
                                            </blockquote>
                                        </figure>
                                    <table class="table table-sm table-hover table-bordered text-center table-striped" style="font-size: 12px; align-self: center;">
                                        <thead>
                                            <tr>
                                            <th scope="col">No.</th>
                                            <th scope="col">SPN</th>
                                            <th scope="col">Name</th>
                                            <th scope="col">Grade Level</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // print_r($students);
                                             $count = 0; foreach ($students as $s) { 
                                                $count++;
                                                ?>
                                                <tr>
                                                <th scope="row"><?php echo $count; ?></th>
                                                <td id="spn"><?php echo $s['spn']; ?></td>
                                                <td id="fname"><?php echo $s['lastname'] .', '. $s['firstname'] .''. $s['middlename']; ?></td>
                                                <td id="lvl"><?php echo $s['level']; ?></td>
                                               </tr>
                                                
                                            <?php } ?>
                                        </tbody>
                                    </table>

                                <?php } ?>

                            </div>
                        </div>

                    </section>

                </div>
            </div>
        </div>
    </div>


<?php 
  include "includes/footer.inc.php";
?>