<?php
/* ==========================================================================
   includes/nav.php
   Sticky navigation bar. Links are generated from $navLinks in data.php.
   The hamburger button is toggled by js/script.js on small screens.
   ========================================================================== */
?>
<!-- Thin bar at the very top that fills up as you scroll -->
<div class="scroll-progress" id="scrollProgress"></div>

<header class="navbar" id="top">
    <div class="nav-inner">

        <!-- Nickname logo -->
        <a href="#top" class="logo" aria-label="<?php echo htmlspecialchars($profile['name']); ?> - back to top">NAYI</a>

        <!-- Hamburger button (visible on mobile only) -->
        <button class="nav-toggle" id="navToggle" aria-label="Open menu" aria-expanded="false" aria-controls="navMenu">
            <span></span><span></span><span></span>
        </button>

        <!-- Navigation links -->
        <nav class="nav-menu" id="navMenu">
            <ul>
                <?php foreach ($navLinks as $id => $label): ?>
                    <li><a href="#<?php echo $id; ?>" class="nav-link"><?php echo htmlspecialchars($label); ?></a></li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <a href="#contact" class="btn btn-sm nav-cta">Let's Talk <?php echo icon('arrow-up-right'); ?></a>

    </div>
</header>
