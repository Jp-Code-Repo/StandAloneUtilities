<?php 
    require_once "includes/head.inc.php";
    require_once "includes/nav.inc.php";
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

                    <?php


                        function isSectionValid( $gradeLevel, $strand, $section) {
                            $gradeLevel = strtoupper(trim($gradeLevel));
                            $strand = strtoupper(trim($strand));
                            $section = strtoupper(trim($section));

                            // Define valid sections per (grade + strand)
                            $validSections = [
                                'GRADE 11' => [
                                    'STEM' => ['POLARIS', 'PROCYON'],
                                    'ABM'  => ['POLLUX - ABM'],
                                    'HUMSS' => ['POLLUX - HUMSS'],
                                ],
                                'GRADE 12' => [
                                    'STEM' => ['ALPHARD', 'ANTARES'],
                                    'ABM'  => ['ALTAIR - ABM'],
                                    'HUMSS' => ['ALTAIR - HUMSS'],
                                ],
                            ];

                            // Check if strand and section are valid for the grade
                             return in_array($section, isset($validSections[$gradeLevel][$strand]) ? $validSections[$gradeLevel][$strand] : []);
                        }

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

                            $sql = "SELECT spn, lastname, firstname, middlename, level, major, section 
                                    FROM student_records.masterlist 
                                    WHERE schoolyear = ? AND level IN ('Grade 11', 'Grade 12') 

                                    ORDER BY
                                        CASE
                                            WHEN level = 'Grade 11' THEN
                                                CASE 
                                                    WHEN major = 'STEM' THEN 1
                                                    WHEN major = 'ABM' THEN 2
                                                    WHEN major = 'HUMSS' THEN 3
                                                END
                                            WHEN level = 'Grade 12' THEN
                                                CASE 
                                                    WHEN major = 'STEM' THEN 4
                                                    WHEN major = 'ABM' THEN 5
                                                    WHEN major = 'HUMSS' THEN 6
                                                END
                                        END
                                    
                                    ";

                            $res = $pdo -> prepare($sql);
                            $res -> execute([$sy]);
                            $students = $res -> fetchAll(PDO::FETCH_ASSOC);

                            // echo "<pre>";
                            // print_r($students);
                            // echo "</pre>";
                        ?>

                    <section style="margin: 0px;">
                        

                        <div class="container">
                                <div class="row pt-0" id="printarea">
                                <?php if(!empty($sy)){ $sy2 = $sy+1?>
                                    <h3 class="text-center pt-3">Students' STRAND vs SECTION</h3>
                                    <figure class="text-center" >
                                            <blockquote class="blockquote" style="font-size: 12px;">
                                                <p>SY <?php echo $sy.' - '.$sy2; ?> <br><b>Senior High School</b></p>
                                            </blockquote>
                                        </figure>
                                    <table class="table table-sm table-hover table-bordered text-center table-striped" style="font-size: 12px; align-self: center;">
                                        <thead>
                                            <tr>
                                            <th scope="col">No.</th>
                                            <!-- <th scope="col">SPN</th> -->
                                            <th scope="col">Name</th>
                                            <th scope="col">Grade Level</th>
                                            <th scope="col">STRAND</th>
                                            <th scope="col">SECTION</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // print_r($students);
                                             $count = 0; foreach ($students as $s) { 
                                                $count++;
                                                $bgABM = "table-warning";
                                                $bgSTEM = "table-success";
                                                $bgHUMSS = "table-info";

                                                if($s['major'] == "STEM"){
                                                    $strandHighLight = $bgSTEM;
                                                }elseif($s['major'] == "ABM"){
                                                    $strandHighLight = $bgABM;
                                                }elseif($s['major'] == "HUMSS"){
                                                    $strandHighLight = $bgHUMSS;
                                                }

                                                $isCorrect = "";

                                                if (!isSectionValid($s['level'], $s['major'], $s['section'])) {
                                                    $isCorrect = "table-danger";
                                                } else {
                                                    $isCorrect = "table-success";
                                                }

                                                ?>
                                                <tr>
                                                <th scope="row"><?php echo $count; ?></th>
                                                <!-- <th scope="row"><?php echo $s['spn']; ?></th> -->
                                                <td><?php echo $s['lastname'] .', '. $s['firstname'] .''. $s['middlename']; ?></td>
                                                <td><?php echo $s['level']; ?></td>
                                                <td class="<?php echo $strandHighLight  ?>"><?php echo $s['major']; ?></td>
                                                <td class="<?php echo $isCorrect ?>"><?php echo $s['section'] ?  : "No Section"; ?></td>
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