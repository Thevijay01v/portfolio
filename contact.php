<?php
include 'db.php';

if(isset($_POST['send'])){

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO contact_messages(name,email,subject,message)
            VALUES('$name','$email','$subject','$message')";

    if(mysqli_query($conn, $sql)){
        $success = "Message Sent Successfully!";
    }else{
        $error = "Something went wrong!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Contact Me</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    background:#05051b;
    color:white;
    padding:50px 20px;
}

.contact-section{
    max-width:1100px;
    margin:auto;
}

.section-title{
    text-align:center;
    margin-bottom:50px;
    font-size:40px;
}

.contact-container{
    display:flex;
    gap:40px;
    flex-wrap:wrap;
    background:#0b0b25;
    padding:30px;
    border-radius:15px;
}

.contact-form{
    flex:1;
    min-width:300px;
}

.contact-form input,
.contact-form textarea{
    width:100%;
    padding:15px;
    margin-bottom:15px;
    border:none;
    outline:none;
    background:#11112d;
    color:white;
    border-radius:8px;
}

.contact-form textarea{
    height:150px;
    resize:none;
}

.contact-form button{
    background:#7b2cff;
    color:white;
    border:none;
    padding:14px 25px;
    border-radius:8px;
    cursor:pointer;
    transition:0.3s;
    font-size:16px;
}

.contact-form button:hover{
    background:#5d18d4;
}

.contact-info{
    flex:1;
    min-width:250px;
    border-left:2px solid #7b2cff;
    padding-left:30px;
}

.info-box{
    margin-bottom:25px;
}

.info-box i{
    color:#7b2cff;
    margin-right:10px;
}

.success{
    background:green;
    padding:12px;
    margin-bottom:20px;
    border-radius:5px;
}

.error{
    background:red;
    padding:12px;
    margin-bottom:20px;
    border-radius:5px;
}

@media(max-width:768px){

    .contact-container{
        flex-direction:column;
    }

    .contact-info{
        border-left:none;
        border-top:2px solid #7b2cff;
        padding-left:0;
        padding-top:20px;
    }
}

</style>
</head>

<body>

<section class="contact-section">

    <h1 class="section-title">Contact Me</h1>

    <div class="contact-container">

        <!-- Contact Form -->
        <div class="contact-form">

            <?php
            if(isset($success)){
                echo "<div class='success'>$success</div>";
            }

            if(isset($error)){
                echo "<div class='error'>$error</div>";
            }
            ?>

            <form method="POST">

                <input type="text"
                       name="name"
                       placeholder="Your Name"
                       required>

                <input type="email"
                       name="email"
                       placeholder="Your Email"
                       required>

                <input type="text"
                       name="subject"
                       placeholder="Subject"
                       required>

                <textarea name="message"
                          placeholder="Your Message"
                          required></textarea>

                <button type="submit" name="send">
                    Send Message
                    <i class="fa-solid fa-paper-plane"></i>
                </button>

            </form>

        </div>

        <!-- Contact Info -->
        <div class="contact-info">

            <div class="info-box">
                <h3><i class="fa-solid fa-envelope"></i> Email</h3>
                <p>vijayyadav456287@example.com</p>
            </div>

            <div class="info-box">
                <h3><i class="fa-solid fa-phone"></i> Phone</h3>
                <p>+91 8960491912</p>
            </div>

            <div class="info-box">
                <h3><i class="fa-solid fa-location-dot"></i> Location</h3>
                <p>Jaunpur India</p>
            </div>

            <div class="info-box">
                <h3>Follow Me</h3>

              <p>
    <a href="https://github.com/VIJAY5224" target="_blank">
        <i class="fa-brands fa-github"></i>
    </a>

    <a href="https://www.linkedin.com/in/vijay-yadav-9a5433292" target="_blank">
        <i class="fa-brands fa-linkedin"></i>
    </a>

    <a href="https://instagram.com/the_vijay01v" target="_blank">
        <i class="fa-brands fa-instagram"></i>
    </a>
</p>
            </div>

        </div>

    </div>

</section>

</body>
</html>