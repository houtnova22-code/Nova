<?php
include 'connection.php';

if (!isset($_GET['id'])) {
    header("Location: table.php");
    exit;
}

$id = $_GET['id'];
$select = "SELECT * FROM tbl_employee WHERE id='$id'";
$rs = $conn->query($select);
$row = mysqli_fetch_assoc($rs);

if (!$row) {
    header("Location: table.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Edit</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-3">

<a href="table.php"><i class="fa-solid fa-left-long fs-2"></i></a>

<div class="container mt-4 p-4 shadow w-50 rounded-2">
    <h2 class="text-center">Form Edit</h2>

    <form action="update.php" method="post">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">

        <div class="mb-2">
            <label class="form-label">Employee Name</label>
         
            <input type="text" name="name"
                   value="<?= $row['Name'] ?>"
                   class="form-control"
                   placeholder="Enter Employee Name...">
        </div>

        <div class="mb-2">
            <label class="form-label">Gender</label>
            <select name="gender" class="form-select">
                <option value="male" <?= $row['gender']=='male'?'selected':'' ?>>Male</option>
                <option value="female" <?= $row['gender']=='female'?'selected':'' ?>>Female</option>
            </select>
        </div>

        <div class="mb-2">
            <label class="form-label">Email</label>
            <input type="email" name="email"
                   value="<?= $row['email'] ?>"
                   class="form-control">
        </div>

        <div class="mb-2">
            <label class="form-label">Position</label>
            <select name="position" class="form-select">
                <option value="manager" <?= $row['position']=='manager'?'selected':'' ?>>Manager</option>
                <option value="assistant" <?= $row['position']=='assistant'?'selected':'' ?>>Assistant</option>
                <option value="developer" <?= $row['position']=='developer'?'selected':'' ?>>Developer</option>
                <option value="designer" <?= $row['position']=='designer'?'selected':'' ?>>Designer</option>
                <option value="accountant" <?= $row['position']=='accountant'?'selected':'' ?>>Accountant</option>
                <option value="hr" <?= $row['position']=='hr'?'selected':'' ?>>HR</option>
                <option value="marketing" <?= $row['position']=='marketing'?'selected':'' ?>>Marketing</option>
                <option value="sales" <?= $row['position']=='sales'?'selected':'' ?>>Sales</option>
                <option value="intern" <?= $row['position']=='intern'?'selected':'' ?>>Intern</option>
            </select>
        </div>

        <div class="mb-2">
            <label class="form-label">Salary</label>
            <input type="number" name="salary"
                   value="<?= $row['salary'] ?>"
                   class="form-control">
        </div>

        <button name="btnUpdate" type="submit"
                class="btn btn-warning d-flex mx-auto">
            Update
        </button>
    </form>
</div>

</body>
</html>
