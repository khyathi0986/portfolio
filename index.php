<?php
$name = "Naraharisetti Khyathi Prasoona";
$date = date("d-m-Y");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Naraharisetti Khyathi Prasoona | Portfolio</title>

    <link rel="stylesheet" href="style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://kit.fontawesome.com/your-kit-id.js" crossorigin="anonymous"></script>
</head>

<body>

<nav id="navbar">
    <div class="logo">Portfolio</div>

    <ul>
        <li><a href="#home">Home</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#education">Education</a></li>
        <li><a href="#skills">Skills</a></li>
        <li><a href="#projects">Projects</a></li>
        <li><a href="#certificates">Certificates</a></li>
        <li><a href="#contact">Contact</a></li>
    </ul>
</nav>


<section id="home" class="hero">

    <div class="hero-text">

        

        <h1><?php echo $name; ?></h1>

        <h2>Computer Science Engineering Student</h2>

        <p>
            Passionate about Web Development, Cloud Computing,
            IoT and Software Development.
        </p>

        <div class="buttons">

            <a href="#contact" class="btn">Contact Me</a>

            <a href="assets/Resume.pdf" download class="btn btn2">
                Download Resume
            </a>

        </div>

    </div>

</section>


<section id="about">

    <h2 class="title">About Me</h2>

    <div class="card">

        <p>

            I am an Integrated M.Tech Computer Science student with
            strong interest in software engineering, cloud computing,
            IoT and full stack development.

            I enjoy solving real-world problems and continuously
            improving my technical skills through projects and
            certifications.

        </p>

    </div>

</section>



<section id="education">

<h2 class="title">Education</h2>

<div class="cards">

<div class="card">

<h3>Integrated M.Tech</h3>

<p>Computer Science & Engineering</p>

<p>VIT-AP University</p>

<p>CGPA : 8.91</p>

</div>


<div class="card">

<h3>Intermediate</h3>

<p>Narayana Junior College</p>

<p>96%</p>

</div>

</div>

</section>



<section id="skills">

<h2 class="title">Skills</h2>

<div class="skill-container">

<span>Python</span>

<span>Java</span>

<span>C++</span>

<span>SQL</span>

<span>HTML</span>

<span>CSS</span>

<span>JavaScript</span>

<span>Git</span>

<span>GitHub</span>

<span>VS Code</span>

<span>MATLAB</span>

<span>Cloud Computing</span>

<span>IoT</span>

</div>

</section>



<section id="projects">

<h2 class="title">Projects</h2>

<div class="cards">

<div class="card">

<h3>EnerGenius</h3>

<p>

IoT based Energy Management System

for monitoring and optimizing

energy consumption.

</p>

</div>


<div class="card">

<h3>Sentiment Analysis</h3>

<p>

Cloud based sentiment analysis

of product reviews using

Natural Language Processing.

</p>

</div>


<div class="card">

<h3>Employee Payroll System</h3>

<p>

Payroll Management System

using Java and MySQL.

</p>

</div>

</div>

</section>



<section id="certificates">

<h2 class="title">Certifications</h2>

<div class="cards">

<div class="card">

<p>MATLAB Programming</p>

</div>

<div class="card">

<p>Digital Image Processing using MATLAB</p>

</div>

<div class="card">

<p>Hedera Hashgraph Developer</p>

</div>

<div class="card">

<p>Java Programming - GeeksforGeeks</p>

</div>

</div>

</section>



<section id="contact">

<h2 class="title">Contact</h2>

<div class="card">

<p>Email : khyathi0986@gmail.com</p>

<p>Phone : +91-9676515191</p>

<p>GitHub : github.com/yourusername</p>

<p>LinkedIn : linkedin.com/in/yourprofile</p>

</div>

</section>



<footer>

<p>

© 2026 Naraharisetti Khyathi Prasoona

</p>

</footer>


<script src="script.js"></script>

</body>
</html>