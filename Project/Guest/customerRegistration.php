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
  
    $mail->Subject = "Welcome to Meruka: Your Salon Registration is Complete!";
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
        <p>Thank you for registering your salon with us! We are thrilled to have you as part of our community.</p>
        <p>Here are some next steps to get started:</p>
        <ul>
            <li>Log in to your dashboard to set up your salon profile.</li>
            <li>Explore our marketing tools to reach more customers.</li>
            <li>Access training resources to maximize your experience.</li>
        </ul>
        <p>If you have any questions or need assistance, don’t hesitate to contact our support team.</p>
        <p>We look forward to supporting you on your journey!</p>
        <div class="footer">
            <p>Best regards,<br>The Merika Team</p>
        </div>
    </div>
</body>
</html>
';//Mail Body goes here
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
	$gender=$_POST['txt_gender'];
	$contact=$_POST['txt_contact'];
	$district=$_POST['sel_distct'];
	$place=$_POST['sel_place'];
	$photo=$_FILES['file_photo']['name'];	 //File Name
	$tempphoto=$_FILES['file_photo']['tmp_name']; //File path
	move_uploaded_file($tempphoto, '../Assets/Files/Customer/'.$photo);
	$password=$_POST['txt_pass'];
	
	$InsQry = "insert  into     tbl_customer(customer_name,customer_email,customer_address,district_id,place_id,customer_photo,customer_pass,customer_gender,customer_contact)values('$name','$email','$address','$district','$place','$photo','$password','$gender','$contact')";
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
<title>Customer Registration</title>
</head>

<body>

<div class="container mt-5">
        <h2 class="text-center mb-4"><em>User Registration</em></h2>
        <form action="" method="post" enctype="multipart/form-data">
            <div class="card p-4">
                <div class="form-group row">
                    <label for="txt_name" class="col-sm-2 col-form-label">Name</label>
                    <div class="col-sm-10">
                        <input type="text" pattern="^[A-Z]+[a-zA-Z ]*$"class="form-control" name="txt_name" id="txt_name" required />
                    </div>
                </div>
                <div class="form-group row">
                    <label for="txt_mail" class="col-sm-2 col-form-label">Email</label>
                    <div class="col-sm-10">
                        <input type="email" class="form-control" name="txt_mail" id="txt_mail" required />
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">Gender</label>
                    <div class="col-sm-10">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="txt_gender" id="gender_male" value="Male" required />
                            <label class="form-check-label" for="gender_male">Male</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="txt_gender" id="gender_female" value="Female" required />
                            <label class="form-check-label" for="gender_female">Female</label>
                        </div>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="txt_address" class="col-sm-2 col-form-label">Address</label>
                    <div class="col-sm-10">
                        <input type="textarea" class="form-control" name="txt_address" id="txt_address" required />
                    </div>
                </div>
                <div class="form-group row">
                    <label for="txt_contact" class="col-sm-2 col-form-label">Contact</label>
                    <div class="col-sm-10">
                        <input type="text" pattern="[7-9]{1}[0-9]{9}"     title="Phone number with 7-9 and remaing 9 digit with 0-9"class="form-control" name="txt_contact" id="txt_contact" required />
                    </div>
                </div>
                <div class="form-group row">
                    <label for="sel_distct" class="col-sm-2 col-form-label">District</label>
                    <div class="col-sm-10">
                        <select class="form-control" name="sel_distct" id="sel_distct" onChange="getPlace(this.value)" required>
                            <option value="">Select District</option>
                            <?php
                            $selQry="select * from tbl_district";
                            $result=$con->query($selQry);
                            while($data=$result->fetch_assoc()){
                            ?>
                            <option value="<?php echo $data['district_id'] ?>"><?php echo $data['district_name'] ?></option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="sel_place" class="col-sm-2 col-form-label">Place</label>
                    <div class="col-sm-10">
                        <select class="form-control" name="sel_place" id="sel_place">
                            <option value="">Select Place</option>
                            
                            
                              <?php
	$selQry="select * from tbl_place";
	$result=$con->query($selQry);
	$i=0;
	while($data=$result->fetch_assoc()){
	?>
    <option value="<?php echo $data['place_id'] ?>"><?php echo $data['place_name'] ?></option>
    <?php
	}
	?>
                        </select>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="file_photo" class="col-sm-2 col-form-label">Photo</label>
                    <div class="col-sm-10">
                        <input type="file" class="form-control-file" name="file_photo" id="file_photo" />
                    </div>
                </div>
                <div class="form-group row">
                    <label for="txt_pass" class="col-sm-2 col-form-label">Password</label>
                    <div class="col-sm-10">
                        <input type="password" class="form-control" name="txt_pass" id="txt_pass" required />
                    </div>
                </div>
                <div class="form-group row">
                    <label for="txt_confirm_pass" class="col-sm-2 col-form-label">Confirm Password</label>
                    <div class="col-sm-10">
                        <input type="password" class="form-control" name="txt_confirm_pass" id="txt_confirm_pass" required />
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-10 offset-sm-2">
                        <input type="submit" class="btn btn-primary" name="btn_submit" id="btn_submit" value="Register" />
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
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
<?php
                                                 include("Foot.php");
                                                 ob_flush();
                                                 ?>