<?php 

 include "/includes/head.inc.php";
 include "/includes/nav.inc.php";

//   require_once 'accounting101/lib/scripts/php/controllers/classes/students.class.php';

//   $accounting_db = Registry::instantiate()->GET('accounting');
?>  

<style>

.modal-dialog.cascading-modal.modal-avatar .modal-header img {
    width: 130px;
    margin-right: auto;
    margin-left: auto;
    -webkit-box-shadow: 0 8px 17px 0 rgba(0,0,0,0.2), 0 6px 20px 0 rgba(0,0,0,0.19);
    box-shadow: 0 8px 17px 0 rgba(0,0,0,0.2), 0 6px 20px 0 rgba(0,0,0,0.19);
}

</style> 
<div class="container-fluid">
    <div class="row">
      <div class="col-lg-12">
        <div class="page-content">

            <header class="masthead pt-5">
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

                    // $email_sql = "SELECT email as e FROM enrolmentportal.payment WHERE spn = ?";
                    // $email_res = $accounting_db->execute($email_sql,[$x['spn']],PDO::FETCH_ASSOC);
                    // $email = $email_res->fetch();
                    // print_r($email);
                ?>

                <div class="container">
                    <div class="row" id="printarea">
                        <?php if(!empty($sy)){ $sy2 = $sy+1?>
                            <h3 class="text-center pt-3">Students' Email</h3>
                            <figure class="text-center" >
                                    <blockquote class="blockquote" style="font-size: 12px;">
                                        <p><b>- <?php echo $sy.' - '.$sy2; ?> -</b></p>
                                    </blockquote>
                                </figure>
                            <table class="table table-sm table-hover table-bordered text-center table-striped" style="font-size: 12px;">
                                <thead>
                                    <tr>
                                    <th scope="col">No.</th>
                                    <th scope="col">SPN</th>
                                    <th scope="col">Student Name</th>
                                    <th scope="col">Grade Level</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Email</th>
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

                                        //  print_r($email);
                                        ?>
                                        <tr>
                                        <th scope="row"><?php echo $count; ?></th>
                                        <td id="spn"><?php echo $s['spn']; ?></td>
                                        <td id="fname"><?php echo $s['lastname'] .', '. $s['firstname'] .' '. $s['middlename']; ?></td>
                                        <td id="lvl"><?php echo $s['level']; ?></td>
                                        <td id="status"><?php echo $s['status']; ?></td>
                                        <td id="email"><?php echo ($email['email'] == "") ? "None" : $email['email']; ?>
                                        <a class="float-end editBtn" data-custom-id="<?php echo $s['spn']; ?>" data-bs-toggle="modal" data-bs-target="#editPersonalEmailModal" href="#" id="editBtn" style="text-decoration: none; font-weight:bolder;"><i class="fa-regular fa-pen-to-square"></i>&nbsp;&nbsp;Edit</a>
                                        </td>
                                        
                                        </tr>
                                        
                                    <?php } ?>
                                </tbody>
                            </table>

                        <?php } ?>

                    </div>
                </div>
            </section>

                <!--Modal-->
                <div class="modal fade" id="editPersonalEmailModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                    <div class="modal-dialog cascading-modal modal-avatar modal-sm" role="document">
                        <!--Content-->
                        <div class="modal-content">

                        <!--Header-->
                        <div class="modal-header">
                            <img src="./assets/images/profile icon.png" alt="avatar" class="rounded-circle img-responsive" style="width: 130px; margin-left:auto; margin-right:auto; text-align:center;">
                        </div>
                        <!--Body-->
                        <div class="modal-body text-center mb-1">
                            
                            <form action="#" method="post" id="updateForm">
                                <h5 class="mt-1 mb-2" id="studentName" name="studentName" aria-valuetext=""></h5>
                                
                                <div class="md-form ml-0 mr-0">
                                    <input type="text" id="studentSpn" name="studentSpn" value="" class="form-control" readonly>
                                </div>

                                <div class="md-form ml-0 mr-0">
                                    <input type="text" id="studentEmail" name="studentEmail" value="" class="form-control">
                                </div>
                                <div class="text-center mt-4">
                                    <button class="btn btn-primary mt-1" type="submit" id="updateEmailBtn">Update&nbsp;&nbsp;<i class="fa-regular fa-pen-to-square"></i></button>
                                </div>

                            </form>           
                            
                        </div>

                        </div>
                        <!--Content-->
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script type="text/javascript">

$( document ).ready(function() {
        // alert('jQ loaded!');

        $('body').on('click','.editBtn',function(e){
            e.preventDefault();
            var spn = $(this).attr('data-custom-id');
            

            $.ajax({
                    url: 'backend.php',
                    method: 'post',
                    data: {spn:spn},                   
                    success:function(response){
                        data = JSON.parse(response);
                        // console.log(response);
                        if(data == false){
                            $('#studentSpn').val(spn);
                            $('#studentName').text('Not on payment2023');
                            $('#studentEmail').val('None');
                        }else{
                            $('#studentSpn').val(data['spn']);
                            $('#studentName').text(data['first'] + " " + data['last']);
                            $('#studentEmail').val(data['email']);
                        }
                    }
                });
        });

        $("#updateEmailBtn").click( function(e){
            if($("#updateForm")[0].checkValidity()){
                e.preventDefault();
                let requestBody = $("#updateForm").serialize()+'&action=updateStudentEmail';
                $.ajax({
                    url: 'backend.php',
                    method: 'post',
                    data: requestBody,
                    success: function(response){
                        // console.log(response);
                        $("#editPersonalEmailModal").hide();
                        
                        let timerInterval
                            
                            Swal.fire({
                            title: 'Update Success!',
                            html: 'Reloading data...',
                            timer: 2000,
                            timerProgressBar: false,
                            didOpen: () => {
                                Swal.showLoading()
                                const b = Swal.getHtmlContainer().querySelector('b')
                                timerInterval = setInterval(() => {
                                b.textContent = Swal.getTimerLeft()
                                }, 50)
                                
                            },
                            willClose: () => {
                                clearInterval(timerInterval)
                            }
                            }).then((result) => {
                        
                            if (result.dismiss === Swal.DismissReason.timer) {
                                // console.log('I was closed by the timer');
                                location.reload();
                            }

                            
                            })

                        
                    }
                });
            }
           
        });
        
        
     });
</script>

<?php 
  include "/includes/footer.inc.php";
?>
                                    