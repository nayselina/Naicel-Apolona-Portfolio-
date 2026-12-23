<?php
/* ==========================================================================
   includes/header.php
   Opens the HTML document: <head>, fonts, stylesheet and the <body> tag.
   $profile comes from data.php (loaded in index.php before this file).
   ========================================================================== */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo htmlspecialchars($profile['name'] . ' - ' . $profile['tagline']); ?>">
    <title><?php echo htmlspecialchars($profile['name']); ?> | Portfolio</title>

    <!-- Google Fonts: Poppins (body text) + Anton (big landing page lettering) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Poppins:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap" rel="stylesheet">

    <!-- Tells the CSS that JavaScript is on, so scroll animations can start hidden.
         Without JavaScript, everything simply stays visible. -->
    <script>document.documentElement.classList.add('js');</script>

    <!-- Main stylesheet -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
