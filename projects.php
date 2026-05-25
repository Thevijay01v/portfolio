<!-- portfolio-card.php -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Portfolio Projects</title>

  <style>
    *{
      margin:0;
      padding:0;
      box-sizing:border-box;
      font-family: Arial, sans-serif;
    }

    body{
      background:#05051b;
      color:white;
      padding:40px 20px;
    }

    .projects{
      max-width:1200px;
      margin:auto;
    }

    .title{
      text-align:center;
      font-size:40px;
      margin-bottom:40px;
      color:#fff;
    }

    .project-container{
      display:grid;
      grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
      gap:25px;
    }

    .project-card{
      background:#11112b;
      border-radius:50px;
      overflow:hidden;
      transition:0.3s ease;
      box-shadow:0 4px 15px rgba(0,0,0,0.4);
    }

    .project-card:hover{
      transform:translateY(-8px);
    }

  .project-image{
  width:100%;
  height:280px;
  object-fit:contain;
  background:#0d0d25;
  padding:15px;
  display:block;
}
    .project-content{
      padding:20px;
    }

    .project-title{
      font-size:24px;
      margin-bottom:10px;
      color:#fff;
    }

    .project-desc{
      color:#cfcfcf;
      line-height:1.6;
      margin-bottom:20px;
    }

    .buttons{
      display:flex;
      gap:15px;
      flex-wrap:wrap;
    }

    .btn{
      text-decoration:none;
      padding:10px 18px;
      border-radius:8px;
      font-size:15px;
      font-weight:bold;
      transition:0.3s;
      display:inline-block;
    }

    .github-btn{
      background:#7b2cff;
      color:white;
    }

    .github-btn:hover{
      background:#5e19d4;
    }

    .demo-btn{
      border:1px solid #7b2cff;
      color:#7b2cff;
    }

    .demo-btn:hover{
      background:#7b2cff;
      color:white;
    }

    @media(max-width:768px){
  .project-image{
    height:300px;
  }}
  </style>
</head>
<body>

<section class="projects">

  <h1 class="title">My Projects</h1>

  <div class="project-container">

    <!-- Project Card -->
    <div class="project-card">

      <!-- Your Image -->
      <img 
        src="images/projects.png" 
        alt="Vijay Portfolio" 
        class="project-image"
      >

      <div class="project-content">

        <h2 class="project-title">Portfolio Website</h2>

        <p class="project-desc">
          Personal portfolio website built using HTML, CSS, JavaScript, MySql and PHP.
        </p>

        <div class="buttons">

          <!-- GitHub Button -->
          <a 
            href="https://github.com/VIJAY5224" 
            target="_blank" 
            class="btn github-btn"
          >
            Reach User on GitHub
          </a>

        
        </div>

      </div>
    </div>

  </div>

</section>

</body>
</html>