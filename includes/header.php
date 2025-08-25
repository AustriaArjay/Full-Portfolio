<?php
// header.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Arjay Austria — Front-End Developer & Web Designer</title>
  <meta name="description" content="Portfolio of Arjay Austria — Front-End Developer, Web Designer & Multimedia Artist based in Novaliches, Quezon City, Philippines." />

  <!-- Open Graph -->
  <meta property="og:title" content="Arjay Austria — Front-End Developer & Web Designer">
  <meta property="og:description" content="Selected projects, skills, and contact.">
  <meta property="og:type" content="website">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

  <!-- Your Custom CSS -->
  <link rel="preload" href="assets/style.css" as="style">
  <link rel="stylesheet" href="assets/style.css" />
  <link rel="preload" href="assets/pages.css" as="style">
  <link rel="stylesheet" href="assets/pages.css" />
  <link rel="preload" href="assets/about.css" as="style">
  <link rel="stylesheet" href="assets/about.css" />
  <link rel="preload" href="assets/ass.css" as="style">
  <link rel="stylesheet" href="assets/ass.css" />
</head>
<body>
  <a class="skip-link" href="#main">Skip to content</a>

  <header class="site-header">
    <div class="container d-flex justify-content-between align-items-center py-3">
      <a href="index.php" class="brand text-decoration-none fw-bold" aria-label="Arjay Austria home">
        <span class="brand-mark me-2" aria-hidden="true">AA</span>
        <span class="brand-text">Arjay Austria</span>
      </a>

      <button id="navToggle" class="btn btn-outline-secondary d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#siteNav" aria-controls="siteNav" aria-expanded="false" aria-label="Toggle navigation">
        ☰
      </button>

      <nav id="siteNav" class="collapse d-lg-block">
        <ul class="nav">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
          <li class="nav-item"><a class="nav-link" href="skills.php">Skills</a></li>
          <li class="nav-item"><a class="nav-link" href="projects.php">Projects</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main id="main">
