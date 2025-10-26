<?php
ob_start();
include("Head.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../Assets/phpMail/src/Exception.php';
require '../Assets/phpMail/src/PHPMailer.php';
require '../Assets/phpMail/src/SMTP.php';
include("../Assets/Connection/Connection.php");

function sendBookingConfirmation($salonEmail, $customerName, $serviceDetails, $bookingDate, $bookingTime)
{
    $mail = new PHPMailer(true);

    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'meruka2303@gmail.com'; // Your Gmail address
    $mail->Password = 'zhcq sfhq pshc xary'; // Your Gmail app password
    $mail->SMTPSecure = 'ssl';
    $mail->Port = 465;

    $mail->setFrom('meruka2303@gmail.com'); // Your Gmail address

    $mail->addAddress($salonEmail); // Salon's email address

    $mail->isHTML(true);
    $message = '
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Service Booking</title>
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
        .details {
            margin-top: 20px;
            font-size: 16px;
        }
        .details b {
            color: #007bff;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            New Service Booking
        </div>
        <p>Dear Salon Team,</p>
        <p>You have received a new service booking from a customer. Below are the details of the booking:</p>
        <div class="details">
            <p><b>Customer Name:</b> ' . $customerName . '</p>
            <p><b>Service Booked:</b> ' . $serviceDetails . '</p>
            <p><b>Booking Date:</b> ' . $bookingDate . '</p>
            <p><b>Booking Time:</b> ' . $bookingTime . '</p>
        </div>
        <p>Please make the necessary arrangements for the service. If you have any questions, feel free to contact the customer directly.</p>
        <p>Best regards,<br>Your Salon Booking System</p>
        <div class="footer">
            This is an automated message. Please do not reply.
        </div>
    </div>
</body>
</html>
';
    $mail->Subject = "New Service Booking";  // Email Subject
    $mail->Body = $message; // Mail Body

    if ($mail->send()) {
?>
        <script>
            alert("Booking successfully!");
            window.location = "MyBooking.php"; // Redirect after sending email
        </script>
    <?php
    } else {
    ?>
        <script>
            alert("Failed to send the booking email.");
        </script>
    <?php
    }
}

include("../Assets/Connection/Connection.php");

if(isset($_POST['btn_submit'])){
	$service=$_POST['sel_serv'];
	$rate=$_POST['txt_rate'];
	$date=$_POST['txt_date'];
	$time=$_POST["txt_time"];
	
	$insQry="insert into tbl_servicebooking(ss_id,sb_date,sb_time,sb_fordate,customer_id) values('".$service."','".$date."','".$time."',curdate(),'".$_SESSION['uid']."')";
	if($con->query($insQry))
	{
		$selDetails="SELECT * from tbl_salon s inner join tbl_salonservices ss on ss.salon_id=s.salon_id inner join tbl_services sc on sc.service_id=ss.service_id where ss.ss_id=".$service;
        $resDtail=$con->query($selDetails);
        $dataRes=$resDtail->fetch_assoc();
        sendBookingConfirmation($dataRes['salon_email'],$_SESSION['uname'],$dataRes['service_name'],$date,$time);
	}
}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Book Services</title>
</head>

<body>
<div class="container mt-5">
    <h2 class="text-center">Service Booking</h2>
    <form action="" method="post">
        <div class="form-group">
            <label for="sel_serv">Service</label>
            <select class="form-control" name="sel_serv" id="sel_serv" onChange="getRate(this.value)">
                <option value="">Select services</option>
                <?php 
                    $selQueryw = "SELECT * FROM tbl_salonservices s INNER JOIN tbl_services c ON s.service_id = c.service_id WHERE salon_id = ".$_GET['sid'];
                    $result = $con->query($selQueryw);
                    
                    while ($data = $result->fetch_assoc()) {
                ?>
                <option value="<?php echo $data['ss_id']; ?>"><?php echo $data['service_name']; ?></option>
                <?php } ?>
            </select>
        </div>
        
        <div class="form-group">
            <label for="txt_rate">Rate</label>
            <input type="text" class="form-control" name="txt_rate" readonly="readonly" id="txt_rate" />
        </div>
        
        <div class="form-group">
            <label for="txt_date">Date</label>
            <input type="date" class="form-control" name="txt_date" id="txt_date" min="<?php echo date('Y-m-d')?>" />
        </div>
        
        <div class="form-group">
            <label for="txt_time">Time</label>
            <input type="time" class="form-control" name="txt_time" id="txt_time" />
        </div>
        
        <button type="submit" name="btn_submit" class="btn btn-primary btn-block">Submit</button>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
 <script src="../Assets/JQ/jQuery.js"></script>
<script>
  function getRate(sid) {
    $.ajax({
      url: "../Assets/AjaxPages/AjaxRate.php?sid=" + sid,
      success: function (result) {

        document.getElementById('txt_rate').value=result
      }
    });
  }

</script>
</html>
<?php
                                                 include("Foot.php");
                                                 ob_flush();
                                                 ?>