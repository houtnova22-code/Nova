<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee List</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-3">

    <div class="container mt-4 p-4 shadow rounded-3">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Employee Data</h2>
            <a href="form.php" class="btn btn-success">Add New Employee</a>
        </div>

        <table class="table table-hover text-center">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Email</th>
                    <th>Position</th>
                    <th>Salary</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    include 'connection.php';
                    
                    $select = "SELECT * FROM tbl_employee";
                    $ex = mysqli_query($conn, $select);

                    while($row = mysqli_fetch_assoc($ex)){
                        echo '
                        <tr>
                            <td>'.$row['id'].'</td>
                            <td>'.$row['Name'].'</td>
                            <td>'.$row['gender'].'</td>
                            <td>'.$row['email'].'</td>
                            <td>'.$row['position'].'</td>
                            <td>$'.number_format($row['salary'], 2).'</td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <form action="delete.php" method="post" onsubmit="return confirm(\'Are you sure you want to delete this?\')">
                                        <input type="hidden" name="id" value="'.$row['id'].'">
                                        <button name="delete" class="btn btn-outline-danger" onclick="return confirm(\'Are you sure you want to delete this?\')">Delete</button>
                                    </form>

                                    <a href="edit.php?id='.$row['id'].'" class="btn btn-outline-warning">Edit</a>
                                </div>
                            </td>
                        </tr>
                        ';
                    }
                ?>
            </tbody>
        </table>
    </div>

</body>
</html>