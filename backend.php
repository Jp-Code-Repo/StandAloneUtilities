<?php
// require_once('accounting101/lib/scripts/php/controllers/classes/students.class.php');
include 'connection.php';


    if(isset($_POST['spn'])){
        $spn = $_POST['spn'];

        $data = getData($spn);

        echo json_encode($data); 
    }

    if(isset($_POST['action']) && $_POST['action'] == 'updateStudentEmail'){

        $spn = $_POST['studentSpn'];
        $updated_email = $_POST['studentEmail'];

        // print_r($_POST);
        updateEmail($updated_email, $spn);  
    }

    function getData($spn){
            $pdo = $GLOBALS['pdo'];
            $spn = $_POST['spn'];

            $sql = "SELECT spn, email, first, last FROM enrolmentportal.payment2023 WHERE spn = ?";
            $result = $pdo -> prepare($sql);
            $result -> execute([$spn]);
            $data =  $result -> fetch(PDO::FETCH_ASSOC);

            return $data;
    }

    function updateEmail($updated_email, $spn){
        $pdo = $GLOBALS['pdo'];

        $sql = "UPDATE enrolmentportal.payment2023 SET email = ? WHERE spn = ?";
        $pdo->prepare($sql)->execute([$updated_email, $spn]);

        return true;
    }


?>