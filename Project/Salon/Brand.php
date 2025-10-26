<?php
ob_start();
include("Head.php");
?>

<?php
include("../Assets/Connection/Connection.php");

if (isset($_POST["btn_submit"])) {
    $stid = $_POST["txt_brand"];
    $id = $_POST["txt_id"];
    if ($id != '') {
        $upQry = "UPDATE tbl_brand SET brand_name='$stid' WHERE brand_id ='$id'"; 
        if ($con->query($upQry)) {
            echo "Updated";
            ?>
            <script>
                window.location = "Brand.php";
            </script>
            <?php
        } else {
            echo "Error";
        }
    } else {
        $insQry = "INSERT INTO tbl_brand(brand_name) VALUES('$stid')";
        if ($con->query($insQry)) {
            ?>
            <script>
            alert("inserted");
            </script>
       <?php } 

        
    }
}

if (isset($_GET["stid"])) {
    $delQry = "DELETE FROM tbl_brand WHERE brand_id=" . $_GET["stid"];
    if ($con->query($delQry)) {
        ?>
        <script>
            alert("Deleted");
            window.location = "Brand.php";
        </script>
        <?php
    }
}

$did = '';
$dname = '';
if (isset($_GET["eid"])) {
    $selQry = "SELECT * FROM tbl_brand WHERE brand_id='" . $_GET['eid'] . "'";
    $row = $con->query($selQry);
    $data = $row->fetch_assoc();
    $did = $data['brand_id'];
    $dname = $data['brand_name'];
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brand Management</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            margin-top: 50px;
        }
        .form-group input {
            width: 100%;
        }
        .table thead {
            background-color: #FABFCE;
            color: #fff;
        }
        .table th, .table td {
            vertical-align: middle;
        }
        .table a {
            margin: 0 5px;
        }
        .table .action-btn {
            color: #007bff;
            text-decoration: none;
        }
        .table .action-btn:hover {
            color: #0056b3;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2 class="text-center">Brand Display</h2>

        <!-- Form for adding/editing a brand -->
        <form id="form1" name="form1" method="post" action="" class="mb-4">
            <div class="form-group">
                <label for="txt_brand">Brand</label>
                <input type="text" class="form-control" name="txt_brand" id="txt_brand" value="<?php echo $dname; ?>" required />
                <input type="hidden" name="txt_id" id="txt_id" value="<?php echo $did; ?>" />
            </div>
            <div class="text-center">
                <input type="submit" class="btn btn-primary" name="btn_submit" id="btn_submit" value="Submit" />
            </div>
        </form>

        <!-- Table for displaying brands -->
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Brand Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $i = 0;
                $selQry = "SELECT * FROM tbl_brand";
                $result = $con->query($selQry);
                while ($row = $result->fetch_assoc()) {
                    $i++;
                ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $row["brand_name"]; ?></td>
                    <td>
                        <a href="Brand.php?stid=<?php echo $row["brand_id"]; ?>" class="action-btn">Delete</a>
                        <a href="Brand.php?eid=<?php echo $row["brand_id"]; ?>" class="action-btn">Edit</a>
                    </td>
                </tr>
                <?php 
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
                                                 include("Foot.php");
                                                 ob_flush();
                                                 ?>
