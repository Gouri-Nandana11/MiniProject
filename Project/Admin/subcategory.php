<?php
ob_start();
include("Head.php");
?>

<?php
include("../Assets/Connection/Connection.php");

if (isset($_POST['btn_submit'])) {
    $subcategory = $_POST['txt_subcat'];
    $category = $_POST['sel_cat'];
    $insQry = "INSERT INTO tbl_subcategory(subcategory_name, category_id) VALUES('".$subcategory."', '".$category."')";
    if ($con->query($insQry)) {
        ?>
        <script>
        alert('Inserted');
        //window.location="place.php";
        </script>
        <?php
    }
}

if (isset($_GET["scid"])) {
    $delQry = "DELETE FROM tbl_subcategory WHERE subcategory_id=".$_GET["scid"];
    if ($con->query($delQry)) {
        ?>
        <script>
        alert('Data Deleted..');
        window.location="subcategory.php";
        </script>
        <?php
    }
}

?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Subcategory Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f7fc;
            font-family: 'Arial', sans-serif;
        }
        .container {
            margin-top: 30px;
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
    </style>
</head>

<body>
    <div class="container">
        <h1 class="page-header">Manage Subcategories</h1>
        <a href="HomePage.php" class="btn btn-secondary mb-3">Back to Home</a>

        <div class="form-container">
            <form id="form1" name="form1" method="post" action="">
                <div class="mb-3">
                    <label for="sel_cat" class="form-label">Category</label>
                    <select name="sel_cat" id="sel_cat" class="form-control">
                        <option value="">Select Category</option>
                        <?php 
                        $selQueryw = "SELECT * FROM tbl_category";
                        $result = $con->query($selQueryw);
                        while ($data = $result->fetch_assoc()) {
                        ?>
                        <option value="<?php echo $data['category_id'] ?>"><?php echo $data['category_name'] ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="txt_subcat" class="form-label">Subcategory Name</label>
                    <input type="text" name="txt_subcat" id="txt_subcat" class="form-control"/>
                </div>

                <div class="text-center">
                    <button type="submit" name="btn_submit" id="btn_submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>

        <div class="mt-4">
            <h4>Subcategories List</h4>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Sl. No</th>
                        <th>Subcategory Name</th>
                        <th>Category</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $selQuery = "SELECT * FROM tbl_subcategory s INNER JOIN tbl_category c ON c.category_id=s.category_id";
                    $resultP = $con->query($selQuery);
                    $i = 0;
                    while ($dataP = $resultP->fetch_assoc()) {
                        $i++;
                    ?>
                    <tr>
                        <td><?php echo $i ?></td>
                        <td><?php echo $dataP['subcategory_name'] ?></td>
                        <td><?php echo $dataP['category_name'] ?></td>
                        <td class="action-links">
                            <a href="subcategory.php?eid=<?php echo $dataP["subcategory_id"]; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="subcategory.php?scid=<?php echo $dataP["subcategory_id"]; ?>" class="btn btn-danger btn-sm">Delete</a>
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
