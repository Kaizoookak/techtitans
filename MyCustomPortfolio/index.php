<?php
/**
 * Tech Titans - front page
 * Team data lives in this one array, so updating a name, role,
 * phone number or link only needs to be done here.
 */

$images = get_template_directory_uri() . '/assets/images/';

// Homepage hero photo: a separate professional group photo.
// Falls back to group.jpg, then team.jpg if professionalgroup.jpg is missing.
$professional_photo = file_exists(get_template_directory() . '/assets/images/professionalgroup.jpg')
    ? $images . 'professionalgroup.jpg'
    : ( file_exists(get_template_directory() . '/assets/images/group.jpg')
        ? $images . 'group.jpg'
        : $images . 'team.jpg' );

// About section photo: keep using the original group.jpg.
$group_photo = file_exists(get_template_directory() . '/assets/images/group.jpg')
    ? $images . 'group.jpg'
    : $images . 'team.jpg';

$team_email = 'occ.techtitans@gmail.com';
$team_phone = '09932460830';

$members = array(
    array(
        'name'     => 'Jessa Mae Villanueva',
        'role'     => 'Project Manager',
        'photo'    => 'jess.jpg',
        'desc'     => 'Leads the team, coordinates tasks, and guides the project toward its goals.',
        'email'    => 'occ.villanueva.jessamae@gmail.com',
        'phone'    => '09050772103',
        'facebook' => 'https://www.facebook.com/jessamae.villanueva.507',
    ),
    array(
        'name'     => 'Luis Karl Consolacion',
        'role'     => 'Programmer',
        'photo'    => 'kak.jpg',
        'desc'     => "Develops and maintains the website and brings the team's ideas to life.",
        'email'    => 'occ.consolacion.luiskarl@gmail.com',
        'phone'    => '09678770550',
        'facebook' => 'https://www.facebook.com/luis.karl.748920',
    ),
    array(
        'name'     => 'Johnpaul Balabasa',
        'role'     => 'Analyst',
        'photo'    => 'pop.jpg',
        'desc'     => 'Studies project needs, organizes information, and helps define system requirements.',
        'email'    => 'occ.balasba.johnpaul.@gmail.com',
        'phone'    => '09276682066',
        'facebook' => 'https://www.facebook.com/share/18zzfbXgKr/',
    ),
    array(
        'name'     => 'Juliane Detchos',
        'role'     => 'Technical Writer',
        'photo'    => 'dec.jpg',
        'desc'     => 'Prepares project documentation and communicates technical information.',
        'email'    => 'occ.detchos.juliane@gmail.com',
        'phone'    => '09916708188',
        'facebook' => 'https://www.facebook.com/share/1Em6dQaeRy/',
    ),
);

// 09XXXXXXXXX -> +639XXXXXXXXX (so the call button works from anywhere)
function techtitans_tel( $phone ) {
    return 'tel:+63' . substr( $phone, 1 );
}

// 09XXXXXXXXX -> 0912 345 6789 (easier to read)
function techtitans_phone_pretty( $phone ) {
    return substr( $phone, 0, 4 ) . ' ' . substr( $phone, 4, 3 ) . ' ' . substr( $phone, 7 );
}

get_header();
?>

<main>

    <!-- =========================
         HERO SECTION
    ========================== -->
    <section class="hero hero-home" id="home">

        <div class="hero-content hero-home-content">

            <span class="section-label">STUDENT DEVELOPERS · DIGITAL CREATORS</span>

            <h1>Ideas into <span>digital solutions.</span></h1>

            <h2>We are <span>Tech Titans</span></h2>

            <p>
                A team of Information Technology students exploring technology,
                building useful systems, and turning creative ideas into real-world
                projects through collaboration and continuous learning.
            </p>

            <div class="hero-buttons">
                <a href="#projects" class="btn-primary">
                    <i class="fas fa-code"></i>
                    Explore Our Projects
                </a>

                <a href="#team" class="btn-secondary">
                    <i class="fas fa-users"></i>
                    Meet the Team
                </a>
            </div>

            <div class="hero-focus-tags" aria-label="Our areas of work">
                <span><i class="fas fa-laptop-code"></i> Web Development</span>
                <span><i class="fas fa-microchip"></i> IoT Projects</span>
                <span><i class="fas fa-gears"></i> System Development</span>
            </div>

        </div>

        <div class="hero-image hero-home-image">
            <img
                src="<?php echo esc_url( $professional_photo ); ?>"
                alt="The four members of the Tech Titans team"
                class="hero-logo-image"
                loading="eager"
            >
            <div class="hero-image-caption">
                <span class="hero-caption-icon"><i class="fas fa-users"></i></span>
                <span>
                    <strong>One team. Shared vision.</strong>
                    <small>Learning, building, and growing together.</small>
                </span>
            </div>
            <span class="hero-image-orbit hero-image-orbit-one" aria-hidden="true"></span>
            <span class="hero-image-orbit hero-image-orbit-two" aria-hidden="true"></span>
        </div>

    </section>


    <!-- =========================
         ABOUT SECTION
    ========================== -->
    <section class="content-section about-section" id="about">

        <span class="section-label">WHO WE ARE</span>

        <h2>About Tech Titans</h2>

        <p class="section-intro">
            We are a group of four Information Technology students
            who love programming, web development, and innovation.
            Tech Titans is where our ideas, skills, and teamwork
            come together.
        </p>

        <div class="about-layout">

            <figure class="group-photo">
                <img
                    src="<?php echo esc_url( $group_photo ); ?>"
                    alt="The Tech Titans team standing together"
                    loading="lazy"
                >
                <figcaption>
                    <i class="fas fa-camera"></i>
                    The Tech Titans team
                </figcaption>
            </figure>

            <div class="about-highlights">

                <div class="highlight-card">
                    <span class="highlight-icon"><i class="fas fa-code"></i></span>
                    <div>
                        <h3>Web Development</h3>
                        <p>We design and build websites using WordPress, PHP, HTML, CSS and JavaScript.</p>
                    </div>
                </div>

                <div class="highlight-card">
                    <span class="highlight-icon"><i class="fas fa-handshake"></i></span>
                    <div>
                        <h3>Teamwork</h3>
                        <p>Every member has a role, and we share ideas to reach our goals together.</p>
                    </div>
                </div>

                <div class="highlight-card">
                    <span class="highlight-icon"><i class="fas fa-lightbulb"></i></span>
                    <div>
                        <h3>Innovation</h3>
                        <p>We keep learning new technologies to create useful digital solutions.</p>
                    </div>
                </div>

                <div class="highlight-card">
                    <span class="highlight-icon"><i class="fab fa-github"></i></span>
                    <div>
                        <h3>Collaboration</h3>
                        <p>We manage our work with GitHub so everyone can contribute and stay in sync.</p>
                    </div>
                </div>

            </div>

        </div>

    </section>


    <!-- =========================
         TEAM SECTION
    ========================== -->
    <section class="content-section team-section" id="team">

        <span class="section-label">
            MEET THE PEOPLE BEHIND THE WORK
        </span>

        <h2>Meet Our Team</h2>

        <p class="team-intro">
            Four Information Technology students working together,
            sharing ideas, and building innovative digital solutions.
        </p>

        <div class="team-grid">

            <?php foreach ( $members as $member ) : ?>

                <article class="team-card">

                    <div class="team-photo-wrap">
                        <img
                            src="<?php echo esc_url( $images . $member['photo'] ); ?>"
                            alt="<?php echo esc_attr( $member['name'] ); ?>"
                            class="team-photo"
                            loading="lazy"
                        >
                    </div>

                    <h3><?php echo esc_html( $member['name'] ); ?></h3>

                    <span class="team-role">
                        <?php echo esc_html( $member['role'] ); ?>
                    </span>

                    <p><?php echo esc_html( $member['desc'] ); ?></p>

                    <div class="social-links">

                        <a href="mailto:<?php echo esc_attr( $member['email'] ); ?>"
                           aria-label="Email <?php echo esc_attr( $member['name'] ); ?>"
                           title="Email">
                            <i class="fas fa-envelope"></i>
                        </a>

                        <a href="<?php echo esc_url( techtitans_tel( $member['phone'] ) ); ?>"
                           aria-label="Call <?php echo esc_attr( $member['name'] ); ?>"
                           title="Call">
                            <i class="fas fa-phone"></i>
                        </a>

                        <a href="<?php echo esc_url( $member['facebook'] ); ?>"
                           target="_blank" rel="noopener noreferrer"
                           aria-label="<?php echo esc_attr( $member['name'] ); ?> on Facebook"
                           title="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    </section>


    
<!-- =========================
     PROJECTS SECTION
========================== -->
<section class="content-section projects-section" id="projects">

    <span class="section-label">OUR WORK</span>

    <h2>Our Projects</h2>

    <p class="section-intro">
        Explore the systems and digital solutions we are developing
        through teamwork, creativity, and continuous learning.
    </p>

    <div class="project-grid project-grid-three">

        <!-- PROJECT 1: TEMU -->
        <article class="project-card project-card-featured">

            <a class="project-image-link"
               href="https://ivory-gerbil-502781.hostingersite.com/login"
               target="_blank" rel="noopener noreferrer"
               aria-label="Open the TEMU development website">

                <img
                    class="project-image"
                    src="<?php echo esc_url( $images . 'temu-login-preview.png' ); ?>"
                    alt="TEMU Traffic Enforcement and Management Unit login page"
                    loading="lazy"
                >

            </a>

            <div class="project-card-content">

                <span class="project-status project-status-progress">
                    In Development
                </span>

                <h3>TEMU — Traffic Enforcement and Management Unit</h3>

                <p>
                    Our BSIT capstone project: a web-based system for the
                    Traffic Enforcement and Management Unit of El Salvador City.
                    The system is currently undergoing development and deployment.
                </p>

                <div class="tech-tags">
                    <span>Capstone Project</span>
                    <span>Web Development</span>
                    <span>System Development</span>
                </div>

                <a class="project-link"
                   href="https://ivory-gerbil-502781.hostingersite.com/login"
                   target="_blank" rel="noopener noreferrer">
                    Visit Live Development Site
                    <i class="fas fa-arrow-up-right-from-square"></i>
                </a>

            </div>
        </article>


        <!-- PROJECT 2: SMART PECHAY IOT -->
        <article class="project-card project-card-featured">

            <div class="project-image-link project-image-static">

                <img
                    class="project-image project-image-iot"
                    src="<?php echo esc_url( $images . 'smart-pechay-system.png' ); ?>"
                    alt="Smart Pechay pest detection and automatic pesticide spraying system"
                    loading="lazy"
                >

            </div>

            <div class="project-card-content">

                <span class="project-status project-status-progress">
                    Ongoing Development
                </span>

                <h3>
                    Smart Pechay Pest Detection and Automatic Pesticide Spraying System
                </h3>

                <p>
                    An ESP32-based IoT project that monitors possible pest activity
                    through motion detection. It uses an LCD for status updates,
                    an LED and buzzer for alerts, and a relay-controlled pump
                    to spray pesticide for a set duration.
                </p>

                <div class="tech-tags">
                    <span>ESP32</span>
                    <span>PIR Sensor</span>
                    <span>LCD</span>
                    <span>Relay Module</span>
                    <span>12V Pump</span>
                </div>

            </div>
        </article>


        <!-- PROJECT 3: TECH TITANS PORTFOLIO -->
        <article class="project-card project-card-featured project-card-portfolio">

            <div class="project-visual-placeholder" aria-hidden="true">
                <i class="fas fa-laptop-code"></i>
                <span>TECH TITANS</span>
                <small>GROUP PORTFOLIO WEBSITE</small>
            </div>

            <div class="project-card-content">

                <span class="project-status project-status-active">
                    Team Portfolio
                </span>

                <h3>Tech Titans Portfolio Website</h3>

                <p>
                    Our custom-built group portfolio website, created to introduce
                    our team, present our skills, and showcase our projects.
                    It uses a custom WordPress theme and is managed with GitHub.
                </p>

                <div class="tech-tags">
                    <span>WordPress</span>
                    <span>PHP</span>
                    <span>HTML</span>
                    <span>CSS</span>
                    <span>JavaScript</span>
                    <span>GitHub</span>
                </div>

                <span class="project-link project-link-current">
                    You are viewing this project
                    <i class="fas fa-check-circle"></i>
                </span>

            </div>
        </article>

    </div>

</section>



    <!-- =========================
         CONTACT SECTION
    ========================== -->
    <section class="content-section contact-section" id="contact">

        <div class="contact-panel">
            <!-- CONTACT INTRODUCTION AND SOCIAL LINKS -->
            <div class="contact-panel-intro">
                <span class="section-label">GET IN TOUCH</span>
                <h2>Let's work<br>together.</h2>
                <p class="contact-panel-copy">
                    Have a project, question, or idea? We'd love to hear from you.
                    Send our team a message and let's start a conversation.
                </p>

                <div class="contact-social-links">
                    <a href="mailto:<?php echo esc_attr( $team_email ); ?>">
                        <span class="contact-social-icon"><i class="fas fa-envelope"></i></span>
                        <span><?php echo esc_html( $team_email ); ?></span>
                    </a>
                    <a href="https://www.linkedin.com/in/techtitans-undefined-4862a0450/" target="_blank" rel="noopener noreferrer">
                        <span class="contact-social-icon"><i class="fab fa-linkedin-in"></i></span>
                        <span>Connect with us on LinkedIn</span>
                    </a>
                    <a href="https://github.com/Kaizoookak" target="_blank" rel="noopener noreferrer">
                        <span class="contact-social-icon"><i class="fab fa-github"></i></span>
                        <span>Explore our GitHub</span>
                    </a>
                </div>
            </div>

            <!-- CONTACT FORM: keep the existing WordPress email handler and security fields -->
            <div class="contact-form-wrap">
                <h3>Send us a message</h3>
                <p>Fill out the form and we'll get back to you as soon as we can.</p>

                <?php if ( isset( $_GET['contact'] ) ) : ?>
                    <?php $contact_status = sanitize_key( wp_unslash( $_GET['contact'] ) ); ?>
                    <?php if ( 'sent' === $contact_status ) : ?>
                        <div class="contact-notice contact-notice-success" role="status">Thank you! Your message has been sent to the Tech Titans team.</div>
                    <?php elseif ( 'failed' === $contact_status ) : ?>
                        <div class="contact-notice contact-notice-error" role="alert">Sorry, your message could not be sent. Please try again later or email us directly.</div>
                    <?php elseif ( 'invalid' === $contact_status ) : ?>
                        <div class="contact-notice contact-notice-error" role="alert">Please complete all fields and enter a valid email address. Then try again.</div>
                    <?php endif; ?>
                <?php endif; ?>

                <form class="techtitans-contact-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
                    <input type="hidden" name="action" value="techtitans_contact">
                    <?php wp_nonce_field( 'techtitans_contact_submit', 'techtitans_contact_nonce' ); ?>

                    <div class="contact-form-fields">
                        <div class="contact-form-row">
                            <label for="contact_name">Name <span>*</span></label>
                            <input type="text" id="contact_name" name="contact_name" autocomplete="name" maxlength="100" placeholder="Your name" required>
                        </div>

                        <div class="contact-form-row">
                            <label for="contact_email">Email <span>*</span></label>
                            <input type="email" id="contact_email" name="contact_email" autocomplete="email" maxlength="190" placeholder="you@example.com" required>
                        </div>

                        <div class="contact-form-row contact-form-subject">
                            <label for="contact_subject">Subject <span>*</span></label>
                            <input type="text" id="contact_subject" name="contact_subject" maxlength="150" placeholder="What is this about?" required>
                        </div>

                        <div class="contact-form-row contact-form-message">
                            <label for="contact_message">Message <span>*</span></label>
                            <textarea id="contact_message" name="contact_message" rows="5" maxlength="5000" placeholder="Tell us about your project or inquiry..." required></textarea>
                        </div>
                    </div>

                    <div class="contact-form-honeypot" aria-hidden="true">
                        <label for="contact_website">Leave this field empty</label>
                        <input type="text" id="contact_website" name="website" tabindex="-1" autocomplete="off">
                    </div>

                    <button type="submit" class="contact-submit-btn">
                        Send Message <i class="fas fa-arrow-right"></i>
                    </button>
                </form>
            </div>
        </div>

        <!-- TEAM CONTACT -->
        <div class="team-contact">
            <a class="team-contact-item" href="mailto:<?php echo esc_attr( $team_email ); ?>">
                <i class="fas fa-envelope"></i>
                <span><small>Team email</small><?php echo esc_html( $team_email ); ?></span>
            </a>
            <a class="team-contact-item" href="<?php echo esc_url( techtitans_tel( $team_phone ) ); ?>">
                <i class="fas fa-phone"></i>
                <span><small>Team number</small><?php echo esc_html( techtitans_phone_pretty( $team_phone ) ); ?></span>
            </a>
        </div>

        <!-- INDIVIDUAL TEAM CONTACT CARDS -->
        <div class="contact-grid">
            <?php foreach ( $members as $member ) : ?>
                <article class="contact-card">
                    <img src="<?php echo esc_url( $images . $member['photo'] ); ?>"
                         alt="<?php echo esc_attr( $member['name'] ); ?>"
                         class="contact-avatar" loading="lazy">
                    <h3><?php echo esc_html( $member['name'] ); ?></h3>
                    <span class="team-role"><?php echo esc_html( $member['role'] ); ?></span>
                    <ul class="contact-list">
                        <li><a href="mailto:<?php echo esc_attr( $member['email'] ); ?>"><i class="fas fa-envelope"></i><span><?php echo esc_html( $member['email'] ); ?></span></a></li>
                        <li><a href="<?php echo esc_url( techtitans_tel( $member['phone'] ) ); ?>"><i class="fas fa-phone"></i><span><?php echo esc_html( techtitans_phone_pretty( $member['phone'] ) ); ?></span></a></li>
                        <li><a href="<?php echo esc_url( $member['facebook'] ); ?>" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook-f"></i><span>Facebook Profile</span></a></li>
                    </ul>
                </article>
            <?php endforeach; ?>
        </div>

    </section>

</main>

<?php get_footer(); ?>
