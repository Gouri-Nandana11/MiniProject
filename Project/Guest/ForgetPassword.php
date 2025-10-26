<?php
session_start();
include("../Assets/Connection/Connection.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../Assets/phpMail/src/Exception.php';
require '../Assets/phpMail/src/PHPMailer.php';
require '../Assets/phpMail/src/SMTP.php';

function generateOTP($length = 6)
{
    $digits = '0123456789';
    $otp = '';
    for ($i = 0; $i < $length; $i++) {
        $otp .= $digits[rand(0, strlen($digits) - 1)];
    }
    return $otp;
}

function otpEmail($email, $otp)
{
    $mail = new PHPMailer(true);

    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'meruka2303@gmail.com'; // Your gmail
    $mail->Password = 'zhcq sfhq pshc xary'; // Your gmail app password
    $mail->SMTPSecure = 'ssl';
    $mail->Port = 465;

    $mail->setFrom('meruka2303@gmail.com'); // Your gmail

    $mail->addAddress($email);

    $mail->isHTML(true);
    $message = '
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your OTP Code</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .container {
            background: #fff;
            border-radius: 5px;
            padding: 20px;
            max-width: 600px;
            margin: auto;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            font-size: 24px;
            margin-bottom: 20px;
        }
        .footer {
            font-size: 12px;
            color: #999;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            Your OTP Code
        </div>
        <p>Hello,</p>
        <p>Here is your One-Time Password (OTP) for verification:</p>
        <h2 style="font-size: 36px; color: #333;">' . $otp . '</h2>
        <p>This OTP is valid for the next 5 minutes. Please use it to complete your verification process.</p>
        <p>If you did not request this OTP, please ignore this email or contact support if you have concerns.</p>
        <p>Best regards,<br>Company Name</p>
        <div class="footer">
            This is an automated message. Please do not reply.
        </div>
    </div>
</body>
</html>
';
    $mail->Subject = "Reset your password";  //Your Subject goes here
    $mail->Body = $message; //Mail Body goes here
    if ($mail->send()) {
?>
        <script>
            alert("Email Send")
            window.location = "OTP_validator.php";
        </script>
    <?php
    } else {
    ?>
        <script>
            alert("Email Failed")
        </script>
    <?php
    }
}

if (isset($_POST['btn_submit'])) {
    $email = $_POST['txt_email'];
    $selUser = "select * from tbl_customer where customer_email='" . $email . "'";
    $selSeller = "select * from tbl_salon where salon_email='" . $email . "'";
    $resUser = $con->query($selUser);
    $resSeller = $con->query($selSeller);
    $otp = generateOTP();
    $_SESSION['otp'] = $otp;
    if ($userData = $resUser->fetch_assoc()) {
        $_SESSION['ruid'] = $userData['customer_id'];
        otpEmail($email, $otp);
    } else if ($sellerData = $resSeller->fetch_assoc()) {
        $_SESSION['rsid'] = $sellerData['salon_id'];
        otpEmail($email, $otp);
    } else {
    ?>
        <script>
            alert("Account Doesn't Exists")
        </script>
<?php
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-KyZXEJ6HeQp1L5M8f4f5Eq1TAfmi9wE4J6vKb6Dqxjz7Hg0yHzE+R7vL3W4l0hJ7" crossorigin="anonymous">
    <style>
        body {
            background: linear-gradient(135deg, #6c5ce7, #00bcd4);
            font-family: 'Arial', sans-serif;
            color: #fff;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            max-width: 400px;
            width: 100%;
            background-color: #fff;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            text-align: center;
            font-size: 28px;
            font-weight: bold;
            color: #333;
            margin-bottom: 20px;
        }

        .form-control {
            border-radius: 10px;
            border: 1px solid #ccc;
            padding: 15px;
            font-size: 16px;
        }

        .form-control:focus {
            border-color: #6c5ce7;
            box-shadow: 0 0 5px rgba(108, 92, 231, 0.5);
        }

        .btn-primary {
            background-color: #6c5ce7;
            border: none;
            color: #fff;
            padding: 12px;
            width: 100%;
            /* Ensures full width, same as input fields */
            font-size: 16px;
            border-radius: 10px;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #5a4fb3;
        }

        .text-center {
            margin-top: 20px;
            font-size: 14px;
        }

        .text-center a {
            color: #6c5ce7;
            text-decoration: none;
        }

        .text-center a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="card">
            <div class="card-header">
                Reset Your Password
            </div>
            <div class="card-body">
                <form action="" method="post">
                    <table class="table" width="100%">
                        <tr>
                            <td><input style="width: 370px;" type="email" name="txt_email" id="txt_email" class="form-control" placeholder="Enter your email" required></td>
                        </tr>
                        <tr>
                            <td><button type="submit" name="btn_submit" class="btn btn-primary">Reset Password</button></td>
                        </tr>
                    </table>

                    <div class="text-center">
                        <p>Remember your password? <a href="#">Login here</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS and Popper.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-oBqDVmMz4fnFO9gybWks1K4Wg0m6O7Y16o8F6KZxqrc5H19M8Q8B1gPz5xKnof2E4" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js" integrity="sha384-pzjw8f+ua7Kw1TIq0x5F4FiA7H1t7mhZ5cRffO5osnrH/tiJHF7oP+g6eMQzzv9J" crossorigin="anonymous"></script>

</body>

</html>