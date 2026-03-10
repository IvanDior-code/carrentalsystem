<?php
session_start();
include('includes/config.php');
if(isset($_POST['login']))
{
$email=$_POST['username'];
$password=md5($_POST['password']);
$sql ="SELECT UserName,Password FROM admin WHERE UserName=:email and Password=:password";
$query= $dbh -> prepare($sql);
$query-> bindParam(':email', $email, PDO::PARAM_STR);
$query-> bindParam(':password', $password, PDO::PARAM_STR);
$query-> execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
if($query->rowCount() > 0)
{
$_SESSION['alogin']=$_POST['username'];
echo "<script type='text/javascript'> document.location = 'dashboard.php'; </script>";
} else{
  
  echo "<script>alert('Invalid Details');</script>";

}
                    
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Rental | Admin Login</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Background Styling */
        body {
            background: url('img/login-bg.jpg') no-repeat center center fixed;
            background-size: cover;
            background-color:rgb(89, 133, 180);
           
        }

        /* Modal Animation */
        .modal-content {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 12px;
            animation: slideIn 0.8s ease-in-out;
            box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.3);
        }

        .modal-dialog {
        max-width: 500px;
        margin: 30px auto;
        animation: slideIn 0.2s ease-out;
  }

  .modal-header {
            background: #007bff;
            color: black;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
            text-align: center;
            padding: 20px;
  }

  .modal-title {
    font-weight: 600;
    font-size: 1.5rem;
    color:rgb(63, 67, 72);
  }

  .modal-body {
    padding: 30px;
    animation: fadeIn 1.2s ease-in-out;
  }

        /* Input Field Animation */
        .form-control {
    border-radius: 5px;
    padding: 15px;
    margin-bottom: 20px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    transition:all 0.3s ease;
  }
        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 8px rgba(0, 123, 255, 0.6);
            
        }

        /* Button Hover Effect */
        .btn-block {
    background-color: #007bff;
    color: #fff;
    font-size: 16px;
    padding: 12px;
    border-radius: 5px;
    transition: all 0.3s ease;
  }

  .btn-block:hover {
    background-color: #0056b3;
    transform: translateY(-2px);
  }

  .gray_text {
    color: #777;
  }
  .text-center a {
    text-decoration: none;
    color: #007bff;
    transition: color 0.3s ease;
  }

  .text-center a:hover {
    text-decoration: underline;
    color: #0056b3;
  }

        /* Fade-In Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Slide-In Animation */
        @keyframes slideIn {
            0% {
                transform: translateY(-20px);
                opacity: 0;
            }
            100% {
                transform: translateY(0);
                opacity: 1;
            }
            
        }
        /* For mobile responsiveness */
  @media (max-width: 768px) {
    .modal-dialog {
      max-width: 90%;
    }
  }
    </style>
</head>

<body>

    <!-- Login Modal (Auto Opens on Page Load) -->
    <div class="modal fade show" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true" style="display: block;">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title" id="loginModalLabel">Admin | Sign in</h3>
                </div>
                <div class="modal-body">
                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label">Your Username</label>
                            <input type="text" class="form-control" name="username" placeholder="Enter username" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" placeholder="Enter password" required>
                        </div>
                        <button type="submit" name="login" class="btn btn-primary w-100">LOGIN</button>
                    </form>
                    <p class="text-center mt-3"><a href="../index.php">Back to Home</a></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Auto Show Modal on Page Load -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var loginModal = new bootstrap.Modal(document.getElementById('loginModal'), {
                backdrop: 'static', // Prevent closing by clicking outside
                keyboard: false // Prevent closing with Escape key
            });
            loginModal.show();
        });
    </script>

</body>

</html>