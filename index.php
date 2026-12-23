<?php
/* ==========================================================================
   index.php
   The main (and only) page of the portfolio.
   1. Load the data
   2. Process the contact form (if it was submitted)
   3. Output every section using foreach loops over the data arrays
   ========================================================================== */

// 1. Load all content arrays ($profile, $skills, $projects, ...)
require_once 'data.php';


/* --------------------------------------------------------------------------
   2. CONTACT FORM PROCESSING
   The form posts back to this same page. We validate every field on the
   server, sanitize it with htmlspecialchars(), and show a message.
   No email is actually sent - we just display a confirmation.
   -------------------------------------------------------------------------- */
$form    = ['name' => '', 'email' => '', 'subject' => '', 'message' => '']; // old values
$errors  = [];      // field => error message
$success = '';      // success message

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {

    // Read and trim every field (use ?? '' in case a field is missing)
    foreach ($form as $field => $value) {
        $form[$field] = trim($_POST[$field] ?? '');
    }

    // --- Validation rules ---
    if ($form['name'] === '') {
        $errors['name'] = 'Please enter your name.';
    } elseif (mb_strlen($form['name']) < 2) {
        $errors['name'] = 'Name must be at least 2 characters.';
    }

    if ($form['email'] === '') {
        $errors['email'] = 'Please enter your email address.';
    } elseif (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    if ($form['subject'] === '') {
        $errors['subject'] = 'Please enter a subject.';
    }

    if ($form['message'] === '') {
        $errors['message'] = 'Please write a message.';
    } elseif (mb_strlen($form['message']) < 10) {
        $errors['message'] = 'Message must be at least 10 characters.';
    }

    // --- Result ---
    if (empty($errors)) {
        // Sanitize before printing the name back to the page
        $safeName = htmlspecialchars($form['name'], ENT_QUOTES, 'UTF-8');
        $success  = "Thank you, {$safeName}! Your message has been received. I'll get back to you soon.";

        // Clear the form after a successful submit
        $form = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];
    }
}

/* Small helper to safely print a value inside HTML */
function e($value)
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}


/* --------------------------------------------------------------------------
   Sort certifications newest first (by converting the date text to a timestamp)
   -------------------------------------------------------------------------- */
usort($certifications, function ($a, $b) {
    return strtotime($b['date']) - strtotime($a['date']);
});


/* --------------------------------------------------------------------------
   3. OUTPUT THE PAGE
   -------------------------------------------------------------------------- */
include 'includes/header.php';
include 'includes/nav.php';
?>

<?php
/* Helpers used by the panels below */

// "01" style numbers
function num2($n)
{
    return str_pad($n, 2, '0', STR_PAD_LEFT);
}

// Panel label, e.g. [01] About Me
function panel_label($num, $text)
{
    return '<span class="label"><span class="label-num">' . num2($num) . '</span>' . e($text) . '</span>';
}

// Put featured projects first (used by the carousel and the full list)
usort($projects, function ($a, $b) {
    return (int) !empty($b['featured']) - (int) !empty($a['featured']);
});

// Screenshot inside a laptop or phone frame
function device_frame($project)
{
    $img = '<img src="' . e($project['image']) . '" alt="Screenshot of ' . e($project['title']) . '" loading="lazy">';

    if (($project['device'] ?? 'laptop') === 'phone') {
        return '<span class="device phone"><span class="device-screen">' . $img . '</span></span>';
    }
    return '<span class="device laptop"><span class="device-screen">' . $img . '</span><span class="laptop-base"></span></span>';
}

// Link target: real websites open in a new tab
function project_target($project)
{
    return preg_match('#^https?://#', $project['demo']) ? ' target="_blank" rel="noopener"' : '';
}

?>

<main class="bento">

    <!-- ================================================================
         FULL-SCREEN PAGES (one section per screen)
         ================================================================ -->

        <!-- HERO -->
        <?php
        // Numbers for the stats list
        $liveCount = count(array_filter($projects, function ($p) { return !empty($p['online']); }));
        $latest    = $projects[0];   // first featured project = "latest project" card
        $sparkle   = '<svg viewBox="0 0 24 24"><path d="M12 0c.6 6.4 5.6 11.4 12 12-6.4.6-11.4 5.6-12 12-.6-6.4-5.6-11.4-12-12C6.4 11.4 11.4 6.4 12 0z"/></svg>';
        // Use the cut-out photo when it exists, otherwise the normal one
        $heroPhoto = is_file(__DIR__ . '/' . $profile['photo_cutout']) ? $profile['photo_cutout'] : $profile['photo'];
        ?>
        <section class="panel hero" id="home" data-hero>

            <!-- Decorative pink background (moves slightly with the mouse) -->
            <div class="hero-bg" aria-hidden="true">
                <span class="hero-dots"></span>
                <span class="blob blob-1" style="--d: 26"></span>
                <span class="blob blob-2" style="--d: -18"></span>
                <span class="blob blob-3" style="--d: 34"></span>
                <span class="sparkle sp-1" style="--d: 40"><?php echo $sparkle; ?></span>
                <span class="sparkle sp-2" style="--d: -30"><?php echo $sparkle; ?></span>
                <span class="sparkle sp-3" style="--d: 24"><?php echo $sparkle; ?></span>
                <span class="sparkle sp-4" style="--d: -44"><?php echo $sparkle; ?></span>
                <span class="hero-spot"></span>
            </div>

            <!-- Left: greeting, name, role, buttons, numbers, socials -->
            <div class="hero-text">
                <p class="status-pill"><span class="status-dot"></span><?php echo e($profile['status']); ?></p>
                <p class="hello">Hi, I'm</p>
                <h1><?php echo e($profile['name']); ?></h1>

                <!-- Typing effect: JS cycles through the words in data-words.
                     Without JS, the normal tagline is shown. -->
                <p class="hero-role">
                    <span class="typed" data-words="<?php echo e(json_encode($profile['roles'])); ?>"><?php echo e($profile['tagline']); ?></span>
                </p>

                <div class="hero-buttons">
                    <a href="#projects" class="btn">View My Projects <?php echo icon('lu-arrow-right'); ?></a>
                    <a href="<?php echo e($profile['resume']); ?>" class="btn btn-outline" download="APOLONA_NAICEL_RESUME.pdf">Download Resume <?php echo icon('lu-download'); ?></a>
                </div>

                <ul class="hero-stats">
                    <li><a href="#projects"><strong><?php echo count($projects); ?></strong><span>Projects</span></a></li>
                    <li><a href="#projects"><strong><?php echo $liveCount; ?></strong><span>Live websites</span></a></li>
                    <li><a href="#certifications"><strong><?php echo count($certifications); ?></strong><span>Certificates</span></a></li>
                </ul>

                <div class="hero-socials">
                    <span class="hero-socials-label">Find me on</span>
                    <a href="<?php echo e($profile['github']); ?>" aria-label="GitHub" target="_blank" rel="noopener"><?php echo icon('lu-github'); ?></a>
                    <a href="<?php echo e($profile['linkedin']); ?>" aria-label="LinkedIn" target="_blank" rel="noopener"><?php echo icon('lu-linkedin'); ?></a>
                    <a href="<?php echo e($profile['facebook']); ?>" aria-label="Facebook" target="_blank" rel="noopener"><?php echo icon('lu-facebook'); ?></a>
                    <a href="<?php echo e($profile['instagram']); ?>" aria-label="Instagram" target="_blank" rel="noopener"><?php echo icon('lu-instagram'); ?></a>
                    <a href="<?php echo e($profile['email_link']); ?>" aria-label="Email" target="_blank" rel="noopener"><?php echo icon('lu-mail'); ?></a>
                </div>
            </div>

            <!-- Right: photo inside a pink arch, vertical word, latest project -->
            <div class="hero-art">
                <p class="hero-word" aria-hidden="true" style="--d: -6"><?php echo e($profile['hero_word']); ?></p>

                <div class="hero-arch" style="--d: 6">
                    <img src="<?php echo e($heroPhoto); ?>" alt="Photo of <?php echo e($profile['name']); ?>">
                </div>

                <a href="<?php echo e($latest['demo']); ?>" class="latest-card" style="--d: 14"<?php echo project_target($latest); ?>>
                    <img src="<?php echo e($latest['image']); ?>" alt="">
                    <span>
                        <small>Latest project<?php echo !empty($latest['online']) ? ' &middot; <em>Live</em>' : ''; ?></small>
                        <strong><?php echo e($latest['title']); ?></strong>
                    </span>
                    <?php echo icon('lu-arrow-up-right'); ?>
                </a>
            </div>
        </section>

        <!-- 01 ABOUT -->
        <section class="panel" id="about">
        <div class="about">
            <div class="about-text">
                <?php echo panel_label(1, 'About Me'); ?>
                <h2>Get to know me</h2>
                <p class="lead"><?php echo e($profile['summary']); ?></p>
                <p class="muted"><?php echo e($profile['summary_more']); ?></p>
                <a href="#experience" class="btn">Learn More <?php echo icon('arrow-right'); ?></a>
            </div>

            <ul class="info-cards">
                <li class="info-card">
                    <span class="icon-box"><?php echo icon('lu-graduation'); ?></span>
                    <span>BSIT Student<br><small>Business Analytics</small></span>
                </li>
                <li class="info-card">
                    <span class="icon-box"><?php echo icon('lu-map-pin'); ?></span>
                    <span>Nasugbu, Batangas</span>
                </li>
                <li class="info-card">
                    <span class="icon-box"><?php echo icon('lu-mail'); ?></span>
                    <a href="<?php echo e($profile['email_link']); ?>" target="_blank" rel="noopener" class="break"><?php echo str_replace('@', '@<wbr>', e($profile['email'])); ?></a>
                </li>
            </ul>
        </div>
        </section>



        <!-- 02 SKILLS -->
        <section class="panel" id="skills">
        <div class="skills">
            <div class="skills-text">
                <?php echo panel_label(2, 'Skills'); ?>
                <h2>What I can do</h2>
                <p class="muted"><?php echo e($profile['skills_intro']); ?></p>

                <ul class="qualities">
                    <?php foreach ($softSkills as $soft): ?>
                        <li><?php echo icon('lu-circle-check'); ?><?php echo e($soft); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="skill-grid">
                <?php foreach ($skills as $group): ?>
                    <div class="skill-card">
                        <span class="icon-box"><?php echo icon($group['icon']); ?></span>
                        <h3><?php echo e($group['category']); ?></h3>
                        <p><?php echo e(implode(' · ', $group['items'])); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        </section>

        <!-- 03 PROJECTS (carousel of compact cards) -->
        <section class="panel" id="projects">
        <div class="projects">
            <div class="projects-text">
                <?php echo panel_label(3, 'Projects'); ?>
                <h2>My Projects</h2>
                <p class="muted">A showcase of my work, from web systems and dashboards to mobile apps.</p>
                <button type="button" class="btn" data-expand="all-projects" aria-expanded="false" aria-controls="all-projects">
                    View All Projects <?php echo icon('arrow-right'); ?>
                </button>

                <!-- Carousel controls (handled by js/script.js) -->
                <div class="carousel-controls">
                    <button type="button" class="carousel-btn" data-prev aria-label="Previous project" disabled><?php echo icon('chevron-left'); ?></button>
                    <span class="carousel-count"><span data-slide-num>01</span> / <?php echo num2(count($projects)); ?></span>
                    <button type="button" class="carousel-btn" data-next aria-label="Next project"><?php echo icon('chevron-right'); ?></button>
                </div>
            </div>

            <div class="carousel">
                <div class="projects-track" data-carousel tabindex="0" aria-label="Projects, scroll sideways for more">
                    <?php foreach ($projects as $project): ?>
                        <article class="pcard">
                            <a href="<?php echo e($project['demo']); ?>" class="project-stage"<?php echo project_target($project); ?> tabindex="-1" aria-hidden="true">
                                <?php echo device_frame($project); ?>
                            </a>
                            <div class="pcard-foot">
                                <div>
                                    <h3><?php echo e($project['title']); ?></h3>
                                    <p>
                                        <?php echo e($project['type'] ?? ''); ?>
                                        <?php if (!empty($project['online'])): ?><span class="live-dot" title="Live website"></span><?php endif; ?>
                                    </p>
                                </div>
                                <a href="<?php echo e($project['demo']); ?>" class="round-link"<?php echo project_target($project); ?> aria-label="Open <?php echo e($project['title']); ?>"><?php echo icon('arrow-right'); ?></a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
                <!-- Thin bar that shows how far the carousel is scrolled -->
                <div class="carousel-progress" aria-hidden="true"><span data-progress></span></div>
            </div>
        </div>
        </section>


    <!-- ================================================================
         ALL PROJECTS (opened by "View All Projects")
         ================================================================ -->
    <section class="panel all-projects" id="all-projects" hidden>
        <div class="panel-head">
            <div>
                <span class="label"><span class="label-num"><?php echo num2(count($projects)); ?></span>All Projects</span>
                <h2>Everything I've built</h2>
            </div>
            <button type="button" class="round-link round-link-outline" data-expand="all-projects" aria-label="Close all projects"><?php echo icon('close'); ?></button>
        </div>

        <div class="projects-grid">
            <?php foreach ($projects as $index => $project): ?>
                <article class="project-card">
                    <a href="<?php echo e($project['demo']); ?>" class="project-stage"<?php echo project_target($project); ?> tabindex="-1" aria-hidden="true">
                        <?php echo device_frame($project); ?>
                    </a>
                    <div class="project-body">
                        <div class="project-meta">
                            <span class="project-num"><?php echo num2($index + 1); ?></span>
                            <span><?php echo e($project['type'] ?? ''); ?></span>
                            <?php if (!empty($project['online'])): ?>
                                <span class="project-live"><span class="status-dot"></span>Live</span>
                            <?php endif; ?>
                        </div>
                        <h3><a href="<?php echo e($project['demo']); ?>"<?php echo project_target($project); ?>><?php echo e($project['title']); ?></a></h3>
                        <p><?php echo e($project['desc']); ?></p>
                        <p class="project-stack"><?php echo e(implode(' · ', $project['tech'])); ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>



        <!-- 04 CERTIFICATIONS -->
        <section class="panel certifications" id="certifications">
            <div class="panel-head">
                <div>
                    <?php echo panel_label(4, 'Certifications'); ?>
                    <h2>Certificates I've earned</h2>
                </div>
                <span class="count-pill"><?php echo count($certifications); ?> Certificates</span>
            </div>

            <ul class="cert-list">
                    <?php foreach ($certifications as $i => $cert): ?>
                        <li>
                            <?php if (!empty($cert['image'])): ?>
                                <!-- Click to open the certificate in the pop-up viewer -->
                                <button type="button" class="cert-row" data-cert-src="<?php echo e($cert['image']); ?>"
                                        data-cert-title="<?php echo e($cert['title']); ?>"
                                        data-cert-meta="<?php echo e($cert['issuer'] . ' · ' . $cert['date']); ?>">
                            <?php else: ?>
                                <div class="cert-row is-static">
                            <?php endif; ?>
                                <span class="icon-box icon-box-sm"><?php echo icon('lu-badge-check'); ?></span>
                                <span class="cert-info">
                                    <span class="cert-title"><?php echo e($cert['title']); ?></span>
                                    <span class="cert-meta"><?php echo e($cert['issuer']); ?> &middot; <?php echo e($cert['date']); ?></span>
                                </span>
                            <?php if (!empty($cert['image'])): ?>
                                    <span class="round-link round-link-sm" aria-hidden="true"><?php echo icon('lu-eye'); ?></span>
                                </button>
                            <?php else: ?>
                                </div>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
        </section>

        <!-- 05 EXPERIENCE -->
        <section class="panel experience" id="experience">
            <?php echo panel_label(5, 'Experience'); ?>
            <h2>Experience</h2>

            <ul class="exp-list">
                <?php foreach ($experience as $exp): ?>
                    <li class="exp-card">
                        <span class="icon-box"><?php echo icon($exp['icon']); ?></span>
                        <div>
                            <span class="exp-date"><?php echo e($exp['date']); ?></span>
                            <h3><?php echo e($exp['title']); ?></h3>
                            <p class="exp-role"><?php echo e($exp['role']); ?></p>
                            <p class="muted"><?php echo e($exp['org']); ?></p>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>



        <!-- 06 EDUCATION -->
        <section class="panel" id="education">
        <div class="education">
            <div class="edu-text">
                <?php echo panel_label(6, 'Education'); ?>
                <h2>My Education</h2>

                <ol class="timeline">
                    <?php foreach ($education as $edu): ?>
                        <li>
                            <h3><?php echo e(!empty($edu['degree']) ? $edu['degree'] : $edu['level']); ?></h3>
                            <p><?php echo e($edu['school']); ?></p>
                            <span><?php echo e($edu['year']); ?></span>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </div>

            <figure class="quote-card">
                <span class="quote-mark" aria-hidden="true">&ldquo;</span>
                <blockquote><?php echo e($profile['quote']); ?></blockquote>
                <figcaption>&mdash; <?php echo e($profile['quote_by']); ?></figcaption>
            </figure>
        </div>
        </section>

        <!-- 07 CONTACT -->
        <section class="panel" id="contact">
        <div class="contact">
            <div class="contact-text">
                <?php echo panel_label(7, 'Contact'); ?>
                <h2>Let's work together</h2>
                <p class="lead">I'm currently open for internship, collaboration and opportunities.</p>
            </div>

            <div class="contact-card">
                <a href="<?php echo e($profile['email_link']); ?>" target="_blank" rel="noopener" class="contact-line">
                    <span class="icon-box icon-box-sm"><?php echo icon('lu-mail'); ?></span>
                    <span class="break"><?php echo str_replace('@', '@<wbr>', e($profile['email'])); ?></span>
                </a>
                <a href="tel:<?php echo e($profile['phone']); ?>" class="contact-line">
                    <span class="icon-box icon-box-sm"><?php echo icon('lu-phone'); ?></span>
                    <span><?php echo e($profile['phone']); ?></span>
                </a>
                <p class="contact-line">
                    <span class="icon-box icon-box-sm"><?php echo icon('lu-map-pin'); ?></span>
                    <span>Nasugbu, Batangas</span>
                </p>
                <div class="socials">
                    <a href="<?php echo e($profile['github']); ?>" aria-label="GitHub" target="_blank" rel="noopener"><?php echo icon('lu-github'); ?></a>
                    <a href="<?php echo e($profile['linkedin']); ?>" aria-label="LinkedIn" target="_blank" rel="noopener"><?php echo icon('lu-linkedin'); ?></a>
                    <a href="<?php echo e($profile['facebook']); ?>" aria-label="Facebook" target="_blank" rel="noopener"><?php echo icon('lu-facebook'); ?></a>
                    <a href="<?php echo e($profile['instagram']); ?>" aria-label="Instagram" target="_blank" rel="noopener"><?php echo icon('lu-instagram'); ?></a>
                    <a href="<?php echo e($profile['email_link']); ?>" aria-label="Email" target="_blank" rel="noopener"><?php echo icon('lu-mail'); ?></a>
                </div>
            </div>

            <!-- Contact form: js/script.js sends it to Web3Forms, which emails it to me.
                 Without JavaScript it posts back to this page for validation only. -->
            <form class="contact-form" id="contact-form" action="index.php#contact" method="post" novalidate data-web3forms>
                <input type="hidden" name="access_key" value="<?php echo e($profile['web3forms_key']); ?>">
                <input type="hidden" name="from_name" value="Portfolio Contact Form">
                <!-- Spam trap: real visitors never see or tick this -->
                <input type="checkbox" name="botcheck" class="botcheck" tabindex="-1" autocomplete="off" aria-hidden="true">

                <div class="form-status" aria-live="polite"></div>

                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo icon('lu-circle-check'); ?> <?php echo $success; /* already sanitized above */ ?></div>
                <?php elseif (!empty($errors)): ?>
                    <div class="alert alert-error">Please fix the errors below and try again.</div>
                <?php endif; ?>

                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" id="name" name="name" value="<?php echo e($form['name']); ?>"
                               class="<?php echo isset($errors['name']) ? 'invalid' : ''; ?>" placeholder="Your name">
                        <?php if (isset($errors['name'])): ?><small class="error"><?php echo $errors['name']; ?></small><?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="<?php echo e($form['email']); ?>"
                               class="<?php echo isset($errors['email']) ? 'invalid' : ''; ?>" placeholder="you@example.com">
                        <?php if (isset($errors['email'])): ?><small class="error"><?php echo $errors['email']; ?></small><?php endif; ?>
                    </div>
                </div>

                <div class="form-group">
                    <label for="subject">Subject</label>
                    <input type="text" id="subject" name="subject" value="<?php echo e($form['subject']); ?>"
                           class="<?php echo isset($errors['subject']) ? 'invalid' : ''; ?>" placeholder="What is this about?">
                    <?php if (isset($errors['subject'])): ?><small class="error"><?php echo $errors['subject']; ?></small><?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" rows="4"
                              class="<?php echo isset($errors['message']) ? 'invalid' : ''; ?>" placeholder="Write your message here..."><?php echo e($form['message']); ?></textarea>
                    <?php if (isset($errors['message'])): ?><small class="error"><?php echo $errors['message']; ?></small><?php endif; ?>
                </div>

                <button type="submit" class="btn">Send Message <?php echo icon('lu-send'); ?></button>
            </form>
        </div>
        </section>

    <!-- Certificate pop-up viewer (filled in by js/script.js) -->
    <dialog class="cert-modal" id="certModal" aria-labelledby="certModalTitle">
        <div class="cert-modal-box">
            <div class="cert-modal-head">
                <div>
                    <h3 id="certModalTitle"></h3>
                    <p class="cert-modal-meta"></p>
                </div>
                <button type="button" class="round-link round-link-outline" data-cert-close aria-label="Close"><?php echo icon('close'); ?></button>
            </div>

            <div class="cert-modal-stage">
                <button type="button" class="carousel-btn cert-nav cert-prev" data-cert-prev aria-label="Previous certificate"><?php echo icon('chevron-left'); ?></button>
                <img class="cert-modal-img" src="" alt="">
                <button type="button" class="carousel-btn cert-nav cert-next" data-cert-next aria-label="Next certificate"><?php echo icon('chevron-right'); ?></button>
            </div>

            <div class="cert-modal-foot">
                <span class="cert-modal-count"></span>
                <a href="#" class="text-link cert-modal-full" target="_blank" rel="noopener">Open full size <?php echo icon('external'); ?></a>
            </div>
        </div>
    </dialog>

    <!-- Page indicator on the right (desktop only) -->
    <nav class="page-dots" aria-label="Pages">
        <?php
        $pages = ['home' => 'Home'] + $navLinks;
        foreach ($pages as $id => $label): ?>
            <a href="#<?php echo $id; ?>" data-label="<?php echo e($label); ?>" aria-label="<?php echo e($label); ?>"></a>
        <?php endforeach; ?>
    </nav>

</main>

<?php include 'includes/footer.php'; ?>
