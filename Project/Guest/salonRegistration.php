<?php
ob_start();
include("Head.php");
?>

<?php
include("../Assets/Connection/Connection.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../Assets/phpMail/src/Exception.php';
require '../Assets/phpMail/src/PHPMailer.php';
require '../Assets/phpMail/src/SMTP.php';
function sendMail($email, $name){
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

  $mail->Subject = "Welcome to Meruka: Your Salon is Now Registered!";
  $mail->Body = '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Welcome to Meruka</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
            background-color: #f9f9f9;
            padding: 20px;
            margin: 0;
        }
        .container {
            max-width: 600px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #5a5a5a;
        }
        p {
            line-height: 1.6;
        }
        .footer {
            margin-top: 20px;
            font-size: 0.9em;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Welcome to Merika, '.$name.'!</h1>
        <p>Congratulations! Your salon has been successfully registered with us. We are excited to have you on board.</p>
        <p>Here are some resources to help you get started:</p>
        <ul>
            <li>Access your dashboard to manage appointments and services.</li>
            <li>Explore our marketing tools to attract new clients.</li>
            <li>Join our community for tips and best practices.</li>
        </ul>
        <p>If you have any questions, feel free to reach out to our support team.</p>
        <p>Thank you for choosing Merika!</p>
        <div class="footer">
            <p>Best regards,<br>The Meruka Team</p>
        </div>
    </div>
</body>
</html>
'; //Mail Body goes here
if($mail->send())
{
  ?>
<script>
  alert("Email Send")
</script>
  <?php
}
else
{
  ?>
<script>
  alert("Something went wrong")
</script>
  <?php
}
}
if(isset($_POST['btn_submit'])){
		$name=$_POST['txt_name'];

	$email=$_POST['txt_mail'];
	
	$address=$_POST['txt_address'];
		
	$contact=$_POST['txt_contact'];
	
	$place=$_POST['sel_place'];
	$photo=$_FILES['file_photo']['name'];	 //File Name
	$tempphoto=$_FILES['file_photo']['tmp_name']; //File path
	move_uploaded_file($tempphoto, '../Assets/Files/Salon/Logo/'.$photo);

	
	$proof=$_FILES['file_proof']['name'];	 //File Name
	$tempproof=$_FILES['file_proof']['tmp_name']; //File path
	move_uploaded_file($tempphoto, '../Assets/Files/Logo/'.$photo);
	$password=$_POST['txt_pass'];
  $stime=$_POST['txt_otime'];
  $ctime=$_POST['txt_ctime'];

	$InsQry = "insert into tbl_salon(salon_name,salon_email,salon_address,salon_contact,place_id,salon_logo,salon_proof,salon_pass,salon_stime,salon_ctime)values('$name','$email','$address','.$contact','$place','$photo','$proof','$password','$stime','$ctime')";
	if($con->query($InsQry))
	{
		sendmail($email,$name);
	}
	else
	{
		echo "error";
	}
}


	

?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Salon Registration</title>
</head>

<body>

<body>

<div class="container mt-5">
    <h2 class="text-center">Salon Registration</h2>
    
    <form action="" method="post" enctype="multipart/form-data">
        <div class="card">
            <div class="card-header">
                Fill in the Details
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label for="txt_name">Name</label>
                    <input type="text"pattern="^[A-Z]+[a-zA-Z ]*$" name="txt_name" id="txt_name" class="form-control" required />
                </div>
                <div class="form-group">
                    <label for="txt_mail">Email</label>
                    <input type="email" name="txt_mail" id="txt_mail" class="form-control" required />
                </div>
                <div class="form-group">
                    <label for="txt_address">Address</label>
                    <input type="text" name="txt_address" id="txt_address" class="form-control" required />
                </div>
                <div class="form-group">
                    <label for="txt_contact">Contact</label>
                    <input type="text" pattern="[7-9]{1}[0-9]{9}" name="txt_contact" id="txt_contact" class="form-control" required />
                </div>
                <div class="form-group">
                    <label for="txt_otime">Opening Time</label>
                    <input type="time" name="txt_otime" Opening id="txt_otime" Opening class="form-control" required />
                </div>
                <div class="form-group">
                    <label for="txt_ctime">Closing Time</label>
                    <input type="time" name="txt_ctime" Opening id="txt_ctime" Opening class="form-control" required />
                </div>
                <div class="form-group">
                    <label for="sel_distct">District</label>
                    <select name="sel_distct" id="sel_distct" class="form-control" onChange="getPlace(this.value)" required>
                        <option value="">Select District</option>
                        <?php
                        $selQry = "select * from tbl_district";
                        $result = $con->query($selQry);
                        while ($data = $result->fetch_assoc()) {
                        ?>
                            <option value="<?php echo $data['district_id'] ?>"><?php echo $data['district_name'] ?></option>
                        <?php
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="sel_place">Place</label>
                    <select name="sel_place" id="sel_place" class="form-control" required>
                        <option value="">Select</option>
                        <?php
                        $selQry = "select * from tbl_place";
                        $result = $con->query($selQry);
                        while ($data = $result->fetch_assoc()) {
                        ?>
                            <option value="<?php echo $data['place_id'] ?>"><?php echo $data['place_name'] ?></option>
                        <?php
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="file_photo">Logo</label>
                    <input type="file" name="file_photo" id="file_photo" class="form-control-file" />
                </div>
                <div class="form-group">
                    <label for="file_proof">Proof</label>
                    <input type="file" name="file_proof" id="file_proof" class="form-control-file" />
                </div>
                <div class="form-group">
                    <label for="txt_pass">Password</label>
                    <input type="password" name="txt_pass" id="txt_pass" class="form-control" required />
                </div>
                <div class="form-group">
                    <label for="txt_confirm_pass">Confirm Password</label>
                    <input type="password" name="txt_confirm_pass" id="txt_confirm_pass" class="form-control" required />
                </div>
                <div class="text-center">
                    <button type="submit" name="btn_submit" id="btn_submit" class="btn btn-primary">Register</button>
                </div>
            </div>
        </div>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>


</body>
 <script src="../Assets/JQ/jQuery.js"></script>
<script>
  function getPlace(did) {
    $.ajax({
      url: "../Assets/AjaxPages/AjaxPlaces.php?did=" + did,
      success: function (result) {

        $("#sel_place").html(result);
      }
    });
  }

</script>
</html>
<?php
                                                 include("Foot.php");
                                                 ob_flush();
                                                 ?>