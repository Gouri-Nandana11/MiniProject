
<?php 
session_start();
include("../Assets/Connection/connection.php");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        
        <title>Payment Gateway</title>
        <link rel="stylesheet" href="./style.css">
        <style>
            @import url('https://fonts.googleapis.com/css?family=Baloo+Bhaijaan|Ubuntu');
            
            *{
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                font-family: 'Ubuntu', sans-serif;
            }

            body{
                background: white;
                margin: 0 10px;
            }

            .payment{
                background: #f8f8f8;
                max-width: 360px;
                margin: 80px auto;
                height: auto;
                padding: 35px;
                padding-top: 70px;
                border-radius: 5px;
                position: relative;
            }

            .payment h2{
                text-align: center;
                letter-spacing: 2px;
                margin-bottom: 40px;
                color: #0d3c61;
            }

            .form .label{
                display: block;
                color: #555555;
                margin-bottom: 6px;
            }

            .input{
                padding: 13px 0px 13px 25px;
                width: 100%;
                text-align: center;
                border: 2px solid #dddddd;
                border-radius: 5px;
                letter-spacing: 1px;
                word-spacing: 3px;
                outline: none;
                font-size: 16px;
                color: #555555;
            }

            .card-grp{
                display: flex;
                justify-content: space-between;
            }

            .card-item{
                width: 48%;
            }

            .space{
                margin-bottom: 20px;
            }

            .icon-relative{
                position: relative;
            }

            .icon-relative .fas,
            .icon-relative .far{
                position: absolute;
                bottom: 12px;
                left: 15px;
                font-size: 20px;
                color: #555555;
            }

            .btn{
                margin-top: 40px;
                padding: 12px;
                text-align: center;
            }


            .payment-logo{
                position: absolute;
                top: -50px;
                left: 50%;
                transform: translateX(-50%);
                width: 100px;
                height: 100px;
                background: #f8f8f8;
                border-radius: 50%;
                box-shadow: 0 0 5px rgba(0,0,0,0.2);
                text-align: center;
                line-height: 85px;
            }

            .payment-logo:before{
                content: "";
                position: absolute;
                top: 5px;
                left: 5px;
                width: 90px;
                height: 90px;
                background: #2196F3;
                border-radius: 50%;
            }

            .payment-logo p{
                position: relative;
                color: #f8f8f8;
                font-family: 'Baloo Bhaijaan', cursive;
                font-size: 58px;
            }

            input[type=submit] {
                background-color: black;
                border: none;
                color: #f8f8f8;
                font-size: 16px;
                padding: 12px;
                text-align: center;
                border-radius: 5px;
                cursor: pointer;
                width: 100%;
            }

            @media screen and (max-width: 420px){
                .card-grp{
                    flex-direction: column;
                }
                .card-item{
                    width: 100%;
                    margin-bottom: 20px;
                }
                .btn{
                    margin-top: 20px;
                }
            }
        </style>
    </head><?php
    if(isset($_POST["btnpay"])!="")
    {
		if(isset($_GET['sbid'])){
         $UpQry="update tbl_servicebooking set sb_status='3' where sb_id=".$_GET['sbid'];
         
		 if($con->query($UpQry))
		 {
?>
            <script>
                window.location="Success.html"
                </script>
            <?php
		 }
		}
        else
        {
            $updQry=" update tbl_booking set booking_status='2' where booking_id=".$_SESSION['bid'];
            if($con->query($updQry))
            {
                ?>
            <script>
                window.location="Success.html"
                </script>
            <?php
            }
        }
    }?>
    <body>
        <!-- partial:index.partial.html -->
        <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.4.2/css/all.css">

        <div class="wrapper">
            <div class="payment">
                <div class="payment-logo">
                    <p>p</p>
                </div>
                <h2>Payment Gateway</h2>
                <div class="form">
                    <form method="post">
                        <div class="card space icon-relative">
                            <label class="label">Card holder:</label>
                            <input type="text"  class="input" placeholder="Card Holder" required>
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="card space icon-relative">
                            <label class="label">Card number:</label>
                            <input type="text" class="input" data-mask="0000 0000 0000 0000" placeholder="Card Number" required>
                            <i class="far fa-credit-card"></i>
                        </div>
                        <div class="card-grp space">
                        <div class="card-item icon-relative">
    <label class="label">Expiry date:</label>
    <input type="text" id="expiry-date" name="expiry-data" class="input" data-mask="00 / 00" placeholder="MM / YY" required>
<i class="far fa-calendar-alt"></i>
<p id="error-message" style="color: red; display: none;">Invalid expiry date</p>

<script>
  const expiryDateInput = document.getElementById('expiry-date');
  const errorMessage = document.getElementById('error-message');

  expiryDateInput.addEventListener('input', validateExpiryDate);

  function validateExpiryDate() {
    const value = expiryDateInput.value.trim();
    const regex = /^(0[1-9]|1[0-2]) \/ (\d{2})$/; // Matches MM / YY format
    const match = value.match(regex);

    if (!match) {
      showError("Invalid format. Use MM / YY.");
      return false;
    }

    const month = parseInt(match[1], 10);
    const year = parseInt(match[2], 10) + 2000; // Convert YY to YYYY
    const now = new Date();
    const currentYear = now.getFullYear();
    const currentMonth = now.getMonth() + 1; // Months are 0-indexed

    if (year < currentYear || (year === currentYear && month < currentMonth)) {
      showError("Expiry date must be in the future.");
      return false;
    }

    hideError();
    return true;
  }

  function showError(message) {
    errorMessage.textContent = message;
    errorMessage.style.display = "block";
  }

  function hideError() {
    errorMessage.style.display = "none";
  }
</script>

</div>

                            <div class="card-item icon-relative">
                                <label class="label">CVV:</label>
                                <input type="text" class="input" data-mask="000" placeholder="000" required>
                                <i class="fas fa-lock"></i>
                            </div>
                        </div>
                        <div class="btn">
                            <input type="submit" name="btnpay" id="btnpay" value="Pay">
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- partial -->
        <script src='https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js'></script>
        <script src='https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.15/jquery.mask.min.js'></script><script  src="./script.js"></script>
        <script>
    document.querySelector('form').addEventListener('submit', function(event) {
        const expiryDateInput = document.getElementById('expiry-date');
        const expiryDate = expiryDateInput.value;
        
        // Split the input value into month and year
        const [month, year] = expiryDate.split('/').map(item => item.trim());
        const currentDate = new Date();
        const currentYear = currentDate.getFullYear() % 100; // Get last two digits of the year
        const currentMonth = currentDate.getMonth() + 1; // Months are 0-based in JS
        
        // Check if the expiry date is in the past
        if (year < currentYear || (year == currentYear && month < currentMonth)) {
            alert("The expiry date cannot be in the past. Please enter a valid date.");
            event.preventDefault(); // Prevent form submission
            return false;
        }
        
        return true; // Allow form submission if the date is valid
    });
</script>

    </body>
</html>