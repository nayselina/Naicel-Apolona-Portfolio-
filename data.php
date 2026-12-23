<?php
/* ==========================================================================
   data.php
   --------------------------------------------------------------------------
   ALL website content lives here as plain PHP arrays (no database needed).
   To update the portfolio, just edit the values below and refresh the page.
   ========================================================================== */


/* --------------------------------------------------------------------------
   PROFILE - basic personal information
   -------------------------------------------------------------------------- */
$profile = [
    'name'     => 'Naicel P. Apolona',
    'short'    => 'Naicel',                       // used for the navbar logo
    'title'    => 'BS Information Technology Student, Major in Business Analytics',
    'title_short' => 'BSIT Student · Business Analytics',   // shorter version shown in the hero
    'tagline'  => 'Frontend Developer & UI/UX Designer',
    // Words that "type" one after another in the hero section
    'roles'    => ['Frontend Developer', 'UI/UX Designer', 'Mobile App Developer', 'Dashboard Designer'],
    'phone'    => '09269832192',
    'email'    => 'apolona.naicel.p@gmail.com',
    /* Web3Forms access key: forwards contact form messages to the email above.
       (This key is meant to be public; it only allows sending to that email.) */
    'web3forms_key' => 'bbd227d1-5b9e-4e82-8ae2-02051bee5d10',
    'location' => 'Brgy. Mataas na Pulo, Nasugbu, Batangas',
    'github'   => 'https://github.com/nayselina',
    'linkedin' => 'https://www.linkedin.com/in/naicel-apolona-867a0744b/',
    'facebook' => 'https://www.facebook.com/fwairynayi',
    'instagram'=> 'https://www.instagram.com/naiixluv/',
    'status'   => 'Open for OJT / Internship',
    'photo'    => 'assets/images/profile-photo-zoom.jpg', // zoomed-in profile photo (720 x 960, 3:4)
    'photo_cutout' => 'assets/images/profile-cutout.png',  // same photo without background (landing page)
    'hero_word'    => 'DESIGNER',                           // giant word behind the photo on the landing page
    'resume'   => 'assets/APOLONA_NAICEL_RESUME.pdf',   // file downloaded by "Download Resume"
    'course'   => 'BS Information Technology - Business Analytics',
    'school'   => 'Batangas State University - TNEU ARASOF-Nasugbu',
    // Short highlight shown on the website (the full objective is kept below in 'about')
    'summary'  => 'IT student focused on frontend development and UI/UX design. I build responsive websites, dashboards and mobile app interfaces, and I am eager to learn and adapt to any role in the IT field.',
    // Short line under the name in the hero
    'hero_intro' => 'A BSIT student passionate about creating beautiful and functional digital experiences.',
    // Second paragraph in the About panel
    'summary_more' => 'I strive to learn, grow and contribute in the IT field while turning ideas into real solutions.',
    // Short intro in the Skills panel
    'skills_intro' => 'I build responsive websites, dashboards and mobile app interfaces, and I am always eager to learn more in the IT field.',
    // Personal quote shown next to Education
    'quote'    => "With God's guidance and continuous effort, I aim to achieve more.",
    'quote_by' => 'Nayi',
    'about'    => 'Highly flexible and versatile Information Technology student with experience in frontend development and UI/UX design, eager to learn, adapt and take on any role in the IT field. Having built responsive websites, dashboards and mobile app interfaces through team projects, I am keen to apply my skills in HTML, CSS, JavaScript and design to real-world work, while continuously improving my technical abilities and overall capability as an IT professional.',
];


/* Email link that opens a Gmail "new message" window addressed to you
   (works in any browser, unlike mailto: which needs a desktop mail app). */
$profile['email_link'] = 'https://mail.google.com/mail/?view=cm&fs=1&to=' . urlencode($profile['email']);


/* --------------------------------------------------------------------------
   SKILLS - each category has a name, an icon and a list of skill tags
   -------------------------------------------------------------------------- */
/* Highlight version: 4 focused groups, no repeated tags */
$skills = [
    [
        'category' => 'Frontend',
        'icon'     => 'lu-code',
        'items'    => ['HTML', 'CSS', 'JavaScript', 'Responsive Design'],
    ],
    [
        'category' => 'Mobile',
        'icon'     => 'lu-smartphone',
        'items'    => ['React Native', 'Mobile UI'],
    ],
    [
        'category' => 'UI/UX Design',
        'icon'     => 'lu-pen-tool',
        'items'    => ['Website & Dashboard Design', 'Typography', 'Color Palettes'],
    ],
    [
        'category' => 'Backend & Data',
        'icon'     => 'lu-server',
        'items'    => ['PHP', 'Laravel', 'MySQL', 'CRUD', 'Data Visualization'],
    ],
];

/* Personal qualities (short highlight version) */
$softSkills = [
    'Team Player',
    'Highly Responsible',
    'Quick Learner',
    'Good Communicator',
];


/* --------------------------------------------------------------------------
   PROJECTS - shown as a responsive card grid
   -------------------------------------------------------------------------- */
$projects = [
    [
        'title'  => 'iClimate System',
        'type'   => 'Web System',                               // small label under the title
        'featured' => true,                                // shown first on the website
        // TODO: edit
        'desc'   => 'A climate monitoring system that displays weather and environmental data through a clean, easy-to-read dashboard.',
        'role'   => 'Frontend Developer & UI/UX Designer',         // TODO: edit
        'tech'   => ['HTML', 'CSS', 'JavaScript', 'PHP', 'MySQL'], // TODO: edit
        'image'  => 'assets/images/iclimate-landing.jpg',  // saved screenshot: stays visible even if hosting ends
        'demo'   => 'https://iclimate-lian.tech/',
        'online' => true,                                  // shows the "Online" badge; set to false when hosting ends
        'github' => '#',
    ],
    [
        'title'  => 'Evenlynk Event Services',
        'type'   => 'Website',                               // small label under the title
        // TODO: edit
        'desc'   => 'An event services website where clients can browse packages and book services for their special occasions.',
        'role'   => 'Frontend Developer',                          // TODO: edit
        'tech'   => ['HTML', 'CSS', 'JavaScript', 'PHP'],          // TODO: edit
        'image'  => 'assets/images/evenlynk-landing.jpg',  // saved screenshot: stays visible even if hosting ends
        'demo'   => 'https://evenlynk.online/',
        'online' => true,                                  // shows the "Online" badge; set to false when hosting ends
        'github' => '#',
    ],
    [
        'title'  => 'BatStat Dashboard',
        'type'   => 'Analytics Dashboard',                               // small label under the title
        'desc'   => 'A one-page analytics dashboard for program chairs that links portal grades with SETE results, with KPIs, alerts and class-level insights.',
        'role'   => 'Frontend Developer & Dashboard Designer',     // TODO: edit
        'tech'   => ['HTML', 'CSS', 'JavaScript', 'Data Visualization'],
        'image'  => 'assets/images/batstat-landing.jpg',   // saved screenshot: stays visible even if hosting ends
        'demo'   => 'https://nayselina.github.io/Dashboard/',
        'online' => true,                                  // shows the "Online" badge; set to false when hosting ends
        'github' => 'https://github.com/nayselina/Dashboard',
    ],
    [
        'title'  => 'Trackademic Mobile App',
        'type'   => 'Mobile App',                               // small label under the title
        'device' => 'phone',                                // phone frame (default is a laptop frame)
        'featured' => true,                                // shown first on the website
        // TODO: edit
        'desc'   => 'A mobile app that helps students track their academic tasks, schedules and progress in one place.',
        'role'   => 'Mobile UI Developer',                         // TODO: edit
        'tech'   => ['React Native', 'JavaScript', 'PHP', 'MySQL'],// TODO: edit
        'image'  => 'assets/images/trackademic-screen.jpg',
        'demo'   => '#',
        'github' => '#',
    ],
    [
        'title'  => 'Eggonomics - Poultry Management System',
        'type'   => 'Web System',                               // small label under the title
        'featured' => true,                                // shown first on the website
        // TODO: edit
        'desc'   => 'A poultry management system for recording egg production, inventory and sales with a summary dashboard.',
        'role'   => 'UI/UX Designer & Frontend Developer',         // TODO: edit
        'tech'   => ['HTML', 'CSS', 'PHP', 'MySQL'],               // TODO: edit
        'image'  => 'assets/images/eggonomics-landing.jpg',
        'demo'   => '#',
        'github' => '#',
    ],
    [
        'title'  => 'CDS Portal',
        'type'   => 'Web Portal',                               // small label under the title
        // TODO: edit
        'desc'   => 'A web portal that centralizes announcements, records and services for its users in a simple interface.',
        'role'   => 'Frontend Developer',                          // TODO: edit
        'tech'   => ['HTML', 'CSS', 'JavaScript', 'PHP'],          // TODO: edit
        'image'  => 'assets/images/cds-portal-landing.jpg',
        'demo'   => '#',
        'github' => '#',
    ],
    [
        'title'  => 'Nicolites Library Management System',
        'type'   => 'Web System',                               // small label under the title
        // TODO: edit
        'desc'   => 'A library system for managing books, borrowers and borrowing records with full CRUD features.',
        'role'   => 'UI/UX Designer & Developer',                  // TODO: edit
        'tech'   => ['HTML', 'CSS', 'PHP', 'MySQL'],               // TODO: edit
        'image'  => 'assets/images/nicolites-library-landing.jpg',
        'demo'   => '#',
        'github' => '#',
    ],
    [
        'title'  => '128 Junk Shop Management System',
        'type'   => 'Web System',                               // small label under the title
        // TODO: edit
        'desc'   => 'A management system for a junkshop that records purchased materials, prices and daily transactions.',
        'role'   => 'Frontend Developer & Dashboard Designer',     // TODO: edit
        'tech'   => ['HTML', 'CSS', 'JavaScript', 'PHP', 'MySQL'], // TODO: edit
        'image'  => 'assets/images/junkshop-landing.jpg',
        'demo'   => '#',
        'github' => '#',
    ],
];


/* --------------------------------------------------------------------------
   EDUCATION - shown as a vertical timeline (latest first)
   -------------------------------------------------------------------------- */
$education = [
    [
        'level'   => 'Tertiary',
        'year'    => 'S.Y. 2023 - Present',
        'school'  => 'Batangas State University - The National Engineering University ARASOF-Nasugbu',
        'degree'  => 'Bachelor of Science in Information Technology Major in Business Analytics',
        'address' => 'R. Martinez Street, Barangay Bucana, Nasugbu, Batangas 4231',
    ],
    [
        'level'   => 'Senior High School',
        'year'    => 'Graduated S.Y. 2021-2023',
        'school'  => 'Nicolites Montessori School',
        'degree'  => '',
        'address' => 'San Roque St., Brgy. 4, Nasugbu, Batangas 4231',
    ],
    [
        'level'   => 'Junior High School',
        'year'    => 'Graduated S.Y. 2017-2021',
        'school'  => 'Tumalim National High School',
        'degree'  => '',
        'address' => 'Brgy. Tumalim, Nasugbu, Batangas',
    ],
    [
        'level'   => 'Elementary',
        'year'    => 'Graduated S.Y. 2011-2017',
        'school'  => 'Mataas na Pulo Elementary School',
        'degree'  => '',
        'address' => 'Brgy. Mataas na Pulo, Nasugbu, Batangas',
    ],
];


/* --------------------------------------------------------------------------
   CERTIFICATIONS - sorted newest first automatically in index.php
   Dates use the format "Month DD, YYYY" so PHP's strtotime() can read them.
   'image' is the certificate picture shown in the pop-up when clicked
   (leave it '' if you don't have the file yet).
   -------------------------------------------------------------------------- */
$certifications = [
    ['title' => 'Data Privacy Risks',                                'issuer' => 'ROC.PH',                    'date' => 'October 24, 2026',  'image' => 'assets/certificates/data-privacy-risks.jpg'],
    ['title' => 'Cybersecurity and Ethical Use of Connectivity',     'issuer' => 'The KOM Academy',           'date' => 'January 30, 2026',  'image' => 'assets/certificates/cybersecurity-kom.jpg'],
    ['title' => 'AI Fundamentals with IBM SkillsBuild',              'issuer' => 'Cisco Networking Academy',  'date' => 'November 30, 2025', 'image' => 'assets/certificates/ai-fundamentals-ibm.jpg'],
    ['title' => 'Introduction to Data Science',                      'issuer' => 'Cisco Networking Academy',  'date' => 'November 29, 2025', 'image' => 'assets/certificates/data-science.jpg'],
    ['title' => 'Introduction to Modern AI',                         'issuer' => 'Cisco Networking Academy',  'date' => 'November 29, 2025', 'image' => 'assets/certificates/modern-ai.jpg'],
    ['title' => 'English for IT 2',                                  'issuer' => 'Cisco Networking Academy',  'date' => 'November 27, 2025', 'image' => 'assets/certificates/english-for-it-2.jpg'],
    ['title' => 'English for IT 1',                                  'issuer' => 'Cisco Networking Academy',  'date' => 'November 22, 2025', 'image' => 'assets/certificates/english-for-it-1.jpg'],
    ['title' => 'CCNA: Switching, Routing, and Wireless Essentials', 'issuer' => 'Cisco Networking Academy',  'date' => 'June 02, 2025',     'image' => 'assets/certificates/ccna-srwe.jpg'],
    ['title' => 'Data Analytics Essentials',                         'issuer' => 'Cisco Networking Academy',  'date' => 'May 08, 2025',      'image' => ''],
    ['title' => 'Introduction to Packet Tracer',                     'issuer' => 'Cisco Networking Academy',  'date' => 'August 31, 2024',   'image' => 'assets/certificates/packet-tracer.jpg'],
];


/* --------------------------------------------------------------------------
   EXPERIENCE & ACTIVITIES
   -------------------------------------------------------------------------- */
$experience = [
    [
        'title' => 'SIGLA: Strengthening Inspiration, Generations, Legacy, and ARASOFian Excellence',
        'role'  => 'Member - Verification Committee',
        'date'  => 'November 26, 2026',
        'org'   => 'Batangas State University - The National Engineering University ARASOF-Nasugbu',
        'icon'  => 'lu-briefcase',
    ],
];


/* --------------------------------------------------------------------------
   NAVIGATION LINKS - section id => label
   -------------------------------------------------------------------------- */
$navLinks = [
    'about'          => 'About',
    'skills'         => 'Skills',
    'projects'       => 'Projects',
    'certifications' => 'Certifications',
    'experience'     => 'Experience',
    'education'      => 'Education',
    'contact'        => 'Contact',
];


/* ==========================================================================
   HELPER: icon()
   Returns a small inline SVG icon by name, so we don't need any icon library.
   Usage: <?php echo icon('heart'); ?>
   ========================================================================== */
function icon($name)
{
    $paths = [
        'heart'    => '<path d="M12 21s-7.5-4.6-9.5-9.2C1.1 8.4 3.2 4.5 7 4.5c2.1 0 3.6 1.2 5 3 1.4-1.8 2.9-3 5-3 3.8 0 5.9 3.9 4.5 7.3C19.5 16.4 12 21 12 21z" fill="currentColor"/>',
        'star'     => '<path d="M12 2.5l2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.4l-5.9 3.1 1.2-6.5L2.5 9.4l6.6-.9z" fill="currentColor"/>',
        'bolt'     => '<path d="M13 2L4 14h7l-1 8 9-12h-7z" fill="currentColor"/>',
        'code'     => '<path d="M8 7l-5 5 5 5M16 7l5 5-5 5M14 4l-4 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>',
        'phone'    => '<rect x="6" y="2" width="12" height="20" rx="3" fill="none" stroke="currentColor" stroke-width="2"/><path d="M10 18h4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>',
        'database' => '<ellipse cx="12" cy="5.5" rx="8" ry="3" fill="none" stroke="currentColor" stroke-width="2"/><path d="M4 5.5v13c0 1.7 3.6 3 8 3s8-1.3 8-3v-13M4 12c0 1.7 3.6 3 8 3s8-1.3 8-3" fill="none" stroke="currentColor" stroke-width="2"/>',
        'users'    => '<circle cx="9" cy="8" r="3.5" fill="none" stroke="currentColor" stroke-width="2"/><path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6M16 4.8a3.5 3.5 0 010 6.4M18 14.4c2.1.8 3.5 2.8 3.5 5.6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>',
        'chat'     => '<path d="M4 5h16v11H9l-5 4z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>',
        'mail'     => '<rect x="3" y="5" width="18" height="14" rx="3" fill="none" stroke="currentColor" stroke-width="2"/><path d="M4 7l8 6 8-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>',
        'call'     => '<path d="M5 3h4l2 5-2.5 1.5a11 11 0 006 6L16 13l5 2v4a2 2 0 01-2 2A16 16 0 013 5a2 2 0 012-2z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>',
        'pin'      => '<path d="M12 22s7-7.1 7-12.5A7 7 0 005 9.5C5 14.9 12 22 12 22z" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="9.5" r="2.5" fill="currentColor"/>',
        'cap'      => '<path d="M2 9l10-5 10 5-10 5z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M6 11v5c0 1.5 2.7 3 6 3s6-1.5 6-3v-5" fill="none" stroke="currentColor" stroke-width="2"/>',
        'school'   => '<path d="M3 21h18M5 21V10l7-5 7 5v11M10 21v-5h4v5" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>',
        'flag'     => '<path d="M5 21V4M5 4h12l-2 4 2 4H5" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" stroke-linecap="round"/>',
        'award'    => '<circle cx="12" cy="9" r="6" fill="none" stroke="currentColor" stroke-width="2"/><path d="M8.5 14l-1.5 8 5-3 5 3-1.5-8" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>',
        'github'   => '<path d="M12 2a10 10 0 00-3.2 19.5c.5.1.7-.2.7-.5v-1.7c-2.8.6-3.4-1.3-3.4-1.3-.4-1.1-1.1-1.4-1.1-1.4-.9-.6.1-.6.1-.6 1 .1 1.5 1 1.5 1 .9 1.5 2.3 1.1 2.9.8.1-.6.3-1.1.6-1.3-2.2-.3-4.6-1.1-4.6-5 0-1.1.4-2 1-2.7-.1-.3-.4-1.3.1-2.7 0 0 .8-.3 2.8 1a9.5 9.5 0 015 0c1.9-1.3 2.8-1 2.8-1 .5 1.4.2 2.4.1 2.7.6.7 1 1.6 1 2.7 0 3.9-2.3 4.7-4.6 5 .4.3.7.9.7 1.9V21c0 .3.2.6.7.5A10 10 0 0012 2z" fill="currentColor"/>',
        'linkedin' => '<path d="M4.5 3a2 2 0 110 4 2 2 0 010-4zM3 8.5h3V21H3zM9 8.5h2.9v1.7c.4-.8 1.4-1.9 3.3-1.9 3.1 0 3.8 2 3.8 4.7V21h-3v-7.1c0-1.5-.1-3-1.9-3s-2.1 1.4-2.1 2.9V21H9z" fill="currentColor"/>',
        'download' => '<path d="M12 3v12M7 10l5 5 5-5M4 20h16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>',
        'arrow-up' => '<path d="M12 19V5M5 12l7-7 7 7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>',
        'external' => '<path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 01-1 1H5a1 1 0 01-1-1V7a1 1 0 011-1h5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>',
        'calendar' => '<rect x="3" y="5" width="18" height="16" rx="3" fill="none" stroke="currentColor" stroke-width="2"/><path d="M3 10h18M8 3v4M16 3v4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>',
        'check'    => '<path d="M5 12.5l4.5 4.5L19 7.5" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>',
        'layers'   => '<path d="M12 3l9 5-9 5-9-5z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M3 13l9 5 9-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>',
        'pen'      => '<path d="M4 20l4-1 11-11a2.1 2.1 0 00-3-3L5 16z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M14 7l3 3" stroke="currentColor" stroke-width="2"/>',
        'chart'    => '<path d="M4 20V4M4 20h16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M8 16v-4M12 16V8M16 16v-6" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>',
        'arrow-right' => '<path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>',
        'arrow-up-right' => '<path d="M7 17L17 7M8 7h9v9" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>',
        'chevron-left'  => '<path d="M15 5l-7 7 7 7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>',
        'chevron-right' => '<path d="M9 5l7 7-7 7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>',
        'eye'      => '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><circle cx="12" cy="12" r="3" fill="none" stroke="currentColor" stroke-width="2"/>',
        'close'    => '<path d="M6 6l12 12M18 6L6 18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>',
        'quote'    => '<path d="M10 7H6a2 2 0 00-2 2v4h5v5H4M20 7h-4a2 2 0 00-2 2v4h5v5h-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>',
        'send'     =>'<path d="M3 11l18-8-8 18-2-8z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>',
    ];

    /* Clean line icons (Lucide style, ISC license), drawn with one shared stroke */
    $lucide = [
        'lu-graduation' => '<path d="M21.42 10.92a1 1 0 0 0-.02-1.84L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.83l8.57 3.91a2 2 0 0 0 1.66 0z"/><path d="M22 10v6"/><path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"/>',
        'lu-map-pin'    => '<path d="M20 10c0 4.99-5.54 10.19-7.4 11.8a1 1 0 0 1-1.2 0C9.54 20.19 4 14.99 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/>',
        'lu-mail'       => '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
        'lu-code'       => '<path d="m18 16 4-4-4-4"/><path d="m6 8-4 4 4 4"/><path d="m14.5 4-5 16"/>',
        'lu-smartphone' => '<rect width="14" height="20" x="5" y="2" rx="2"/><path d="M12 18h.01"/>',
        'lu-pen-tool'   => '<path d="M15.71 21.29a1 1 0 0 1-1.42 0l-1.58-1.58a1 1 0 0 1 0-1.42l5.58-5.58a1 1 0 0 1 1.42 0l1.58 1.58a1 1 0 0 1 0 1.42z"/><path d="m18 13-1.38-6.87a1 1 0 0 0-.74-.78L3.24 2.03a1 1 0 0 0-1.21 1.21l3.32 12.64a1 1 0 0 0 .78.75L13 18"/><path d="m2.3 2.3 7.29 7.29"/><circle cx="11" cy="11" r="2"/>',
        'lu-server'     => '<rect width="20" height="8" x="2" y="2" rx="2"/><rect width="20" height="8" x="2" y="14" rx="2"/><path d="M6 6h.01M6 18h.01"/>',
        'lu-badge-check'=> '<path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76z"/><path d="m9 12 2 2 4-4"/>',
        'lu-briefcase'  => '<path d="M16 20V4a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/><rect width="20" height="14" x="2" y="6" rx="2"/>',
        'lu-circle-check' => '<circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/>',
        'lu-phone'      => '<path d="M13.83 16.57a1 1 0 0 0 1.21-.3l.36-.47A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.47.35a1 1 0 0 0-.29 1.23 14 14 0 0 0 6.39 6.39"/>',
        'lu-send'       => '<path d="M14.54 21.69a.5.5 0 0 0 .93-.03l6.5-19a.5.5 0 0 0-.63-.63l-19 6.5a.5.5 0 0 0-.03.93l7.93 3.18a2 2 0 0 1 1.11 1.11z"/><path d="m21.85 2.15-10.94 10.94"/>',
        'lu-github'     => '<path d="M15 22v-4a4.8 4.8 0 0 0-1-3.5c3 0 6-2 6-5.5.08-1.25-.27-2.48-1-3.5.28-1.15.28-2.35 0-3.5 0 0-1 0-3 1.5-2.64-.5-5.36-.5-8 0C6 2 5 2 5 2c-.3 1.15-.3 2.35 0 3.5A5.4 5.4 0 0 0 4 9c0 3.5 3 5.5 6 5.5-.39.49-.68 1.05-.85 1.65-.17.6-.22 1.23-.15 1.85v4"/><path d="M9 18c-4.51 2-5-2-7-2"/>',
        'lu-linkedin'   => '<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6z"/><rect width="4" height="12" x="2" y="9"/><circle cx="4" cy="4" r="2"/>',
        'lu-facebook'   => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
        'lu-instagram'  => '<rect width="20" height="20" x="2" y="2" rx="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><path d="M17.5 6.5h.01"/>',
        'lu-arrow-right'=> '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
        'lu-arrow-up-right' => '<path d="M7 7h10v10"/><path d="M7 17 17 7"/>',
        'lu-download'   => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/><path d="M12 15V3"/>',
        'lu-eye'        => '<path d="M2.06 12.35a1 1 0 0 1 0-.7 10.75 10.75 0 0 1 19.88 0 1 1 0 0 1 0 .7 10.75 10.75 0 0 1-19.88 0"/><circle cx="12" cy="12" r="3"/>',
    ];

    if (isset($lucide[$name])) {
        return '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><g fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">' . $lucide[$name] . '</g></svg>';
    }

    // Fall back to a star if the icon name doesn't exist
    $svg = isset($paths[$name]) ? $paths[$name] : $paths['star'];

    return '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true">' . $svg . '</svg>';
}
