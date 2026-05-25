<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $profile['name']; ?></title>

<link rel="stylesheet" href="style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<header>

<div class="logo">
<?php echo explode(" ",$profile['name'])[0]; ?>
<span><?php echo explode(" ",$profile['name'])[1]; ?></span>
</div>

<nav>
<a href="index.php" class="active">Home</a>
<a href="about.php">About</a>
<a href="skills.php">Skills</a>
<a href="projects.php">Projects</a>
<a href="Vijayyadav.pdf" download>Resume</a>
<a href="contact.php">Contact</a>
</nav>

<div class="social">
<a href="https://github.com/VIJAY5224">
<i class="fab fa-github"></i>
</a>
<a href="https://www.linkedin.com/in/thevijay01v"><i class="fab fa-linkedin"></i></a>
<i class="fas fa-moon" id="theme"></i>
</div>

</header>

<section class="hero">

<div class="left">

<h3>Hi, I'm</h3>

<h1>
<?php echo explode(" ",$profile['name'])[0]; ?>
<span><?php echo explode(" ",$profile['name'])[1]; ?></span>
</h1>

<h2><?php echo $profile['role']; ?></h2>

<p><?php echo $profile['about']; ?></p>

<div class="buttons">
    <a href="projects.php">
        <button class="purple">View My Work</button>
    </a>

    <a href="contact">
        <button>Contact Me</button>
    </a>
</div>
<div class="social">
<a href="https://github.com/VIJAY5224">
<i class="fab fa-github"></i>
</a>

<a href="https://www.linkedin.com/in/vijay-yadav-9a5433292">
<i class="fab fa-linkedin"></i>
</a>

<a href="mailto:vijaylalyadav456287@gmail.com">
<i class="fas fa-envelope"></i>
</a>
</div>

</div>

<div class="right">
<div class="glow"></div>
<img src="images/vijay.png-removebg-preview.png">
</div>

</section>
<footer>
    <p>© 2026 Vijay Yadav. Designed & Developed by Vijay Yadav</p>
</footer>


<script src="script.js"></script>

</body>
</html>