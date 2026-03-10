<?php
session_start();
include('config.php');
if(isset($_POST['update']))
  {
$email=$_POST['email'];
$mobile=$_POST['mobile'];
$newpassword=md5($_POST['newpassword']);
  $sql ="SELECT EmailId FROM tblusers WHERE EmailId=:email and ContactNo=:mobile";
$query= $dbh -> prepare($sql);
$query-> bindParam(':email', $email, PDO::PARAM_STR);
$query-> bindParam(':mobile', $mobile, PDO::PARAM_STR);
$query-> execute();
$results = $query -> fetchAll(PDO::FETCH_OBJ);
if($query -> rowCount() > 0)
{
$con="update tblusers set Password=:newpassword where EmailId=:email and ContactNo=:mobile";
$chngpwd1 = $dbh->prepare($con);
$chngpwd1-> bindParam(':email', $email, PDO::PARAM_STR);
$chngpwd1-> bindParam(':mobile', $mobile, PDO::PARAM_STR);
$chngpwd1-> bindParam(':newpassword', $newpassword, PDO::PARAM_STR);
$chngpwd1->execute();
echo "<script>alert('Your Password succesfully changed');</script>";
}
else {
echo "<script>alert('Email id or Mobile no is invalid');</script>"; 
}
}

?>
  <script type="text/javascript">
function valid()
{
if(document.chngpwd.newpassword.value!= document.chngpwd.confirmpassword.value)
{
alert("New Password and Confirm Password Field do not match  !!");
document.chngpwd.confirmpassword.focus();
return false;
}
return true;
}
</script>

<!-- Forgot Password Modal -->
<div class="modal fade" id="forgotpassword" tabindex="-1" role="dialog" aria-labelledby="forgotpasswordLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header text-center">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h3 class="modal-title w-100">Password Recovery</h3>
      </div>
      <div class="modal-body">
        <div class="row justify-content-center">
          <div class="col-lg-6 col-md-8 col-sm-12">
            <!-- Forgot Password Form -->
            <form name="chngpwd" method="post" onsubmit="return valid();">
              <div class="form-group">
                <input type="email" name="email" class="form-control" placeholder="Your Email address*" required="">
              </div>
              <div class="form-group">
                <input type="text" name="mobile" class="form-control" placeholder="Your Reg. Mobile*" required="">
              </div>
              <div class="form-group">
                <input type="password" name="newpassword" class="form-control" placeholder="New Password*" required="">
              </div>
              <div class="form-group">
                <input type="password" name="confirmpassword" class="form-control" placeholder="Confirm Password*" required="">
              </div>
              <div class="form-group">
                <input type="submit" value="Reset My Password" name="update" class="btn btn-primary btn-block">
              </div>
            </form>
            <div class="text-center mt-4">
              <p class="gray_text">For security reasons, we don't store your password. A new one will be sent to your email after resetting.</p>
              <p><a href="./login.php" data-toggle="modal" data-dismiss="modal"><i class="fa fa-angle-double-left" aria-hidden="true"></i> Back to Login</a></p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS and jQuery -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<!--<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>-->

<!-- Custom CSS -->
<style>
   /* Background Styling */
   body {
            background: url('../admin/img/login-bg.jpg') no-repeat center center fixed;
            background-size: cover;
           /* background-color:rgb(89, 133, 180);*/
           animation: fadeIn 1.5s ease-in-out;
        }
  /* Centered modal */
  .modal-dialog {
    max-width: 500px;
    margin: 30px auto;
    animation: slideIn 0.3s ease-out;
  }

  .modal-header {
    background: #007bff;
            color: white;
            border-top-left-radius: 12px;
              border-top-right-radius: 12px;
    text-align: center;
    padding: 20px;
  }
  .modal-content {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 12px;
            animation: slideIn 0.8s ease-in-out;
            box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.3);
        }

  .modal-title {
    font-weight: 600;
    font-size: 1.5rem;
    color:rgb(63, 67, 72);
  }

  .modal-body {
    padding: 30px;
    animation: fadeIn 1.5s ease-in-out;
  }

  /* Form fields styling */
  .form-control {
    border-radius: 5px;
    padding: 15px;
    margin-bottom: 20px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    width: 100%;
  }

  .form-control:focus {
    box-shadow: 0 0 10px rgba(0, 123, 255, 0.5);
    border-color: #007bff;
  }

  .btn-block {
    background-color: #007bff;
    color: #fff;
    font-size: 16px;
    padding: 12px;
    border-radius: 5px;
    transition: all 0.3s ease;
    width: 100%;
  }

  .btn-block:hover {
    background-color: #0056b3;
    transform: translateY(-2px);
  }

  .gray_text {
    color: #777;
  }

  /* Link style */
  .text-center a {
    text-decoration: none;
    color: #007bff;
    transition: color 0.3s ease;
  }

  .text-center a:hover {
    text-decoration: underline;
    color: #0056b3;
  }

  /* Animations */
  @keyframes fadeIn {
    0% {
      opacity: 0;
      transform: translateY(10px);
    }
    100% {
      opacity: 1;
      transform: translateY(0);
    }
  }

  @keyframes slideIn {
    0% {
      opacity: 0;
      transform: translateY(-20px);
    }
    100% {
      opacity: 1;
      transform: translateY(0);
    }
  }

  /* For mobile responsiveness */
  @media (max-width: 768px) {
    .modal-dialog {
      max-width: 90%;
    }
  }
</style>
