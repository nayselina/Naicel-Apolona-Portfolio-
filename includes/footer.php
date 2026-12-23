<?php
/* ==========================================================================
   includes/footer.php
   Dark footer bar with name, copyright year and "Back to top".
   Also loads the JavaScript file and closes the HTML document.
   ========================================================================== */
?>
<footer class="footer">
    <div class="footer-inner">

        <div class="footer-brand">
            <img class="footer-avatar" src="assets/images/profile-avatar.png" alt="Photo of <?php echo htmlspecialchars($profile['name']); ?>" width="48" height="48">
            <div>
                <strong><?php echo htmlspecialchars($profile['name']); ?></strong>
                <span><?php echo htmlspecialchars($profile['tagline']); ?></span>
            </div>
        </div>

        <p class="footer-copy">&copy; <?php echo date("Y"); ?> <?php echo htmlspecialchars($profile['name']); ?>. All rights reserved.</p>

        <a href="#top" class="footer-top">Back to top <span class="round-link round-link-light"><?php echo icon('arrow-up'); ?></span></a>
    </div>
</footer>

<!-- Floating "back to top" button (appears after scrolling down) -->
<a href="#top" class="to-top" id="toTop" aria-label="Back to top"><?php echo icon('arrow-up'); ?></a>

<!-- Script: menu toggle, smooth scrolling, active link, carousel and animations -->
<script src="js/script.js"></script>
</body>
</html>
