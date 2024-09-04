<?php
session_start();
if (!isset($_SESSION['customer_id']) || $_SESSION['customer_id'] === '') {
  $_SESSION['customer_id'] = '';
  echo '<script>alert("Not logged in");</script>';
} else {
  echo "<script>alert('You are logged in as " . $_SESSION['customer_id'] . "!');</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | NovaNexus Technologies Sri Lanka</title>
    <link rel="stylesheet" href="./css/about.css" type="text/css">
    <link href="https://kit.fontawesome.com/c32adfdcda.js" crossorigin="anonymous" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
<?php include './template/header.php'; ?>
    <section id="contact" class="hero">
        <div class="heading">
            <h1>Contact Us</h1>
        </div>
        <nav class="nav">
            <ul>
                <li><a href="about.html">About</a></li>
                <li><a href="contact.html">Contact</a></li>
            </ul>
        </nav>
        <div class="container">
            <div class="section-header">
                <h2>Contact Us</h2>
                <p>At NovaNexus, we're here to help you find the perfect computer parts online. Whether you have questions, feedback, or need assistance, please reach out to us. You can contact us via email at example@gmail.com or call us at 0xx xx xx xxx. We look forward to hearing from you!</p><br><br>
            </div>
            <div class="row">
                <div class="contact-info">
                    <div class="contact-info-item">
                        <div class="contact-info-icon">
                            <i class="fas fa-home"></i>
                        </div>
                        <div class="contact-info-content">
                            <h4>Address</h4>
                            <p>Pitipana- <br/> Thalagala Rd, Homagama</p>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="contact-info-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="contact-info-content">
                            <h4>Phone</h4>
                            <p>011-2 99 99 999</p>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="contact-info-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-info-content">
                            <h4>Email</h4>
                            <p>example@gmail.com</p>
                        </div>
                    </div>
                </div>

                <div class="contact-form">
                    <form id="contact-form">
                        <h2>Send Message</h2>
                        <div class="input-box">
                            <input type="text" required="true">
                            <span>Full Name</span>
                        </div>
                        <div class="input-box">
                            <input type="email" required="true">
                            <span>Email</span>
                        </div>
                        <div class="input-box">
                            <textarea required="true"></textarea>
                            <span>Type your message...</span>
                        </div>
                        <div class="input-box">
                            <input type="submit" value="Send">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <?php include './template/footer.html'; ?>
</body>
</html>

