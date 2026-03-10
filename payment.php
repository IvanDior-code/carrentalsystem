<?php
session_start();
include('config.php');

if (isset($_POST['submit_payment'])) {
    $user_id = $_SESSION['user_id']; // Assuming the user is logged in
    $payment_method = $_POST['payment_method'];

    // Initialize empty variables
    $card_number = $expiry_date = $cvv = $paypal_email = $bank_name = $account_number = $mobile_money_number = $orange_money_number = null;

    if ($payment_method == 'Credit Card') {
        $card_number = $_POST['card_number'];
        $expiry_date = $_POST['expiry_date'];
        $cvv = $_POST['cvv'];
    } elseif ($payment_method == 'PayPal') {
        $paypal_email = $_POST['paypal_email'];
    } elseif ($payment_method == 'Bank Transfer') {
        $bank_name = $_POST['bank_name'];
        $account_number = $_POST['account_number'];
    } elseif ($payment_method == 'Mobile Money') {
        $mobile_money_number = $_POST['mobile_money_number'];
    } elseif ($payment_method == 'Orange Money') {
        $orange_money_number = $_POST['orange_money_number'];
    }

    // Insert into database
    $sql = "INSERT INTO payments (user_id, payment_method, card_number, expiry_date, cvv, paypal_email, bank_name, account_number, mobile_money_number, orange_money_number) 
            VALUES (:user_id, :payment_method, :card_number, :expiry_date, :cvv, :paypal_email, :bank_name, :account_number, :mobile_money_number, :orange_money_number)";
    
    $query = $dbh->prepare($sql);
    $query->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $query->bindParam(':payment_method', $payment_method, PDO::PARAM_STR);
    $query->bindParam(':card_number', $card_number, PDO::PARAM_STR);
    $query->bindParam(':expiry_date', $expiry_date, PDO::PARAM_STR);
    $query->bindParam(':cvv', $cvv, PDO::PARAM_STR);
    $query->bindParam(':paypal_email', $paypal_email, PDO::PARAM_STR);
    $query->bindParam(':bank_name', $bank_name, PDO::PARAM_STR);
    $query->bindParam(':account_number', $account_number, PDO::PARAM_STR);
    $query->bindParam(':mobile_money_number', $mobile_money_number, PDO::PARAM_STR);
    $query->bindParam(':orange_money_number', $orange_money_number, PDO::PARAM_STR);
    
    if ($query->execute()) {
        echo "<script>alert('Payment method saved successfully!');</script>";
    } else {
        echo "<script>alert('Something went wrong. Please try again.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Method</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<div class="container mt-5">
    <h2 class="text-center">Select Payment Method</h2>
    <form method="post">
        <div class="mb-3">
            <label class="form-label">Choose Payment Method</label>
            <select class="form-select" name="payment_method" id="payment_method" required>
                <option value="">Select Method</option>
                <option value="Credit Card">Credit Card</option>
                <option value="PayPal">PayPal</option>
                <option value="Bank Transfer">Bank Transfer</option>
                <option value="Mobile Money">Mobile Money</option>
                <option value="Orange Money">Orange Money</option>
            </select>
        </div>

        <!-- Credit Card Fields -->
        <div id="credit_card_fields" style="display: none;">
            <div class="mb-3">
                <label class="form-label">Card Number</label>
                <input type="text" class="form-control" name="card_number" placeholder="Enter card number">
            </div>
            <div class="row">
                <div class="col-md-6">
                    <label class="form-label">Expiry Date</label>
                    <input type="text" class="form-control" name="expiry_date" placeholder="MM/YYYY">
                </div>
                <div class="col-md-6">
                    <label class="form-label">CVV</label>
                    <input type="text" class="form-control" name="cvv" placeholder="CVV">
                </div>
            </div>
        </div>

        <!-- PayPal Fields -->
        <div id="paypal_fields" style="display: none;">
            <div class="mb-3">
                <label class="form-label">PayPal Email</label>
                <input type="email" class="form-control" name="paypal_email" placeholder="Enter PayPal email">
            </div>
        </div>

        <!-- Bank Transfer Fields -->
        <div id="bank_transfer_fields" style="display: none;">
            <div class="mb-3">
                <label class="form-label">Bank Name</label>
                <input type="text" class="form-control" name="bank_name" placeholder="Enter bank name">
            </div>
            <div class="mb-3">
                <label class="form-label">Account Number</label>
                <input type="text" class="form-control" name="account_number" placeholder="Enter account number">
            </div>
        </div>

        <!-- Mobile Money Fields -->
        <div id="mobile_money_fields" style="display: none;">
            <div class="mb-3">
                <label class="form-label">Mobile Money Number</label>
                <input type="text" class="form-control" name="mobile_money_number" placeholder="Enter Mobile Money number">
            </div>
        </div>

        <!-- Orange Money Fields -->
        <div id="orange_money_fields" style="display: none;">
            <div class="mb-3">
                <label class="form-label">Orange Money Number</label>
                <input type="text" class="form-control" name="orange_money_number" placeholder="Enter Orange Money number">
            </div>
        </div>

        <button type="submit" name="submit_payment" class="btn btn-primary w-100 mt-3">Save Payment Method</button>
    </form>
</div>

<script>
$(document).ready(function(){
    $('#payment_method').change(function(){
        var method = $(this).val();
        $('#credit_card_fields, #paypal_fields, #bank_transfer_fields, #mobile_money_fields, #orange_money_fields').hide();
        if (method == 'Credit Card') {
            $('#credit_card_fields').show();
        } else if (method == 'PayPal') {
            $('#paypal_fields').show();
        } else if (method == 'Bank Transfer') {
            $('#bank_transfer_fields').show();
        } else if (method == 'Mobile Money') {
            $('#mobile_money_fields').show();
        } else if (method == 'Orange Money') {
            $('#orange_money_fields').show();
        }
    });
});
</script>

</body>
</html>
