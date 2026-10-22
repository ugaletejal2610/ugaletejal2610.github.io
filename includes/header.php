<?php
$pageTitle = $pageTitle ?? 'Tejal Ugale | .NET Developer';
$pageDescription = $pageDescription ?? 'Tejal Ugale — .NET Developer building practical, responsive web applications and role-based CRM solutions.';
$currentPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#f8fbff">
  <meta name="description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>">
  <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: { extend: {
        fontFamily: { sans: ['DM Sans', 'sans-serif'], display: ['Manrope', 'sans-serif'] },
        colors: { ink: '#0a1228', bluebrand: '#b8924a', skysoft: '#f5f7fa', blue: {50:'#f1f4fa',100:'#e3e8f3',200:'#c9d3ea',300:'#9fb0d4',400:'#6f86b8',500:'#40578f',600:'#1d2f66',700:'#14204a',800:'#0f1938',900:'#0a1228'} },
        boxShadow: { soft: '0 18px 60px rgba(28, 72, 140, .10)' }
      }}
    };
  </script>
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.6.0/uicons-regular-rounded/css/uicons-regular-rounded.css">
  <link rel="stylesheet" href="assets/css/premium.css">
</head>
<body class="bg-white text-slate-700 antialiased">
<div class="page-glow" aria-hidden="true"></div>
<header class="fixed inset-x-0 top-0 z-50 border-b border-blue-100/70 bg-white/90 backdrop-blur-xl">
  <nav class="mx-auto flex max-w-6xl items-center justify-between px-5 py-4 lg:px-8" aria-label="Main navigation">
    <a href="index.php" class="flex items-center gap-3" aria-label="Tejal Ugale home">
      <span class="brand-mark">TU</span>
      <span class="font-display text-base font-extrabold tracking-tight text-ink">Tejal Ugale<span class="text-bluebrand">.</span></span>
    </a>
    <button id="menu-toggle" class="rounded-xl border border-slate-200 p-2 text-ink md:hidden" aria-expanded="false" aria-controls="nav-links" aria-label="Toggle navigation">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
    </button>
    <div id="nav-links" class="nav-links hidden md:flex md:items-center md:gap-6">
      <a href="index.php#about" class="nav-link">About</a>
      <a href="index.php#skills" class="nav-link">Skills</a>
      <a href="index.php#projects" class="nav-link">Projects</a>
      <a href="index.php#contact" class="nav-link">Contact</a>
      <a href="files/tejal-ugale-resume.pdf" download class="button-primary nav-resume">Download CV <span aria-hidden="true"><i class="fi fi-rr-arrow-small-right ic-ne"></i></span></a>
    </div>
  </nav>
</header>
<main>
