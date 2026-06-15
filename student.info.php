<?php 

 include "/includes/head.inc.php";
 include "/includes/nav.inc.php";

//   require_once 'accounting101/lib/scripts/php/controllers/classes/students.class.php';

//   $accounting_db = Registry::instantiate()->GET('accounting');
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

                            $sql = "SELECT spn, firstname, lastname, middlename, level, schoolyear, status FROM student_records.masterlist WHERE schoolyear = ? 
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

                        <div class="container-fluid">
                                <div class="row pt-0" id="printarea">
                                <?php if(!empty($sy)){ $sy2 = $sy+1?>
                                    <h3 class="text-center pt-3">Students' Information</h3>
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
                                            <!-- <th scope="col">Status</th> -->
                                            <th scope="col">Email</th>
                                            <th scope="col">Address</th>
                                            <th scope="col">Contact Person</th>
                                            <th scope="col">Cellphone</th>
                                            <th scope="col">Telephone</th>
                                            <th scope="col">Email Address</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $count = 0; foreach ($students as $s) { 
                                                $count++;

                                                $email_sql = "SELECT email FROM enrolmentportal.payment2023 WHERE spn = ?";
                                                // $email_res = $accounting_db->execute($email_sql,[$s['spn']],PDO::FETCH_ASSOC);
                                                // $email = $email_res->fetch();
                                                $email_res = $pdo -> prepare($email_sql);
                                                $email_res -> execute([$s['spn']]);
                                                $email = $email_res -> fetch(PDO::FETCH_ASSOC);

                                                
                                                $address_sql = "SELECT address FROM admission.address_info WHERE spn = ?";
                                                // $address_res = $accounting_db->execute($address_sql,[$s['spn']],PDO::FETCH_ASSOC);
                                                // $address = $address_res->fetch();
                                                $address_res = $pdo -> prepare($address_sql);
                                                $address_res -> execute([$s['spn']]);
                                                $address = $address_res -> fetch(PDO::FETCH_ASSOC);

                                                $contact_info_sql = "SELECT cellphone, telephone, emailadd, contact_person FROM admission.contact_info WHERE spn = ?";
                                                // $contact_info_res = $accounting_db->execute($contact_info_sql,[$s['spn']],PDO::FETCH_ASSOC);
                                                // $contact_info = $contact_info_res->fetch();
                                                $contact_info_res = $pdo -> prepare($contact_info_sql);
                                                $contact_info_res -> execute([$s['spn']]);
                                                $contact_info = $contact_info_res -> fetch(PDO::FETCH_ASSOC);

                                                //  print_r($address);
                                                ?>
                                                <tr>
                                                <th scope="row"><?php echo $count; ?></th>
                                                <td id="spn"><?php echo $s['spn']; ?></td>
                                                <td id="fname"><?php echo $s['lastname'] .', '. $s['firstname'] .''. $s['middlename']; ?></td>
                                                <td id="lvl"><?php echo $s['level']; ?></td>
                                                <!-- <td id="status"><?php echo $s['status']; ?></td> -->
                                                <td id="email"><?php echo ($email['email'] == "") ? "None" : $email['email']; ?></td>
                                                <td><?php echo ($address['address'] == "") ? "None" : $address['address']; ?></td>
                                                <td><?php echo ($contact_info['contact_person'] == "") ? "None" : $contact_info['contact_person']; ?></td>
                                                <td><?php echo ($contact_info['cellphone'] == "") ? "None" : $contact_info['cellphone']; ?></td>
                                                <td><?php echo ($contact_info['telephone'] == "") ? "None" : $contact_info['telephone']; ?></td>
                                                <td><?php echo ($contact_info['emailadd'] == "") ? "None" : $contact_info['emailadd']; ?></td>
                                                <!-- <td><?php  ?><a class="float-end" href="#" style="text-decoration: none; font-weight:bolder;"><i class="bi bi-pencil-square"></i>&nbsp;&nbsp;Edit</a></td> -->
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
  include "/includes/footer.inc.php";
?>