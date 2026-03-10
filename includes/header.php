<?php 
session_start();
include('config.php');
error_reporting(0);
?>
<header>
  <div class="default-header">
    <div class="container">
      <div class="row">
        <div class="col-sm-3 col-md-2">
          <div class="logo">
            <a href="../index.php"><img src="assets/images/logo.png" alt="Logo"/></a>
          </div>
        </div>
        <div class="col-sm-9 col-md-10">
          <div class="header_info">
          
          <?php
          // Fetch Contact Info
          $sql = "SELECT EmailId, ContactNo FROM tblcontactusinfo";
          $query = $dbh->prepare($sql);
          $query->execute();
          $results = $query->fetchAll(PDO::FETCH_OBJ);
          
          if (!empty($results)) {
              $email = htmlentities($results[0]->EmailId);
              $contactno = htmlentities($results[0]->ContactNo);
          } else {
              $email = "N/A";
              $contactno = "N/A";
          }
          ?>

          <!-- Contact Information -->
          <div class="header_widgets">
            <div class="circle_icon"><i class="fa fa-envelope" aria-hidden="true"></i></div>
            <p class="uppercase_text">For Support Mail us:</p>
            <a href="mailto:<?php echo $email; ?>"><?php echo $email; ?></a>
          </div>
          <div class="header_widgets">
            <div class="circle_icon"><i class="fa fa-phone" aria-hidden="true"></i></div>
            <p class="uppercase_text">Service Helpline Call Us:</p>
            <a href="tel:<?php echo $contactno; ?>"><?php echo $contactno; ?></a>
          </div>

          <div class="social-follow">
            <!-- Social icons here if needed -->
          </div>

          <!-- User Login -->
          <?php if (empty($_SESSION['login'])) { ?>
            <div class="login_btn">
              <a href="includes/login.php" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#loginModal">Login / Register</a>
            </div>
          <?php } else { 
            echo "<p>Welcome to Car Rental</p>"; 
          } ?>
          
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Navigation -->
  <nav id="navigation_bar" class="navbar navbar-default">
    <div class="container">
      <div class="navbar-header">
        <button id="menu_slide" data-target="#navigation" aria-expanded="false" data-toggle="collapse" class="navbar-toggle collapsed" type="button">
          <span class="sr-only">Toggle navigation</span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
        </button>
      </div>
      <div class="header_wrap">
        <div class="user_login">
          <ul>
            <li class="dropdown">
              <a href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fa fa-user-circle" aria-hidden="true"></i>
                <?php 
                // Fetch User Full Name if logged in
                if (!empty($_SESSION['login'])) {
                    $email = $_SESSION['login'];
                    $sql = "SELECT FullName FROM tblusers WHERE EmailId=:email";
                    $query = $dbh->prepare($sql);
                    $query->bindParam(':email', $email, PDO::PARAM_STR);
                    $query->execute();
                    $results = $query->fetchAll(PDO::FETCH_OBJ);
                    if (!empty($results)) {
                        echo htmlentities($results[0]->FullName);
                    }
                }
                ?>
                <i class="fa fa-angle-down" aria-hidden="true"></i>
              </a>
              <ul class="dropdown-menu">
                <?php if (!empty($_SESSION['login'])) { ?>
                  <li><a href="profile.php">Profile Settings</a></li>
                  <li><a href="update-password.php">Update Password</a></li>
                  <li><a href="my-booking.php">My Booking</a></li>
                  <li><a href="post-testimonial.php">Post a Testimonial</a></li>
                  <li><a href="my-testimonials.php">My Testimonial</a></li>
                  <li><a href="logout.php">Sign Out</a></li>
                <?php } ?>
              </ul>
            </li>
          </ul>
        </div>

        <!-- Search Bar -->
        <div class="header_search">
          <div id="search_toggle"><i class="fa fa-search" aria-hidden="true"></i></div>
          <form action="search.php" method="post" id="header-search-form">
            <input type="text" placeholder="Search..." name="searchdata" class="form-control" required>
            <button type="submit"><i class="fa fa-search" aria-hidden="true"></i></button>
          </form>
        </div>
      </div>

      <!-- Main Navigation Links -->
      <div class="collapse navbar-collapse" id="navigation">
        <ul class="nav navbar-nav">
          <li><a href="index.php">Home</a></li>
          <li><a href="page.php?type=aboutus">About Us</a></li>
          <li><a href="car-listing.php">Car Listing</a></li>
          <li><a href="page.php?type=faqs">FAQs</a></li>
          <li><a href="contact-us.php">Contact Us</a></li>
        </ul>
      </div>
    </div>
  </nav>
  <!-- Navigation End -->
</header>
