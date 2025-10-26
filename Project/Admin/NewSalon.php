<?php
include("../Assets/Connection/Connection.php");
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../Assets/phpMail/src/Exception.php';
require '../Assets/phpMail/src/PHPMailer.php';
require '../Assets/phpMail/src/SMTP.php';

function sendEmail($recipientEmail, $recipientName, $subject, $message) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'meruka2303@gmail.com'; // Your Gmail
        $mail->Password = 'zhcq sfhq pshc xary'; // Your Gmail app password
        $mail->SMTPSecure = 'ssl';
        $mail->Port = 465;

        $mail->setFrom('meruka2303@gmail.com'); // Your Gmail
        $mail->addAddress($recipientEmail);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $message;

        return $mail->send();
    } catch (Exception $e) {
        return false;
    }
}

if (isset($_GET['aid'])) {
    // Accept salon
    $salonId = $_GET['aid'];
    $UpsQry = "UPDATE tbl_salon SET salon_vstatus=1 WHERE salon_vstatus=0 AND salon_id=$salonId";
    if ($con->query($UpsQry)) {
        echo "";

        // Get the email of the salon
        $emailQry = "SELECT salon_email, salon_name FROM tbl_salon WHERE salon_id=$salonId";
        $emailResult = $con->query($emailQry);
        $emailRow = $emailResult->fetch_assoc();
        $salonEmail = $emailRow['salon_email'];
        $salonName = $emailRow['salon_name'];

        // Send acceptance email
        $subject = "Salon Application Accepted";
        $message = "Dear $salonName,<br><br>Congratulations! Your salon has been accepted for verification.<br><br>Best regards,<br>Company Name";
        if (sendEmail($salonEmail, $salonName, $subject, $message)) {
            ?>
            <script>
            alert("Acceptance email sent.");
            </script><?php
        } else {
            ?>
            <script>
            alert("Error sending acceptance email");
            </script><?php
            
        }

    } else {
        ?>
        <script>
            alert("Error updating salon status.");
            </script><?php
        
    }
} else if (isset($_GET['rid'])) {
    // Reject salon
    $salonId = $_GET['rid'];
    $UpsQry = "UPDATE tbl_salon SET salon_vstatus=2 WHERE salon_vstatus=0 AND salon_id=$salonId";
    if ($con->query($UpsQry)) {
        echo "";

        // Get the email of the salon
        $emailQry = "SELECT salon_email, salon_name FROM tbl_salon WHERE salon_id=$salonId";
        $emailResult = $con->query($emailQry);
        $emailRow = $emailResult->fetch_assoc();
        $salonEmail = $emailRow['salon_email'];
        $salonName = $emailRow['salon_name'];

        // Send rejection email
        $subject = "Salon Application Rejected";
        $message = "Dear $salonName,<br><br>We regret to inform you that your salon has been rejected.<br>If you have any questions, please contact us.<br><br>Best regards,<br>Company Name";
        if (sendEmail($salonEmail, $salonName, $subject, $message)) {
            echo "Rejection email sent.";
        } else {
            echo "Error sending rejection email.";
        }

    } else {
        echo "Error updating salon status.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salon Management</title>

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
        .table th, .table td {
            vertical-align: middle;
        }
        .table img {
            max-width: 100%;
            height: auto;
        }
        .action-link {
            color: #dc3545;
            text-decoration: none;
        }
        .action-link:hover {
            color: #c82333;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2 class="text-center mb-4">Salon Applications</h2>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Salon Name</th>
                    <th>Email</th>
                    <th>Contact</th>
                    <th>Address</th>
                    <th>Place</th>
                    <th>District</th>
                    <th>Logo</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $selQry = "SELECT * FROM tbl_salon s 
                           INNER JOIN tbl_place p ON s.place_id = p.place_id
                           INNER JOIN tbl_district d ON p.district_id = d.district_id
                           WHERE salon_vstatus = 0";
                $result = $con->query($selQry);
                $i = 0;
                while ($row = $result->fetch_assoc()) {
                    $i++;
                ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $row['salon_name']; ?></td>
                        <td><?php echo $row['salon_email']; ?></td>
                        <td><?php echo $row['salon_contact']; ?></td>
                        <td><?php echo $row['salon_address']; ?></td>
                        <td><?php echo $row['place_name']; ?></td>
                        <td><?php echo $row['district_name']; ?></td>
                        <td>
                            <img src="../Assets/Files/Salon/Logo/<?php echo $row['salon_logo']; ?>" height="100" width="100" alt="Salon Logo"/>
                        </td>
                        <td>
                            <a href="Newsalon.php?aid=<?php echo $row['salon_id']; ?>" class="btn btn-success btn-sm">Accept</a>
                            <a href="Newsalon.php?rid=<?php echo $row['salon_id']; ?>" class="btn btn-danger btn-sm">Reject</a>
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
