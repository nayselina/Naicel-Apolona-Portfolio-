/* ==========================================================================
   script.js
   Small vanilla JavaScript (no libraries) for:
     1. Mobile menu (hamburger) toggle
     2. Smooth scrolling for in-page links
     3. Scroll effects: active nav link, progress bar, navbar shadow,
        floating "back to top" button
     4. Scroll reveal animations
     5. Typing effect in the hero
     6. Counting-up numbers in the hero
     7. "View all" toggle for certificates
     8. Projects carousel (arrows, progress bar, drag to scroll)
     9. Open/close buttons ("View All Projects")
     10. Certificate pop-up viewer
     11. Landing page: mouse glow + parallax
   ========================================================================== */

document.addEventListener('DOMContentLoaded', function () {

    // True if the visitor asked their system for less animation
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;


    /* ---------- 1. Mobile menu toggle ---------- */
    var toggle = document.getElementById('navToggle');
    var menu   = document.getElementById('navMenu');

    function closeMenu() {
        menu.classList.remove('open');
        toggle.classList.remove('open');
        toggle.setAttribute('aria-expanded', 'false');
    }

    toggle.addEventListener('click', function () {
        var isOpen = menu.classList.toggle('open');
        toggle.classList.toggle('open', isOpen);
        toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    // Close the menu when pressing Escape
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeMenu();
    });


    /* ---------- 2. Smooth scrolling ---------- */
    document.querySelectorAll('a[href^="#"]').forEach(function (link) {
        link.addEventListener('click', function (event) {
            var id = link.getAttribute('href');
            if (id === '#') return;                 // placeholder links do nothing

            var target = document.querySelector(id);
            if (!target) return;

            event.preventDefault();
            target.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth' });
            closeMenu();                            // close the mobile menu after clicking
        });
    });


    /* ---------- 3. Scroll effects ---------- */
    var links    = document.querySelectorAll('.nav-link, .page-dots a');
    var sections = document.querySelectorAll('main section[id]');
    var navbar   = document.querySelector('.navbar');
    var progress = document.getElementById('scrollProgress');

    function onScroll() {
        var scrollY = window.scrollY;

        // Highlight the nav link of the section currently on screen
        var current = '';
        sections.forEach(function (section) {
            if (section.hidden) return;             // skip closed panels
            if (section.getBoundingClientRect().top <= window.innerHeight / 3) {
                current = section.id;
            }
        });
        links.forEach(function (link) {
            link.classList.toggle('active', link.getAttribute('href') === '#' + current);
        });

        // Progress bar: 0 at the top of the page, 1 at the bottom
        var maxScroll = document.documentElement.scrollHeight - window.innerHeight;
        progress.style.transform = 'scaleX(' + (maxScroll > 0 ? scrollY / maxScroll : 0) + ')';

        // Navbar shadow
        navbar.classList.toggle('scrolled', scrollY > 20);
    }

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();


    /* ---------- 4. Scroll reveal ---------- */
    // Elements that fade/slide in when they scroll into view
    var revealTargets = document.querySelectorAll(
        '.bento-row > .panel'
    );

    revealTargets.forEach(function (el) {
        el.classList.add('reveal');

        // Stagger items that sit side by side in the same grid (max 0.4s)
        var index = Array.prototype.indexOf.call(el.parentElement.children, el);
        el.style.setProperty('--delay', Math.min(index * 0.08, 0.4) + 's');
    });

    if ('IntersectionObserver' in window && !reduceMotion) {
        var revealObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;

                var el = entry.target;
                el.classList.add('visible');
                revealObserver.unobserve(el);

                // When the animation is done, remove the helper classes so the
                // element's normal hover effects work without any delay.
                el.addEventListener('transitionend', function done(event) {
                    if (event.propertyName !== 'opacity') return;
                    el.classList.remove('reveal', 'visible');
                    el.style.removeProperty('--delay');
                    el.removeEventListener('transitionend', done);
                });
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

        revealTargets.forEach(function (el) { revealObserver.observe(el); });
    } else {
        // No animation support: just show everything
        revealTargets.forEach(function (el) { el.classList.remove('reveal'); });
    }


    /* ---------- 5. Typing effect ---------- */
    var typed = document.querySelector('.typed');

    if (typed && !reduceMotion) {
        var words     = JSON.parse(typed.getAttribute('data-words') || '[]');
        var wordIndex = 0;
        var charIndex = 0;
        var deleting  = false;

        typed.textContent = '';
        typed.classList.add('typing');

        function typeLoop() {
            var word = words[wordIndex];

            // Add or remove one letter
            charIndex += deleting ? -1 : 1;
            typed.textContent = word.substring(0, charIndex);

            var delay = deleting ? 45 : 90;          // typing speed (ms)

            if (!deleting && charIndex === word.length) {
                delay = 1600;                        // pause on the full word
                deleting = true;
            } else if (deleting && charIndex === 0) {
                deleting = false;
                wordIndex = (wordIndex + 1) % words.length;
                delay = 350;                         // short pause before next word
            }

            setTimeout(typeLoop, delay);
        }

        if (words.length) setTimeout(typeLoop, 900);  // start after the hero fades in
    }


    /* ---------- 6. Counting-up numbers ---------- */
    document.querySelectorAll('[data-count]').forEach(function (el) {
        if (reduceMotion) return;

        var target   = parseInt(el.getAttribute('data-count'), 10);
        var duration = 1400;                         // ms
        var start    = null;

        function step(timestamp) {
            if (!start) start = timestamp;
            var progress = Math.min((timestamp - start) / duration, 1);
            var eased    = 1 - Math.pow(1 - progress, 3);   // ease-out curve
            el.textContent = Math.round(eased * target);
            if (progress < 1) requestAnimationFrame(step);
        }

        el.textContent = '0';
        setTimeout(function () { requestAnimationFrame(step); }, 700);
    });


    /* ---------- 7. "View all" / "Show fewer" toggles ---------- */
    // Each [data-collapsible] box starts collapsed: items with class "extra"
    // are hidden until its [data-toggle] button is clicked.
    document.querySelectorAll('[data-collapsible]').forEach(function (box) {
        var button = box.querySelector('[data-toggle]');
        if (!button) return;

        box.classList.add('is-collapsed');
        button.setAttribute('aria-expanded', 'false');

        button.addEventListener('click', function () {
            var collapsed = box.classList.toggle('is-collapsed');

            button.textContent = collapsed ? button.getAttribute('data-more') : button.getAttribute('data-less');
            button.setAttribute('aria-expanded', collapsed ? 'false' : 'true');

            // Make sure newly shown items are visible (skip the scroll-reveal fade)
            box.querySelectorAll('.extra').forEach(function (item) {
                item.classList.remove('reveal', 'visible');
            });

            // When collapsing, scroll back to the top of the section
            if (collapsed) {
                box.closest('section').scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth' });
            }
        });
    });


    /* ---------- 8. Projects carousel ---------- */
    var track = document.querySelector('[data-carousel]');

    if (track) {
        var section  = track.closest('section');
        var prevBtn  = section.querySelector('[data-prev]');
        var nextBtn  = section.querySelector('[data-next]');
        var counter  = section.querySelector('[data-slide-num]');
        var progress = section.querySelector('[data-progress]');
        var cards    = track.children;

        // Width of one card plus the gap after it
        function cardStep() {
            var gap = parseFloat(getComputedStyle(track).columnGap) || 0;
            return cards[0].getBoundingClientRect().width + gap;
        }

        function scrollByCards(direction) {
            track.scrollBy({ left: direction * cardStep(), behavior: reduceMotion ? 'auto' : 'smooth' });
        }

        // Update the arrows, the "01 / 08" counter and the progress bar
        function updateCarousel() {
            var maxScroll = track.scrollWidth - track.clientWidth;
            var left      = track.scrollLeft;

            prevBtn.disabled = left <= 2;
            nextBtn.disabled = left >= maxScroll - 2;

            var first = Math.min(cards.length, Math.round(left / cardStep()) + 1);
            counter.textContent = (first < 10 ? '0' : '') + first;

            var visible = track.clientWidth / track.scrollWidth;
            progress.style.width = (visible * 100) + '%';
            progress.style.left  = (maxScroll > 0 ? (left / maxScroll) * (1 - visible) * 100 : 0) + '%';
        }

        prevBtn.addEventListener('click', function () { scrollByCards(-1); });
        nextBtn.addEventListener('click', function () { scrollByCards(1); });

        // Arrow keys when the carousel has keyboard focus
        track.addEventListener('keydown', function (event) {
            if (event.key === 'ArrowLeft')  { event.preventDefault(); scrollByCards(-1); }
            if (event.key === 'ArrowRight') { event.preventDefault(); scrollByCards(1); }
        });

        track.addEventListener('scroll', function () { requestAnimationFrame(updateCarousel); }, { passive: true });
        window.addEventListener('resize', updateCarousel);
        updateCarousel();

        // Click-and-drag with a mouse (touch and trackpads already scroll natively)
        var dragStartX = 0, dragStartScroll = 0, dragging = false, moved = false;

        track.addEventListener('pointerdown', function (event) {
            moved = false;
            if (event.pointerType !== 'mouse' || event.button !== 0) return;
            dragging = true;
            dragStartX = event.clientX;
            dragStartScroll = track.scrollLeft;
        });

        window.addEventListener('pointermove', function (event) {
            if (!dragging) return;
            var distance = event.clientX - dragStartX;
            if (!moved && Math.abs(distance) > 6) {
                moved = true;
                track.classList.add('is-dragging');
            }
            if (moved) track.scrollLeft = dragStartScroll - distance;
        });

        window.addEventListener('pointerup', function () {
            if (!dragging) return;
            dragging = false;
            if (!moved) return;

            // Snap to the nearest card after letting go
            var target = Math.round(track.scrollLeft / cardStep()) * cardStep();
            track.classList.remove('is-dragging');
            track.scrollTo({ left: target, behavior: reduceMotion ? 'auto' : 'smooth' });
        });

        // A drag should not count as a click on the card's link
        track.addEventListener('click', function (event) {
            if (moved) {
                event.preventDefault();
                moved = false;
            }
        }, true);

        // Stop the browser's native image/link dragging
        track.addEventListener('dragstart', function (event) { event.preventDefault(); });
    }


    /* ---------- 9. Open/close buttons ---------- */
    // A button with data-expand="some-id" shows or hides the element with that id.
    // Every button pointing at the same element keeps its aria-expanded in sync.
    document.querySelectorAll('[data-expand]').forEach(function (button) {
        button.addEventListener('click', function () {
            var id     = button.getAttribute('data-expand');
            var target = document.getElementById(id);
            if (!target) return;

            var opening = target.hidden;
            target.hidden = !opening;

            document.querySelectorAll('[data-expand="' + id + '"]').forEach(function (b) {
                b.setAttribute('aria-expanded', opening ? 'true' : 'false');
            });

            var behavior = reduceMotion ? 'auto' : 'smooth';

            if (opening) {
                target.scrollIntoView({ behavior: behavior, block: 'start' });
                // Put the cursor in the first field of a form
                var field = target.querySelector('input, textarea');
                if (field) setTimeout(function () { field.focus({ preventScroll: true }); }, 400);
            } else if (id === 'all-projects') {
                // Closing the full list: go back to the projects panel
                document.getElementById('projects').scrollIntoView({ behavior: behavior, block: 'start' });
            }
        });
    });


    /* ---------- 10. Certificate pop-up viewer ---------- */
    var modal     = document.getElementById('certModal');
    var certRows  = Array.prototype.slice.call(document.querySelectorAll('[data-cert-src]'));

    if (modal && certRows.length && typeof modal.showModal === 'function') {
        var modalImg   = modal.querySelector('.cert-modal-img');
        var modalTitle = modal.querySelector('#certModalTitle');
        var modalMeta  = modal.querySelector('.cert-modal-meta');
        var modalCount = modal.querySelector('.cert-modal-count');
        var modalFull  = modal.querySelector('.cert-modal-full');
        var current    = 0;
        var opener     = null;

        function showCert(index) {
            current = (index + certRows.length) % certRows.length;   // wrap around
            var row = certRows[current];
            modalImg.src           = row.getAttribute('data-cert-src');
            modalImg.alt           = 'Certificate: ' + row.getAttribute('data-cert-title');
            modalTitle.textContent = row.getAttribute('data-cert-title');
            modalMeta.textContent  = row.getAttribute('data-cert-meta');
            modalFull.href         = row.getAttribute('data-cert-src');
            modalCount.textContent = (current + 1) + ' / ' + certRows.length;
        }

        certRows.forEach(function (row, index) {
            row.addEventListener('click', function () {
                opener = row;
                showCert(index);
                modal.showModal();
            });
        });

        modal.querySelector('[data-cert-close]').addEventListener('click', function () { modal.close(); });
        modal.querySelector('[data-cert-prev]').addEventListener('click', function () { showCert(current - 1); });
        modal.querySelector('[data-cert-next]').addEventListener('click', function () { showCert(current + 1); });

        // Click on the dark backdrop (outside the box) closes it
        modal.addEventListener('click', function (event) {
            if (event.target === modal) modal.close();
        });

        // Left / right arrow keys browse the certificates (Escape closes natively)
        modal.addEventListener('keydown', function (event) {
            if (event.key === 'ArrowLeft')  showCert(current - 1);
            if (event.key === 'ArrowRight') showCert(current + 1);
        });

        // Give focus back to the row that opened it
        modal.addEventListener('close', function () {
            if (opener) opener.focus({ preventScroll: true });
        });
    }


    /* ---------- 11. Landing page: mouse glow + parallax ---------- */
    // Elements with a --d value move a little toward the cursor, and a pink glow follows it.
    var hero = document.querySelector('[data-hero]');
    var finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

    if (hero && finePointer && !reduceMotion) {
        var frame = null;

        hero.addEventListener('mousemove', function (event) {
            if (frame) return;
            frame = requestAnimationFrame(function () {
                frame = null;
                var box = hero.getBoundingClientRect();
                var x = event.clientX - box.left;
                var y = event.clientY - box.top;
                hero.style.setProperty('--mx', ((x / box.width) * 2 - 1).toFixed(3));   // -1 .. 1
                hero.style.setProperty('--my', ((y / box.height) * 2 - 1).toFixed(3));
                hero.style.setProperty('--sx', x + 'px');
                hero.style.setProperty('--sy', y + 'px');
            });
        });

        hero.addEventListener('mouseenter', function () { hero.classList.add('is-hovered'); });

        hero.addEventListener('mouseleave', function () {
            hero.classList.remove('is-hovered');
            hero.style.setProperty('--mx', 0);
            hero.style.setProperty('--my', 0);
        });
    }


    /* ---------- 12. Contact form: send to Web3Forms (emails the message to me) ---------- */
    var contactForm = document.querySelector('[data-web3forms]');

    if (contactForm) {
        var statusBox = contactForm.querySelector('.form-status');
        var sendBtn   = contactForm.querySelector('button[type="submit"]');
        var sendLabel = sendBtn.innerHTML;

        // Same rules as the PHP validation in index.php
        function checkField(name, value) {
            if (name === 'name') {
                if (!value) return 'Please enter your name.';
                if (value.length < 2) return 'Name must be at least 2 characters.';
            }
            if (name === 'email') {
                if (!value) return 'Please enter your email address.';
                if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) return 'Please enter a valid email address.';
            }
            if (name === 'subject' && !value) return 'Please enter a subject.';
            if (name === 'message') {
                if (!value) return 'Please write a message.';
                if (value.length < 10) return 'Message must be at least 10 characters.';
            }
            return '';
        }

        function showFieldError(input, message) {
            var group = input.closest('.form-group');
            var small = group.querySelector('small.error');
            input.classList.toggle('invalid', !!message);
            if (message) {
                if (!small) {
                    small = document.createElement('small');
                    small.className = 'error';
                    group.appendChild(small);
                }
                small.textContent = message;
            } else if (small) {
                small.remove();
            }
        }

        function showStatus(type, html) {
            statusBox.innerHTML = html ? '<div class="alert alert-' + type + '">' + html + '</div>' : '';
        }

        // Clear a field's error as soon as it is fixed
        contactForm.addEventListener('input', function (event) {
            var input = event.target;
            if (input.classList.contains('invalid')) {
                showFieldError(input, checkField(input.name, input.value.trim()));
            }
        });

        contactForm.addEventListener('submit', function (event) {
            event.preventDefault();

            // Remove messages left by the PHP version of the form
            contactForm.querySelectorAll('.alert').forEach(function (el) {
                if (!statusBox.contains(el)) el.remove();
            });

            var firstBad = null;
            ['name', 'email', 'subject', 'message'].forEach(function (name) {
                var input = contactForm.elements[name];
                var message = checkField(name, input.value.trim());
                showFieldError(input, message);
                if (message && !firstBad) firstBad = input;
            });

            if (firstBad) {
                showStatus('error', 'Please fix the errors below and try again.');
                firstBad.focus();
                return;
            }

            var data = {};
            new FormData(contactForm).forEach(function (value, key) { data[key] = value; });
            data.subject = 'Portfolio: ' + data.subject.trim();

            sendBtn.disabled = true;
            sendBtn.textContent = 'Sending...';
            showStatus('', '');

            fetch('https://api.web3forms.com/submit', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify(data)
            })
                .then(function (response) {
                    return response.text().then(function (text) {
                        var result;
                        try { result = JSON.parse(text); } catch (e) { result = { success: false, message: 'HTTP ' + response.status }; }
                        return result;
                    });
                })
                .then(function (result) {
                    if (!result.success) throw new Error(result.message || 'Send failed');
                    var name = document.createElement('span');
                    name.textContent = data.name.trim();
                    showStatus('success', 'Thank you, ' + name.innerHTML + '! Your message has been sent. I\'ll get back to you soon.');
                    contactForm.reset();
                })
                .catch(function (error) {
                    console.error('Contact form:', error);
                    var detail = document.createElement('span');
                    detail.textContent = error && error.message ? error.message : String(error);
                    showStatus('error', 'Sorry, your message could not be sent right now. Please try again, or email me directly.' +
                        '<small class="alert-detail">Reason: ' + detail.innerHTML + '</small>');
                })
                .finally(function () {
                    sendBtn.disabled = false;
                    sendBtn.innerHTML = sendLabel;
                });
        });
    }
});
