<?php
    include 'connection.php';
    
   
    if(isset($_POST['btnSubmit'])){
        $Name = $_POST['name'];
        $gender = $_POST['gender'];
        $email = $_POST['email'];
        $position = $_POST['position'];
        $salary = $_POST['salary'];

       
        $insert = "INSERT INTO tbl_employee (Name, gender, email, position, salary)
                   VALUES ('$Name', '$gender', '$email', '$position', '$salary')";
        
        $execute = mysqli_query($conn, $insert);

        if($execute){
            header('location: form.php');
        } else {
          
            echo "Error: " . mysqli_error($conn);
        }
    }
?>