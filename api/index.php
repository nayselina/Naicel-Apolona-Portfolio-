<?php
/* ==========================================================================
   api/index.php
   Entry point for Vercel (vercel-php runtime). It runs the normal
   index.php from the project root, so the site works the same as on XAMPP.
   ========================================================================== */
chdir(__DIR__ . '/..');
require __DIR__ . '/../index.php';
