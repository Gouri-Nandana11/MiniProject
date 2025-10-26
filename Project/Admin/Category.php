<?php
ob_start();
include("Head.php");
?>

<?php
include("../Assets/Connection/Connection.php");
$category = '';
$cId = 0;
if (isset($_POST["btn_submit"])) {
    $cId = $_POST["txt_cid"];
    $category = $_POST["txt_category"];
    if ($cId != 0) {
        $upQry = "UPDATE tbl_category SET category_name='$category' WHERE category_id='$cId'";
        if ($con->query($upQry)) {
            ?>
            <script>
                alert("Updated");
                window.location="Category.php";
            </script>
            <?php
        } else {
            echo "Error";
        }
    } else {
        $insqry = "INSERT INTO tbl_category(category_name) VALUES('$category')";
        if ($con->query($insqry)) {
            ?>
            <script>
                alert("Inserted");
                window.location="Category.php";
            </script>
            <?php
        } else {
            echo "Error";
        }
    }
}
if (isset($_GET["delID"])) {
    $categoryID = $_GET["delID"];
    $delQry = "DELETE FROM tbl_category WHERE category_id=$categoryID";
    if ($con->query($delQry)) {
        ?>
        <script>
            alert("Deleted");
            window.location="Category.php";
        </script>
        <?php
    } else {
        echo "Error";
    }
}
if (isset($_GET["eID"])) {
    $cId = $_GET["eID"];
    $selqry = "SELECT * FROM tbl_category WHERE category_id='$cId'";
    $result = $con->query($selqry);
    $data = $result->fetch_assoc();
    $category = $data['category_name'];
}
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Category Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f9f9f9;
            font-family: 'Arial', sans-serif;
        }
        .container {
            margin-top: 30px;
        }
        .page-header {
            text-align: center;
            color: #007bff;
            font-size: 2rem;
        }
        .table th, .table td {
            text-align: center;
            vertical-align: middle;
        }
        .table {
            margin-top: 20px;
        }
        .form-table td {
            padding: 10px;
        }
        .form-container {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        .btn-primary {
            background-color: #007bff;
            border: none;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
        .action-links a {
            margin-right: 10px;
            color: #007bff;
        }
        .action-links a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1 class="page-header">Salon Category Management</h1>
        <a href="HomePage.php" class="btn btn-secondary">Back to Home</a>
        <div class="form-container mt-4">
            <form id="form1" name="form1" method="post" action="">
                <table class="table table-bordered form-table">
                    <tr>
                        <td>Category Name</td>
                        <td><input type="hidden" name="txt_cid" id="txt_cid" value="<?php echo $cId ?>"/>
                            <input type="text" name="txt_category" id="txt_category" class="form-control" value="<?php echo $category ?>"/>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" class="text-center">
                            <input type="submit" name="btn_submit" id="btn_submit" value="Submit" class="btn btn-primary"/>
                        </td>
                    </tr>
                </table>
            </form>
        </div>

        <div class="mt-4">
            <h4>Categories List</h4>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Sl No</th>
                        <th>Category Name</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $selqry = "SELECT * FROM tbl_category";
                    $result = $con->query($selqry);
                    $i = 0;
                    while ($data = $result->fetch_assoc()) {
                        $i++;
                    ?>
                    <tr>
                        <td><?php echo $i ?></td>
                        <td><?php echo $data['category_name']; ?></td>
                        <td class="action-links">
                            <a href="Category.php?delID=<?php echo $data['category_id'] ?>" class="btn btn-danger btn-sm">Delete</a>
                            <a href="Category.php?eID=<?php echo $data['category_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        </td>
                    </tr>
                    <?php
                    }
                    ?>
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

