<?php
session_start();
include('config.php');

if(isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = md5(trim($_POST['password']));

    // Prepare SQL Query
    $sql = "SELECT id, FullName FROM tblusers WHERE EmailId = :email AND Password = :password";
    $query = $dbh->prepare($sql);
    $query->bindParam(':email', $email, PDO::PARAM_STR);
    $query->bindParam(':password', $password, PDO::PARAM_STR);
    $query->execute();

    // Check if user exists
    if($query->rowCount() > 0) {
        $result = $query->fetch(PDO::FETCH_ASSOC);

        // Set session variables
        $_SESSION['user_id'] = $result['id'];
        $_SESSION['login'] = $email;
        $_SESSION['fname'] = $result['FullName'];

        // Redirect to index page
        header("Location: ../index.php");
        exit();
    } else {
        echo "<script>alert('Invalid email or password');</script>";
    }
}
?>

<!-- Login Modal (Only Loads When Included in index.php) -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="loginModalLabel">User Login</h3>
              <!--  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>-->
            </div>
            <div class="modal-body">
                <form method="post">
                    <div class="mb-4">
                        <label class="form-label">Email Address</label>
                        <input type="email" class="form-control" name="email" placeholder="Enter email" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" placeholder="Enter password" required>
                    </div>
                    <button type="submit" name="login" class="btn btn-primary w-100">LOGIN</button>
                </form>
                <p class="text-center mt-4">
                    <a href="forgotpassword.php">Forgot Password?</a> |
                    <a href="registration.php">Sign Up</a>
                </p>
            </div>
        </div>
    </div>
</div>

<style>
         /* Background Styling */
   body {
            background: url('../admin/img/login-bg.jpg') no-repeat center center fixed;
            background-size: cover;
           /* background-color:rgb(89, 133, 180);*/
           animation: fadeIn 1.5s ease-in-out;
        }

        /* Modal Animation */
        .modal-content {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 12px;
            animation: slideIn 0.8s ease-in-out;
            box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.3);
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
    align-items: center;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    transition:all 0.3s ease;
    width: 100%;
  }
        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 8px rgba(0, 123, 255, 0.6);
            
        }


        /* Button Hover Effect */
    .btn {
    background-color: #007bff;
    color: #fff;
    font-size: 16px;
    padding: 12px;
    border-radius: 5px;
    transition: all 0.3s ease;
    width: 100%;
  }

  .btn:hover {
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