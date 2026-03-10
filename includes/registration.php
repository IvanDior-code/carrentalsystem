<?php
session_start();
include('config.php');

if (isset($_POST['signup'])) {
    $fname = trim($_POST['fullname']);
    $email = trim($_POST['emailid']);
    $mobile = trim($_POST['mobileno']);
    $password = md5(trim($_POST['password']));
    $address = trim($_POST['address']);
    $city = trim($_POST['city']);

    // Check if email already exists
    $sql = "SELECT EmailId FROM tblusers WHERE EmailId = :email";
    $query = $dbh->prepare($sql);
    $query->bindParam(':email', $email, PDO::PARAM_STR);
    $query->execute();

    if ($query->rowCount() > 0) {
        echo "<script>alert('Email already exists. Please use a different email.');</script>";
    } else {
        // Insert new user into the database
        $sql = "INSERT INTO tblusers (FullName, EmailId, ContactNo, Password, Address, City) 
                VALUES (:fname, :email, :mobile, :password, :address, :city)";
        $query = $dbh->prepare($sql);
        $query->bindParam(':fname', $fname, PDO::PARAM_STR);
        $query->bindParam(':email', $email, PDO::PARAM_STR);
        $query->bindParam(':mobile', $mobile, PDO::PARAM_STR);
        $query->bindParam(':password', $password, PDO::PARAM_STR);
        $query->bindParam(':address', $address, PDO::PARAM_STR);
        $query->bindParam(':city', $city, PDO::PARAM_STR);
        $query->execute();

        if ($dbh->lastInsertId()) {
            echo "<script>alert('Registration successful. Now you can login');</script>";
        } else {
            echo "<script>alert('Something went wrong. Please try again');</script>";
        }
        header('Location: login.php');
    }
}
?>

<!-- Signup Modal -->
<div class="modal fade" id="signupModal" tabindex="-1" aria-labelledby="signupModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="signupModalLabel">Sign Up</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="post" name="signup">
                    <div class="form-grid">
                        <!-- Full Name (Spans Both Columns) -->
                        <div class="full-width">
                            <div class="mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" class="form-control" name="fullname" placeholder="Enter your full name" required>
                            </div>
                        </div>
                        <!-- Left Column -->
                        <div class="form-column">
                            <div class="mb-3">
                                <label class="form-label">Mobile Number</label>
                                <input type="text" class="form-control" name="mobileno" placeholder="Enter mobile number" maxlength="10" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" class="form-control" name="emailid" id="emailid" placeholder="Enter email" required>
                            </div>
                        </div>
                        <!-- Right Column -->
                        <div class="form-column">
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control" name="password" placeholder="Enter password" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" name="confirmpassword" placeholder="Confirm password" required>
                            </div>
                        </div>
                        <!-- Address and City (Spans Both Columns) -->
                        <div class="full-width1">
                            <div class="mb-3">
                                <label class="form-label">Address</label>
                                <input type="text" class="form-control" name="address" placeholder="Enter your address" required>
                            </div>
                            </div>
                            <div class="full-width1"> 
                            <div class="mb-3">
                                <label class="form-label">City</label>
                                <input type="text" class="form-control" name="city" placeholder="Enter your city" required>
                            </div>
                        </div>
                        </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="termsAgree" required>
                        <label class="form-check-label" for="termsAgree">I Agree with <a href="../includes/">Terms and Conditions</a></label>
                    </div>
                    <button type="submit" name="signup" class="btn">SIGN UP</button>
                </form>
                <p class="text-center mt-3">
                    Already have an account? <a href="../includes/login.php" data-bs-toggle="modal" data-bs-target="#loginModal">Login Here</a>
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Custom Styling -->
<style>
    /* Background Styling */
    body {
        background: url('../admin/img/login-bg.jpg') no-repeat center center fixed;
        background-size: cover;
        animation: fadeIn 1.5s ease-in-out;
        background-color: rgb(89, 133, 180);
    }

    /* Modal Styling */
    .modal-content {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 12px;
        animation: slideIn 0.8s ease-in-out;
        box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.3);
    }

    .modal-dialog {
        max-width: 550px; /* Increased width for two columns */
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

    .modal-title {
        font-weight: 600;
        font-size: 1.5rem;
    }

    .modal-body {
        padding: 30px;
        animation: fadeIn 1.5s ease-in-out;
    }

    /* Two-Column Layout Using CSS Grid */
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr; /* Two equal columns */
        gap: 15px; /* Space between columns */
    }

    /* Full-width elements (e.g., Full Name, Address, City) */
    .full-width {
        grid-column: span 2; /* Span across both columns */
    }

    .full-width1 {
        grid-column: span 1; /* Span across both columns */
    }
    /* Input Field Styling */
    .form-control {
        border-radius: 5px;
        padding: 12px;
        margin-bottom: 15px;
        text-align: center;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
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

    /* Link Styling */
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

    /* Mobile Responsiveness */
    @media (max-width: 768px) {
        .modal-dialog {
            max-width: 90%;
        }
        .form-grid {
            grid-template-columns: 1fr; /* Stack columns on mobile */
        }
        .full-width {
            grid-column: span 1; /* Reset full-width elements */
        }
    }
</style>

<!-- Include Bootstrap JS -->
<!--<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>-->