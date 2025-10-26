<?php
ob_start();
include("Head.php");
?>

<?php
include("../Assets/Connection/Connection.php");

$distName = "";
$distId = "";

if (isset($_POST['btn_submit'])) {
    $district = $_POST['txt_dist'];
    $id = $_POST['txt_id'];
    if ($id == "") {
        $insQry = "INSERT INTO tbl_district(district_name) VALUES('".$district."')";
        if ($con->query($insQry)) {
            ?>
            <script>
                alert('Inserted');
                window.location="District.php";
            </script>
            <?php
        }
    } else {
        $updQry = "UPDATE tbl_district SET district_name='".$district."' WHERE district_id=".$id;
        if ($con->query($updQry)) {
            ?>
            <script>
                alert('Updated');
                window.location="District.php";
            </script>
            <?php
        }    
    }
}

if (isset($_GET["did"])) {
    $delQry = "DELETE FROM tbl_district WHERE district_id=".$_GET["did"];
    if ($con->query($delQry)) {
        ?>
        <script>
            alert('Data Deleted..');
            window.location="District.php";
        </script>
        <?php
    }    
}

if (isset($_GET['eid'])) {
    $selEdit = "SELECT * FROM tbl_district WHERE district_id=".$_GET['eid'];
    $resEdit = $con->query($selEdit);
    $dataEdit = $resEdit->fetch_assoc();
    $distName = $dataEdit['district_name'];
    $distId = $dataEdit['district_id'];
}
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Manage Districts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f7fc;
            font-family: Arial, sans-serif;
        }
        .container {
            margin-top: 50px;
        }
        .page-header {
            text-align: center;
            color: #007bff;
            font-size: 2rem;
            margin-bottom: 30px;
        }
        .form-container {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }
        .table th, .table td {
            text-align: center;
            vertical-align: middle;
        }
        .table {
            margin-top: 20px;
        }
        .btn-primary {
            background-color: #007bff;
            border: none;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
        .btn-danger {
            background-color: #dc3545;
            border: none;
        }
        .btn-danger:hover {
            background-color: #c82333;
        }
        .action-links a {
            margin-right: 10px;
            color: #007bff;
            font-weight: bold;
        }
        .action-links a:hover {
            text-decoration: underline;
        }
        .form-control {
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        .table-responsive {
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1 class="page-header">Manage Districts</h1>

        <div class="form-container">
            <form id="form1" name="form1" method="post" action="">
                <input type="hidden" name="txt_id" value="<?php echo $distId ?>" />

                <div class="mb-3">
                    <label for="txt_dist" class="form-label">District Name</label>
                    <input type="text" name="txt_dist" id="txt_dist" class="form-control" value="<?php echo $distName ?>" />
                </div>

                <div class="text-center">
                    <button type="submit" name="btn_submit" id="btn_submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <h4 class="mt-4">Districts List</h4>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Sl. No</th>
                        <th>District Name</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $selQry = "SELECT * FROM tbl_district";
                    $result = $con->query($selQry);
                    $i = 0;
                    while ($data = $result->fetch_assoc()) {
                        $i++;
                    ?>
                    <tr>
                        <td><?php echo $i ?></td>
                        <td><?php echo $data['district_name'] ?></td>
                        <td class="action-links">
                            <a href="District.php?eid=<?php echo $data["district_id"]; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="District.php?did=<?php echo $data["district_id"]; ?>" class="btn btn-danger btn-sm">Delete</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
include("Foot.php");
ob_flush();
?>
