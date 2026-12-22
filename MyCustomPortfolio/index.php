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
        'icon'     => 'fa-list-check',
        'desc'     => 'Leads the team, coordinates tasks, and guides the project toward its goals.',
        'email'    => 'occ.villanueva.jessamae@gmail.com',
        'phone'    => '09050772103',
        'facebook' => 'https://www.facebook.com/jessamae.villanueva.507',
        'about'    => 'I keep our team organized and moving in the same direction. I plan the work, check our progress, and make sure everyone knows what comes next.',
        'responsibilities' => array(
            'Plans and assigns tasks to the team',
            'Monitors progress and keeps work on schedule',
            'Keeps project records and reports organized',
            'Leads team communication and project presentations'
        ),
    ),
    array(
        'name'     => 'Luis Karl Consolacion',
        'role'     => 'Programmer',
        'photo'    => 'kak.jpg',
        'icon'     => 'fa-code',
        'desc'     => "Develops and maintains the website and brings the team's ideas to life.",
        'email'    => 'occ.consolacion.luiskarl@gmail.com',
        'phone'    => '09346350362',
        'facebook' => 'https://www.facebook.com/luis.karl.748920',
        'about'    => 'I turn the team\'s ideas into working pages. I write and test the code behind our website, fix what breaks, and make sure it stays easy to use on any device.',
        'responsibilities' => array(
            'Develops and maintains the Tech Titans website',
            'Builds WordPress templates and custom features',
            'Creates responsive layouts and interactive features'
        ),
    ),
    array(
        'name'     => 'Johnpaul Balasabas',
        'role'     => 'Analyst',
        'photo'    => 'pop.jpg',
        'icon'     => 'fa-chart-line',
        'desc'     => 'Studies project needs, organizes information, and helps define system requirements.',
        'email'    => 'occ.balasabas.johnpaul@gmail.com',
        'phone'    => '09276682066',
        'facebook' => 'https://www.facebook.com/share/18zzfbXgKr/',
        'about'    => 'I am an IT student who enjoys finding out how things work and how technology can solve everyday problems. I am curious, patient, and like working with a team to turn ideas into useful systems.',
        'responsibilities' => array(
            'Gathers information and identifies what each system should do',
            'Defines requirements, workflows, and features',
            'Studies problems and compares possible solutions',
            'Helps the team make informed decisions'
        ),
    ),
    array(
        'name'     => 'Juliane Detchos',
        'role'     => 'Technical Writer',
        'photo'    => 'dec.jpg',
        'icon'     => 'fa-pen-nib',
        'desc'     => 'Prepares project documentation and communicates technical information.',
        'email'    => 'occ.detchos.juliane@gmail.com',
        'phone'    => '09916708188',
        'facebook' => 'https://www.facebook.com/share/1Em6dQaeRy/',
        'about'    => 'I make sure our work can be understood by anyone who reads it. I turn technical details into clear, well-organized documents for teachers, clients, and visitors.',
        'responsibilities' => array(
            'Prepares project documentation, user guides, and reports',
            'Explains technical information clearly for different audiences',
            'Organizes and formats content consistently',
            'Edits written material before it is shared'
        ),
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

<main id="main-content">
    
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

        <span class="section-label">GET TO KNOW TECH TITANS</span>

        <h2>Small Team. Big Curiosity.</h2>

        <p class="section-intro about-intro">
            We are four Bachelor of Science in Information Technology students
            from Opol Community College, learning by turning ideas into digital
            experiences. This portfolio is a closer look at what inspires us,
            what we are building, and how we put our skills into practice.
            From web-based systems to IoT experiments, every project represents
            a new challenge, a shared effort, and another opportunity to grow.
        </p>

        <div class="about-layout">

            <div class="about-discovery-heading">
                <span class="about-mini-label">TAKE A CLOSER LOOK</span>
                <h3>There is more behind every project.</h3>
                <p>
                    Explore the work, technologies, and ideas that shape our
                    journey as student developers. Each section gives you a
                    glimpse of what we have learned, what we are creating,
                    and what we hope to build next.
                </p>
                <a class="btn-primary about-explore-btn" href="#projects">
                    Explore Our Projects
                    <i class="fas fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>

            <div class="about-highlights">

                <div class="highlight-card">
                    <span class="highlight-icon"><i class="fas fa-code"></i></span>
                    <div>
                        <h3>Web Development</h3>
                        <p>Discover how we use WordPress, PHP, HTML, CSS, and JavaScript to create useful and accessible web experiences.</p>
                    </div>
                </div>

                <div class="highlight-card">
                    <span class="highlight-icon"><i class="fas fa-handshake"></i></span>
                    <div>
                        <h3>Teamwork</h3>
                        <p>See how different roles, ideas, and strengths come together as we plan, build, and improve each project.</p>
                    </div>
                </div>

                <div class="highlight-card">
                    <span class="highlight-icon"><i class="fas fa-lightbulb"></i></span>
                    <div>
                        <h3>Innovation</h3>
                        <p>Follow our curiosity as we explore technology and experiment with solutions to practical challenges.</p>
                    </div>
                </div>

                <div class="highlight-card">
                    <span class="highlight-icon"><i class="fab fa-github"></i></span>
                    <div>
                        <h3>Collaboration</h3>
                        <p>Learn how we use GitHub to manage our code, keep track of progress, and work together more effectively.</p>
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

            <?php foreach ( $members as $member_index => $member ) : ?>

                <article class="team-card team-flip">

                    <div class="team-flip-inner">

                        <!-- FRONT: photo and role only -->
                        <div class="team-face team-face-front">

                            <div class="team-photo-wrap">
                                <img
                                    src="<?php echo esc_url( $images . $member['photo'] ); ?>"
                                    alt="<?php echo esc_attr( $member['name'] ); ?>"
                                    class="team-photo"
                                    loading="lazy"
                                >
                            </div>

                            <h3 class="team-front-role"><?php echo esc_html( $member['role'] ); ?></h3>
                            <span class="team-flip-hint" aria-hidden="true">
                                <span class="hint-hover">Hover to meet me</span>
                                <span class="hint-touch">Tap to meet me</span>
                                <i class="fas fa-rotate"></i>
                            </span>

                        </div>

                        <!-- BACK: name, role and a short introduction (hidden until flipped) -->
                        <div class="team-face team-face-back" role="group"
                             aria-label="About <?php echo esc_attr( $member['name'] ); ?>"
                             aria-hidden="true" inert>

                            <span class="team-back-icon" aria-hidden="true">
                                <i class="fas <?php echo esc_attr( $member['icon'] ); ?>"></i>
                            </span>

                            <h3><?php echo esc_html( $member['name'] ); ?></h3>

                            <span class="team-role">
                                <?php echo esc_html( $member['role'] ); ?>
                            </span>

                            <p><?php echo esc_html( $member['desc'] ); ?></p>

                            <button type="button" class="team-profile-open"
                                    data-profile-index="<?php echo esc_attr( $member_index ); ?>"
                                    aria-haspopup="dialog">
                                View Full Profile <i class="fas fa-arrow-right" aria-hidden="true"></i>
                            </button>

                            <button type="button" class="team-flip-back">
                                <i class="fas fa-rotate-left" aria-hidden="true"></i> Flip back
                            </button>

                        </div>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    </section>


    


    <!-- =========================
         OUR SKILLS SECTION
         Compact interactive one-card layout
    ========================== -->
    <?php
    $skills_members = array(
        array(
            'name' => 'Jessa Mae Villanueva',
            'role' => 'Project Manager',
            'photo' => 'jess.jpg',
            'skills' => array(
                array('name' => 'Project Coordination', 'level' => 80, 'description' => 'Organizes team activities, monitors progress, and keeps project tasks moving toward their goals.', 'tools' => array('Task Planning', 'Team Coordination', 'Progress Tracking')),
                array('name' => 'Documentation', 'level' => 75, 'description' => 'Maintains clear project records and prepares organized reports and supporting documents.', 'tools' => array('Project Records', 'Requirements', 'Reports')),
                array('name' => 'Team Communication', 'level' => 85, 'description' => 'Helps team members stay informed and work together through clear communication.', 'tools' => array('Task Delegation', 'Collaboration', 'Presentations')),
                array('name' => 'Risk & Time Management', 'level' => 75, 'description' => 'Plans schedules and deadlines, notices possible problems early, and keeps the project on track.', 'tools' => array('Scheduling', 'Deadlines', 'Risk Awareness'))
            ),
        ),
        array(
            'name' => 'Luis Karl Consolacion',
            'role' => 'Programmer',
            'photo' => 'kak.jpg',
            'skills' => array(
                array('name' => 'HTML & CSS', 'level' => 75, 'description' => 'Builds page structures and styles responsive layouts for the portfolio and web interfaces.', 'tools' => array('HTML5', 'CSS3', 'Responsive Design')),
                array('name' => 'PHP & WordPress', 'level' => 70, 'description' => 'Works with WordPress theme files, PHP templates, and custom website functionality.', 'tools' => array('PHP', 'WordPress', 'Theme Development')),
                array('name' => 'JavaScript', 'level' => 60, 'description' => 'Adds interactive behavior to pages, including navigation and dynamic interface updates.', 'tools' => array('JavaScript', 'DOM', 'Event Handling')),
                array('name' => 'Debugging & Testing', 'level' => 65, 'description' => 'Tests pages on different devices, finds what is broken, and fixes it so the website keeps working.', 'tools' => array('Testing', 'Troubleshooting', 'Responsive Checks'))
            ),
        ),
        array(
            'name' => 'Johnpaul Balasabas',
            'role' => 'Analyst',
            'photo' => 'pop.jpg',
            'skills' => array(
                array('name' => 'Requirements Analysis', 'level' => 80, 'description' => 'Gathers information and identifies the needs that a proposed system should address.', 'tools' => array('Interviewing', 'Requirements', 'Process Analysis')),
                array('name' => 'System Planning', 'level' => 75, 'description' => 'Helps define system workflows, features, and the steps needed for implementation.', 'tools' => array('Workflow Design', 'Use Cases', 'Feature Planning')),
                array('name' => 'Problem Analysis', 'level' => 75, 'description' => 'Studies issues, compares possible solutions, and helps the team make informed decisions.', 'tools' => array('Research', 'Critical Thinking', 'Evaluation')),
                array('name' => 'System Modeling', 'level' => 70, 'description' => 'Turns requirements into simple diagrams that show how the system and its data fit together.', 'tools' => array('Flowcharts', 'Data Flow Diagrams', 'ERD'))
            ),
        ),
        array(
            'name' => 'Juliane Detchos',
            'role' => 'Technical Writer',
            'photo' => 'dec.jpg',
            'skills' => array(
                array('name' => 'Technical Documentation', 'level' => 85, 'description' => 'Prepares organized documents that explain system features, processes, and project work.', 'tools' => array('User Guides', 'System Documents', 'Reports')),
                array('name' => 'Technical Communication', 'level' => 80, 'description' => 'Presents technical information in a clear and understandable way for different audiences.', 'tools' => array('Editing', 'Presentations', 'Clear Writing')),
                array('name' => 'Content Organization', 'level' => 80, 'description' => 'Arranges information into a consistent structure that is easy to read and follow.', 'tools' => array('Formatting', 'Information Management', 'Content Planning')),
                array('name' => 'Proofreading & Quality Review', 'level' => 80, 'description' => 'Checks documents for clear wording, correct grammar, and consistent formatting before they are shared.', 'tools' => array('Grammar Check', 'Consistency', 'Fact Checking'))
            ),
        )
    );

    // Full-profile window: one list that the JavaScript reads.
    // Each person's skills are matched by NAME, so details can never be mixed up.
    $profile_data = array();

    foreach ( $members as $profile_member ) {
        $profile_skills = array();

        foreach ( $skills_members as $skills_member ) {
            if ( $skills_member['name'] === $profile_member['name'] ) {
                foreach ( $skills_member['skills'] as $skill ) {
                    $profile_skills[] = array(
                        'name'        => $skill['name'],
                        'description' => $skill['description'],
                        'tools'       => $skill['tools'],
                    );
                }
                break;
            }
        }

        $profile_data[] = array(
            'name'             => $profile_member['name'],
            'role'             => $profile_member['role'],
            'photo'            => $images . $profile_member['photo'],
            'about'            => $profile_member['about'],
            'skills'           => $profile_skills,
            'responsibilities' => $profile_member['responsibilities'],
            'email'            => 'https://mail.google.com/mail/?view=cm&fs=1&to=' . rawurlencode( $profile_member['email'] ),
            'phone'            => techtitans_tel( $profile_member['phone'] ),
            'facebook'         => $profile_member['facebook'],
        );
    }
    ?>

    <!-- =========================
         FULL PROFILE WINDOW
         Opened by "View Full Profile" on a team card.
         js/team-flip.js fills it from the list below.
    ========================== -->
    <script type="application/json" id="team-profile-data"><?php echo wp_json_encode( $profile_data ); ?></script>

    <dialog class="profile-modal" id="team-profile-modal" aria-labelledby="profile-modal-name">
        <div class="profile-modal-card">

            <button type="button" class="profile-modal-close" aria-label="Close full profile">
                <i class="fas fa-xmark" aria-hidden="true"></i>
            </button>

            <div class="profile-modal-side">
                <div class="profile-modal-photo">
                    <img src="" alt="" data-profile="photo" width="180" height="180">
                </div>
                <h2 id="profile-modal-name" data-profile="name"></h2>
                <span class="profile-modal-role" data-profile="role"></span>
                <p class="profile-modal-program">BSIT &middot; Opol Community College</p>

                <div class="profile-modal-contact">
                    <a href="#" data-profile="email" target="_blank" rel="noopener noreferrer"><i class="fas fa-envelope" aria-hidden="true"></i> Email</a>
                    <a href="#" data-profile="phone"><i class="fas fa-phone" aria-hidden="true"></i> Call</a>
                    <a href="#" data-profile="facebook" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook-f" aria-hidden="true"></i> Facebook</a>
                </div>
            </div>

            <div class="profile-modal-main">

                <section class="profile-modal-section">
                    <h3>About me</h3>
                    <p data-profile="about"></p>
                </section>

                <section class="profile-modal-section">
                    <h3>Educational background</h3>
                    <div class="profile-edu-card">
                        <span class="profile-edu-icon"><i class="fas fa-graduation-cap" aria-hidden="true"></i></span>
                        <div>
                            <strong>Bachelor of Science in Information Technology</strong>
                            <span class="profile-edu-school">Opol Community College</span>
                            <span class="profile-edu-status">Currently Studying</span>
                        </div>
                    </div>
                </section>

                <section class="profile-modal-section">
                    <h3>Skills and expertise</h3>
                    <ul class="profile-skill-list" data-profile="skills"></ul>
                </section>

                <section class="profile-modal-section">
                    <h3>Responsibilities in the project</h3>
                    <ul class="profile-resp-list" data-profile="responsibilities"></ul>
                </section>

                <button type="button" class="profile-modal-back">
                    <i class="fas fa-arrow-left" aria-hidden="true"></i> <span data-profile-back-label>Back to team</span>
                </button>

            </div>

        </div>
    </dialog>

    <section class="content-section skills-section" id="skills" aria-labelledby="skills-title">
        <div class="skills-section-heading">
            <span class="section-label">OUR CAPABILITIES</span>
            <h2 id="skills-title">Our Skills</h2>
            <p>Explore the individual strengths and technical skills of our team.</p>
        </div>

        <h3 class="sk-subtitle"><span>Individual Team Skills</span></h3>

        <!-- Four profile panels in a 2 x 2 grid. Each panel keeps ONE person's skills. -->
        <div class="sk-profiles" data-sk-profiles>
            <?php foreach ($skills_members as $m_index => $member) : ?>
                <article class="sk-profile">
                    <header class="sk-head">
                        <img
                            class="sk-avatar"
                            src="<?php echo esc_url($images . $member['photo']); ?>"
                            alt="<?php echo esc_attr($member['name']); ?>"
                            width="56"
                            height="56"
                            loading="lazy"
                        >
                        <div class="sk-who">
                            <h3><?php echo esc_html($member['name']); ?></h3>
                            <span class="sk-role"><?php echo esc_html($member['role']); ?></span>
                        </div>
                        <span class="sk-count"><?php echo esc_html(count($member['skills'])); ?> skills</span>
                    </header>

                    <ul class="sk-rows">
                        <?php foreach ($member['skills'] as $s_index => $skill) :
                            $detail_id = 'sk-detail-' . $m_index . '-' . $s_index;
                            $is_first  = 0 === $s_index;
                        ?>
                            <li class="sk-row<?php echo $is_first ? ' is-open' : ''; ?>" style="--lv: <?php echo esc_attr($skill['level'] / 100); ?>">
                                <button class="sk-row-btn" type="button" aria-expanded="<?php echo $is_first ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr($detail_id); ?>">
                                    <span class="sk-row-name"><?php echo esc_html($skill['name']); ?></span>
                                    <span class="sk-row-pct"><?php echo esc_html($skill['level']); ?>%</span>
                                    <i class="fas fa-chevron-down sk-row-chev" aria-hidden="true"></i>
                                    <span class="sk-meter" role="progressbar" aria-label="<?php echo esc_attr($skill['name']); ?>" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?php echo esc_attr($skill['level']); ?>">
                                        <span class="sk-meter-fill"></span>
                                    </span>
                                </button>
                                <div class="sk-row-more" id="<?php echo esc_attr($detail_id); ?>">
                                    <div class="sk-row-inner">
                                        <p><?php echo esc_html($skill['description']); ?></p>
                                        <div class="sk-tags">
                                            <?php foreach ($skill['tools'] as $tool) : ?>
                                                <span><?php echo esc_html($tool); ?></span>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </article>
            <?php endforeach; ?>
        </div>

    </section>


    <!-- =========================
         OUR GROUP SKILLS
         A dark band with a slow, continuous horizontal ticker.
    ========================== -->
    <section class="content-section skills-group-section" id="group-skills" aria-labelledby="group-skills-title">
        <div class="gs-heading">
            <span class="section-label">WORKING TOGETHER</span>
            <h2 id="group-skills-title">Our Group Skills</h2>
            <p>Technologies and practices we explore together.</p>
        </div>

        <!-- One continuous line, right to left. js (below) adds a second copy so the loop has no gap. -->
        <div class="gs-marquee" data-gs-marquee>
            <ul class="gs-track" data-gs-track aria-label="Technologies and skills our team has worked with">
                <li class="gs-item"><span class="gs-icon"><i class="fab fa-python" aria-hidden="true"></i></span><span class="gs-name">Python</span></li>
                <li class="gs-item"><span class="gs-icon"><i class="fab fa-js" aria-hidden="true"></i></span><span class="gs-name">JavaScript</span></li>
                <li class="gs-item"><span class="gs-icon"><i class="fab fa-java" aria-hidden="true"></i></span><span class="gs-name">Java</span></li>
                <li class="gs-item"><span class="gs-icon"><i class="fas fa-hashtag" aria-hidden="true"></i></span><span class="gs-name">C# / .NET</span></li>
                <li class="gs-item"><span class="gs-icon"><i class="fab fa-react" aria-hidden="true"></i></span><span class="gs-name">React</span></li>
                <li class="gs-item"><span class="gs-icon"><i class="fas fa-sitemap" aria-hidden="true"></i></span><span class="gs-name">Data Structures and Algorithms</span></li>
                <li class="gs-item"><span class="gs-icon"><i class="fas fa-laptop-code" aria-hidden="true"></i></span><span class="gs-name">Programming Fundamentals</span></li>
                <li class="gs-item"><span class="gs-icon"><i class="fab fa-html5" aria-hidden="true"></i></span><span class="gs-name">HTML</span></li>
                <li class="gs-item"><span class="gs-icon"><i class="fab fa-css3-alt" aria-hidden="true"></i></span><span class="gs-name">CSS</span></li>
                <li class="gs-item"><span class="gs-icon"><i class="fab fa-php" aria-hidden="true"></i></span><span class="gs-name">PHP</span></li>
                <li class="gs-item"><span class="gs-icon"><i class="fab fa-wordpress" aria-hidden="true"></i></span><span class="gs-name">WordPress</span></li>
                <li class="gs-item"><span class="gs-icon"><i class="fas fa-database" aria-hidden="true"></i></span><span class="gs-name">SQL</span></li>
                <li class="gs-item"><span class="gs-icon"><i class="fas fa-layer-group" aria-hidden="true"></i></span><span class="gs-name">Database Fundamentals</span></li>
                <li class="gs-item"><span class="gs-icon"><i class="fab fa-aws" aria-hidden="true"></i></span><span class="gs-name">Amazon Web Services (AWS)</span></li>
                <li class="gs-item"><span class="gs-icon"><i class="fab fa-microsoft" aria-hidden="true"></i></span><span class="gs-name">Microsoft Azure</span></li>
                <li class="gs-item"><span class="gs-icon"><i class="fab fa-google" aria-hidden="true"></i></span><span class="gs-name">Google Cloud Platform (GCP)</span></li>
                <li class="gs-item"><span class="gs-icon"><i class="fab fa-git-alt" aria-hidden="true"></i></span><span class="gs-name">Git</span></li>
                <li class="gs-item"><span class="gs-icon"><i class="fab fa-github" aria-hidden="true"></i></span><span class="gs-name">GitHub</span></li>
                <li class="gs-item"><span class="gs-icon"><i class="fas fa-file-excel" aria-hidden="true"></i></span><span class="gs-name">Microsoft Excel</span></li>
                <li class="gs-item"><span class="gs-icon"><i class="fas fa-table" aria-hidden="true"></i></span><span class="gs-name">Google Sheets</span></li>
                <li class="gs-item"><span class="gs-icon"><i class="fas fa-microchip" aria-hidden="true"></i></span><span class="gs-name">Arduino</span></li>
                <li class="gs-item"><span class="gs-icon"><i class="fas fa-wifi" aria-hidden="true"></i></span><span class="gs-name">ESP32 and IoT</span></li>
                <li class="gs-item"><span class="gs-icon"><i class="fas fa-memory" aria-hidden="true"></i></span><span class="gs-name">Computer Hardware Components</span></li>
                <li class="gs-item"><span class="gs-icon"><i class="fas fa-screwdriver-wrench" aria-hidden="true"></i></span><span class="gs-name">Hardware Troubleshooting and Repair</span></li>
                <li class="gs-item"><span class="gs-icon"><i class="fas fa-mobile-screen" aria-hidden="true"></i></span><span class="gs-name">Smartphone Configuration and Troubleshooting</span></li>
            </ul>
        </div>
    </section>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        /* ---------- Individual skills: open one skill at a time in each panel ---------- */
        var profiles = document.querySelector('[data-sk-profiles]');

        if (profiles) {
            // modern.css folds the closed rows only when this class exists.
            document.documentElement.classList.add('tt-sk-ready');

            profiles.addEventListener('click', function (event) {
                var button = event.target.closest('.sk-row-btn');
                if (!button) return;

                var row = button.closest('.sk-row');
                var list = row.parentNode;

                Array.prototype.forEach.call(list.children, function (other) {
                    var open = other === row;
                    other.classList.toggle('is-open', open);
                    other.querySelector('.sk-row-btn').setAttribute('aria-expanded', open ? 'true' : 'false');
                });
            });

            /* ---------- Phones: swipe sideways between team members ----------
               modern.css turns the panels into a swipe row on small screens.
               Here we add the arrows and dots that show where you are. */
            var panels = Array.prototype.slice.call(profiles.querySelectorAll('.sk-profile'));
            var stripQuery = window.matchMedia('(max-width: 760px)');
            var motionOff = window.matchMedia('(prefers-reduced-motion: reduce)');

            var pager = document.createElement('div');
            pager.className = 'sk-pager';
            pager.innerHTML =
                '<button type="button" class="sk-pager-btn" data-dir="-1" aria-label="Previous team member">' +
                '<i class="fas fa-chevron-left" aria-hidden="true"></i></button>' +
                '<div class="sk-dots" role="group" aria-label="Choose a team member"></div>' +
                '<button type="button" class="sk-pager-btn" data-dir="1" aria-label="Next team member">' +
                '<i class="fas fa-chevron-right" aria-hidden="true"></i></button>';
            profiles.parentNode.insertBefore(pager, profiles.nextSibling);

            var dotsBox = pager.querySelector('.sk-dots');
            var prevBtn = pager.querySelector('[data-dir="-1"]');
            var nextBtn = pager.querySelector('[data-dir="1"]');

            panels.forEach(function (panel, i) {
                var nameEl = panel.querySelector('.sk-head h4, .sk-head h3, .sk-name');
                var name = nameEl ? nameEl.textContent.trim() : 'member ' + (i + 1);
                var dot = document.createElement('button');
                dot.type = 'button';
                dot.className = 'sk-dot';
                dot.setAttribute('aria-label', 'Show ' + name);
                dot.addEventListener('click', function () { goTo(i); });
                dotsBox.appendChild(dot);
            });

            var dots = Array.prototype.slice.call(dotsBox.children);
            var current = 0;
            var ticking = false;

            function goTo(index) {
                index = Math.max(0, Math.min(panels.length - 1, index));
                var left = panels[index].offsetLeft - parseFloat(getComputedStyle(profiles).paddingLeft || 0);
                profiles.scrollTo({ left: left, behavior: motionOff.matches ? 'auto' : 'smooth' });
            }

            function sync() {
                ticking = false;
                if (!stripQuery.matches) return;

                var best = 0;
                var bestDistance = Infinity;
                var pad = parseFloat(getComputedStyle(profiles).paddingLeft || 0);

                panels.forEach(function (panel, i) {
                    var distance = Math.abs(panel.offsetLeft - pad - profiles.scrollLeft);
                    if (distance < bestDistance) { bestDistance = distance; best = i; }
                });

                // At the far right end the last card may not reach the left edge.
                if (profiles.scrollLeft + profiles.clientWidth >= profiles.scrollWidth - 2) {
                    best = panels.length - 1;
                }

                current = best;
                dots.forEach(function (dot, i) {
                    dot.classList.toggle('is-active', i === best);
                    if (i === best) { dot.setAttribute('aria-current', 'true'); } else { dot.removeAttribute('aria-current'); }
                });
                prevBtn.disabled = best === 0;
                nextBtn.disabled = best === panels.length - 1;
            }

            pager.addEventListener('click', function (event) {
                var btn = event.target.closest('.sk-pager-btn');
                if (btn && !btn.disabled) goTo(current + parseInt(btn.getAttribute('data-dir'), 10));
            });

            profiles.addEventListener('scroll', function () {
                if (!ticking) { ticking = true; window.requestAnimationFrame(sync); }
            }, { passive: true });
            window.addEventListener('resize', sync);
            sync();
        }

        /* ---------- Group skills: continuous ticker (never pauses) ---------- */
        var marquee = document.querySelector('[data-gs-marquee]');
        var track = document.querySelector('[data-gs-track]');
        var calm = window.matchMedia('(prefers-reduced-motion: reduce)');

        if (!marquee || !track || calm.matches) return;

        var originals = Array.prototype.slice.call(track.children);

        // Copy the whole list as many times as needed so the line is always longer
        // than the screen, then slide exactly one list-width to the left and repeat.
        function build() {
            Array.prototype.slice.call(track.children).forEach(function (item) {
                if (item.getAttribute('data-copy')) track.removeChild(item);
            });
            track.style.removeProperty('--gs-shift');

            var setWidth = originals[originals.length - 1].getBoundingClientRect().right -
                           originals[0].getBoundingClientRect().left;
            var itemGap = parseFloat(getComputedStyle(originals[0]).marginRight) || 0;
            setWidth += itemGap;

            var copies = Math.ceil(marquee.clientWidth / setWidth) + 1;

            for (var n = 0; n < copies; n++) {
                originals.forEach(function (item) {
                    var copy = item.cloneNode(true);
                    copy.setAttribute('aria-hidden', 'true');
                    copy.setAttribute('data-copy', '1');
                    track.appendChild(copy);
                });
            }

            track.style.setProperty('--gs-shift', setWidth.toFixed(2) + 'px');
            // about 60 pixels per second on every screen size
            track.style.setProperty('--gs-duration', Math.max(20, setWidth / 60).toFixed(1) + 's');
        }

        document.documentElement.classList.add('tt-gs-ready');
        build();

        var resizeTimer = 0;
        window.addEventListener('resize', function () {
            window.clearTimeout(resizeTimer);
            resizeTimer = window.setTimeout(build, 200);
        });
    });
    </script>

    <!-- =========================
     PROJECTS SECTION
     All project information lives in the $projects list below.
     The cards stay short; the full details open in the pop-up window.
========================== -->
<?php
$pj_dir = $images . 'projects/';

$projects = array(
    array(
        'id'       => 'temu',
        'title'    => 'TEMU - Traffic Enforcement and Management Unit',
        'card'     => 'TEMU',
        'short'    => 'A web system for El Salvador City\'s Traffic Enforcement and Management Unit.',
        'badge'    => 'In Development',
        'badge_cl' => 'is-progress',
        'cover'    => $images . 'temu-login-preview.png',
        'fit'      => 'cover',
        'slides'   => array(
            array( 'src' => $images . 'temu-login-preview.png', 'cap' => 'TEMU sign-in page' ),
            array( 'src' => $pj_dir . 'temu-01-system-mockup.jpg', 'cap' => 'TEMU on a laptop' ),
            array( 'src' => $pj_dir . 'temu-06-dashboard.jpg', 'cap' => 'Dashboard: ticket totals, collection rate, and charts' ),
            array( 'src' => $pj_dir . 'temu-04-duty-map.jpg', 'cap' => 'Duty Map: live enforcer tracking and duty locations' ),
            array( 'src' => $pj_dir . 'temu-05-face-registrations.jpg', 'cap' => 'Face Registrations: reviewing registered enforcers' ),
            array( 'src' => $pj_dir . 'temu-07-payments-demo.jpg', 'cap' => 'Presenting the Payments page of the system' ),
            array( 'src' => $pj_dir . 'temu-08-face-registration-demo.jpg', 'cap' => 'Trying face registration on a phone during the demo' ),
            array( 'src' => $pj_dir . 'temu-02-system-presentation.jpg', 'cap' => 'Presenting the system dashboard' ),
            array( 'src' => $pj_dir . 'temu-03-capstone-defended.jpg', 'cap' => 'Capstone defended' ),
            array( 'src' => $pj_dir . 'temu-09-defense-with-panel.jpg', 'cap' => 'After the defense, with our panelists and adviser' ),
        ),
        'about'    => 'TEMU is a web-based system for the Traffic Enforcement and Management Unit of El Salvador City. We are building it as our BSIT capstone project.',
        'purpose'  => 'To help the unit manage its work in one organized place.',
        'features' => array(
            'Secure email and password sign-in, with show password, remember me, and forgot password',
            'Dashboard with charts',
            'Separate areas for Engineering, Education, and Enforcement',
        ),
        'tech'     => array( 'PHP', 'MySQL', 'HTML', 'CSS', 'JavaScript' ),
        'team'     => array(
            array( 'Jessa', 'Project Manager' ),
            array( 'Luis', 'Programmer' ),
            array( 'Johnpaul', 'Analyst' ),
            array( 'Juliane', 'Technical Writer' ),
        ),
        'outcome'  => 'We presented the system to the unit. It is still in development and deployment.',
        'link'     => array( 'https://ivory-gerbil-502781.hostingersite.com/login', 'Visit the live development site' ),
    ),
    array(
        'id'       => 'pechayguard',
        'title'    => 'PechayGuard: IoT-Based Automatic Pest Monitoring and Spraying System for Pechay using ESP32',
        'card'     => 'PechayGuard',
        'short'    => 'An ESP32 system that detects pests and sprays automatically.',
        'badge'    => 'Defended Prototype',
        'badge_cl' => 'is-done',
        'cover'    => $images . 'smart-pechay-system.png',
        'fit'      => 'cover',
        'slides'   => array(
            array( 'src' => $images . 'smart-pechay-system.png', 'cap' => 'System diagram' ),
            array( 'src' => $pj_dir . 'pechayguard-01-defense-day.jpg', 'cap' => 'Prototype defense day' ),
            array( 'src' => $pj_dir . 'pechayguard-02-prototype-defense.jpg', 'cap' => 'The working prototype: PVC frame, plant tray and control box' ),
            array( 'src' => $pj_dir . 'pechayguard-03-control-box.jpg', 'cap' => 'Inside the control box: ESP32, relay and LCD' ),
        ),
        'about'    => 'PechayGuard is an ESP32-based prototype that watches a pechay plant tray, detects pest movement, and sprays the plants automatically.',
        'purpose'  => 'To reduce the manual work of checking and spraying pechay plants.',
        'how'      => array(
            'The system keeps monitoring the plants.',
            'A PIR sensor detects movement.',
            'An LED and buzzer give an alert, and the LCD shows the status.',
            'The relay switches on the 12V pump.',
            'The pump sprays for a set time, then the system goes back to monitoring.',
        ),
        'tech'     => array( 'ESP32', 'PIR sensor', 'I2C LCD', 'LED and buzzer', 'Relay module', '12V pump', 'PVC frame' ),
        'team'     => array( 'Built and defended by the Tech Titans team.' ),
        'outcome'  => 'A working prototype that we presented and defended.',
    ),
    array(
        'id'       => 'portfolio',
        'title'    => 'Tech Titans Portfolio Website',
        'card'     => 'Tech Titans Portfolio Website',
        'short'    => 'Our custom WordPress portfolio.',
        'badge'    => 'Team Portfolio',
        'badge_cl' => 'is-active',
        'cover'    => $pj_dir . 'portfolio-01-desktop-home.jpg',
        'fit'      => 'contain',
        'slides'   => array(
            array( 'src' => $pj_dir . 'portfolio-01-desktop-home.jpg', 'cap' => 'Home page on desktop' ),
            array( 'src' => $pj_dir . 'portfolio-02-mobile-home.jpg', 'cap' => 'Mobile view' ),
            array( 'src' => $pj_dir . 'portfolio-03-desktop-services.jpg', 'cap' => 'Services section' ),
        ),
        'about'    => 'The website you are viewing right now. It is our custom WordPress theme that introduces the team, our skills, and our projects.',
        'purpose'  => 'To introduce Tech Titans and show our work in one place.',
        'features' => array(
            'Custom WordPress theme',
            'Light and Dark mode',
            'Flip team cards with full profiles',
            'Skills panels, process, and services sections',
            'Works on phones, tablets, and desktops',
        ),
        'tech'     => array( 'WordPress', 'PHP', 'HTML', 'CSS', 'JavaScript', 'GitHub' ),
        'team'     => array( 'Designed and built collaboratively by the whole Tech Titans team.' ),
        'outcome'  => 'Live online, with ongoing improvements.',
        'current'  => true,
    ),
);

$activities = array(
    'id'       => 'activities',
    'title'    => 'Hands-On Arduino and IoT Activities',
    'badge'    => 'Practice Labs',
    'badge_cl' => 'is-lab',
    'blurb'    => 'Smaller hands-on exercises from our coursework, where we practiced the basics behind our bigger projects.',
    'slides'   => array(
        array(
            'src'   => $pj_dir . 'arduino-01-relay-pump.jpg',
            'title' => 'Relay and Water Pump Control',
            'cap'   => 'Switching a pump on and off with an ESP32 and a relay. This is the idea behind automatic spraying.',
        ),
        array(
            'src'   => $pj_dir . 'arduino-02-multi-led.jpg',
            'title' => 'Multi-LED Control',
            'cap'   => 'Controlling several LEDs with resistors on a breadboard.',
        ),
        array(
            'src'   => $pj_dir . 'arduino-03-lcd-status.jpg',
            'title' => 'LCD Status Display',
            'cap'   => 'Showing status messages on an LCD, with an LED indicator.',
        ),
        array(
            'src'   => $pj_dir . 'arduino-04-ldr-light-sensor.jpg',
            'title' => 'LDR Light Sensor',
            'cap'   => 'Reading the amount of light with an LDR and controlling LEDs from it.',
        ),
    ),
    'about'    => 'Small practice exercises from our coursework. Each one teaches one basic skill we later used in bigger projects like PechayGuard.',
    'purpose'  => 'To practice reading sensors, controlling outputs, and wiring circuits correctly before building full systems.',
    'tech'     => array( 'Arduino', 'ESP32', 'Breadboard', 'LEDs and resistors', 'Relay module', 'LCD', 'LDR sensor' ),
    'team'     => array( 'Practiced by the Tech Titans team as part of our coursework.' ),
);

/**
 * Prints one image gallery plus the information panel for the pop-up.
 * $p = project (or the activities list). Used inside a <template>.
 */
function tt_pj_render( $p, $is_activity = false ) {
    $count = count( $p['slides'] );
    ?>
    <div class="pj-gallery" data-count="<?php echo (int) $count; ?>">
        <div class="pj-stage" tabindex="0" role="group" aria-roledescription="carousel" aria-label="<?php echo esc_attr( $p['title'] ); ?> photos">
            <?php foreach ( $p['slides'] as $i => $s ) : ?>
                <div class="pj-slide<?php echo 0 === $i ? ' is-active' : ''; ?>"
                     data-title="<?php echo esc_attr( isset( $s['title'] ) ? $s['title'] : '' ); ?>"
                     data-cap="<?php echo esc_attr( $s['cap'] ); ?>"
                     aria-hidden="<?php echo 0 === $i ? 'false' : 'true'; ?>">
                    <img src="<?php echo esc_url( $s['src'] ); ?>"
                         alt="<?php echo esc_attr( ( isset( $s['title'] ) ? $s['title'] . '. ' : '' ) . $s['cap'] ); ?>"
                         loading="<?php echo 0 === $i ? 'eager' : 'lazy'; ?>" decoding="async" draggable="false">
                </div>
            <?php endforeach; ?>
            <?php if ( $count > 1 ) : ?>
                <button type="button" class="pj-nav pj-prev" aria-label="Previous image"><i class="fas fa-chevron-left" aria-hidden="true"></i></button>
                <button type="button" class="pj-nav pj-next" aria-label="Next image"><i class="fas fa-chevron-right" aria-hidden="true"></i></button>
                <span class="pj-count" aria-live="polite">1 / <?php echo (int) $count; ?></span>
            <?php endif; ?>
        </div>
        <div class="pj-caption" aria-live="polite">
            <strong class="pj-cap-title"></strong>
            <span class="pj-cap-text"></span>
        </div>
        <?php if ( $count > 1 ) : ?>
            <div class="pj-thumbs">
                <?php foreach ( $p['slides'] as $i => $s ) : ?>
                    <button type="button" class="pj-thumb<?php echo 0 === $i ? ' is-active' : ''; ?>"
                            data-go="<?php echo (int) $i; ?>"
                            aria-label="Show image <?php echo (int) ( $i + 1 ); ?> of <?php echo (int) $count; ?>">
                        <img src="<?php echo esc_url( $s['src'] ); ?>" alt="" loading="lazy" decoding="async" draggable="false">
                    </button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="pj-info">
        <span class="pj-badge <?php echo esc_attr( $p['badge_cl'] ); ?>"><?php echo esc_html( $p['badge'] ); ?></span>
        <h3 class="pj-title" id="pj-title" data-title-slot><?php echo esc_html( $p['title'] ); ?></h3>
        <p class="pj-lead"><?php echo esc_html( $p['about'] ); ?></p>

        <section class="pj-block">
            <h4><i class="fas fa-bullseye" aria-hidden="true"></i> Purpose</h4>
            <p><?php echo esc_html( $p['purpose'] ); ?></p>
        </section>

        <?php if ( ! empty( $p['how'] ) ) : ?>
            <section class="pj-block">
                <h4><i class="fas fa-gears" aria-hidden="true"></i> How it works</h4>
                <ol class="pj-steps">
                    <?php foreach ( $p['how'] as $step ) : ?>
                        <li><?php echo esc_html( $step ); ?></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>

        <?php if ( ! empty( $p['features'] ) ) : ?>
            <section class="pj-block">
                <h4><i class="fas fa-list-check" aria-hidden="true"></i> Key features</h4>
                <ul class="pj-list">
                    <?php foreach ( $p['features'] as $f ) : ?>
                        <li><i class="fas fa-check" aria-hidden="true"></i><span><?php echo esc_html( $f ); ?></span></li>
                    <?php endforeach; ?>
                </ul>
            </section>
        <?php endif; ?>

        <section class="pj-block">
            <h4><i class="fas fa-microchip" aria-hidden="true"></i> <?php echo $is_activity ? 'Parts and tools' : 'Technologies and tools'; ?></h4>
            <div class="pj-tags">
                <?php foreach ( $p['tech'] as $t ) : ?>
                    <span><?php echo esc_html( $t ); ?></span>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="pj-block">
            <h4><i class="fas fa-users" aria-hidden="true"></i> Our contributions</h4>
            <?php if ( isset( $p['team'][0] ) && is_array( $p['team'][0] ) ) : ?>
                <ul class="pj-roles">
                    <?php foreach ( $p['team'] as $m ) : ?>
                        <li><strong><?php echo esc_html( $m[0] ); ?></strong><span><?php echo esc_html( $m[1] ); ?></span></li>
                    <?php endforeach; ?>
                </ul>
            <?php else : ?>
                <p><?php echo esc_html( $p['team'][0] ); ?></p>
            <?php endif; ?>
        </section>

        <?php if ( ! empty( $p['outcome'] ) ) : ?>
            <section class="pj-block">
                <h4><i class="fas fa-flag-checkered" aria-hidden="true"></i> Outcome and status</h4>
                <p><?php echo esc_html( $p['outcome'] ); ?></p>
            </section>
        <?php endif; ?>

        <?php if ( ! empty( $p['link'] ) ) : ?>
            <a class="pj-cta" href="<?php echo esc_url( $p['link'][0] ); ?>" target="_blank" rel="noopener noreferrer">
                <?php echo esc_html( $p['link'][1] ); ?> <i class="fas fa-arrow-up-right-from-square" aria-hidden="true"></i>
            </a>
        <?php elseif ( ! empty( $p['current'] ) ) : ?>
            <span class="pj-cta pj-cta-here"><i class="fas fa-circle-check" aria-hidden="true"></i> You are viewing this project</span>
        <?php endif; ?>
    </div>
    <?php
}
?>
<section class="content-section projects-section" id="projects">

    <span class="section-label">OUR WORK</span>

    <h2>Our Projects</h2>

    <p class="section-intro">
        Explore the systems and digital solutions we are developing
        through teamwork, creativity, and continuous learning.
    </p>

    <div class="project-grid project-grid-three pj-grid">
        <?php foreach ( $projects as $p ) : ?>
            <article class="project-card project-card-featured pj-card">
                <div class="project-image-link pj-media pj-fit-<?php echo esc_attr( $p['fit'] ); ?>">
                    <img class="project-image" src="<?php echo esc_url( $p['cover'] ); ?>"
                         alt="<?php echo esc_attr( $p['card'] . ' preview' ); ?>" loading="lazy" decoding="async">
                </div>
                <div class="pj-card-body">
                    <span class="pj-badge <?php echo esc_attr( $p['badge_cl'] ); ?>"><?php echo esc_html( $p['badge'] ); ?></span>
                    <h3>
                        <button type="button" class="pj-open" data-pj-open="<?php echo esc_attr( $p['id'] ); ?>" aria-haspopup="dialog">
                            <?php echo esc_html( $p['card'] ); ?>
                        </button>
                    </h3>
                    <p><?php echo esc_html( $p['short'] ); ?></p>
                    <span class="pj-more" aria-hidden="true">View Project <i class="fas fa-arrow-right"></i></span>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <!-- Smaller coursework activities: one slim strip so the grid stays clean -->
    <article class="pj-strip">
        <div class="pj-strip-text">
            <span class="pj-badge <?php echo esc_attr( $activities['badge_cl'] ); ?>"><?php echo esc_html( $activities['badge'] ); ?></span>
            <h3>
                <button type="button" class="pj-open" data-pj-open="activities" aria-haspopup="dialog">
                    <?php echo esc_html( $activities['title'] ); ?>
                </button>
            </h3>
            <p><?php echo esc_html( $activities['blurb'] ); ?></p>
        </div>
        <div class="pj-strip-thumbs" aria-hidden="true">
            <?php foreach ( $activities['slides'] as $s ) : ?>
                <img src="<?php echo esc_url( $s['src'] ); ?>" alt="" loading="lazy" decoding="async">
            <?php endforeach; ?>
        </div>
        <span class="pj-more" aria-hidden="true">View Activities <i class="fas fa-arrow-right"></i></span>
    </article>

    <!-- Pop-up content. Nothing here is shown until a card is opened. -->
    <?php foreach ( $projects as $p ) : ?>
        <template id="pj-tpl-<?php echo esc_attr( $p['id'] ); ?>"><?php tt_pj_render( $p ); ?></template>
    <?php endforeach; ?>
    <template id="pj-tpl-activities"><?php tt_pj_render( $activities, true ); ?></template>

    <div class="pj-modal" id="pj-modal" hidden>
        <div class="pj-backdrop" data-pj-close></div>
        <div class="pj-dialog" role="dialog" aria-modal="true" aria-labelledby="pj-title" tabindex="-1">
            <button type="button" class="pj-close" aria-label="Close project details" data-pj-close>
                <i class="fas fa-xmark" aria-hidden="true"></i>
            </button>
            <div class="pj-body"></div>
        </div>
    </div>

    <script>
    (function () {
        if (window.__ttProjects) { return; }
        window.__ttProjects = true;

        var modal = document.getElementById('pj-modal');
        if (!modal) { return; }
        // Move the pop-up to <body> so no animated parent can trap it.
        document.body.appendChild(modal);

        var dialog = modal.querySelector('.pj-dialog');
        var body = modal.querySelector('.pj-body');
        var closeBtn = modal.querySelector('.pj-close');
        var root = document.documentElement;
        var opener = null, index = 0, count = 0, closing = false, closeTimer = 0;
        var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var scrollY = 0;

        function slides() { return body.querySelectorAll('.pj-slide'); }

        function show(i) {
            var list = slides();
            if (!list.length) { return; }
            index = (i + list.length) % list.length;
            list.forEach(function (s, n) {
                var on = n === index;
                s.classList.toggle('is-active', on);
                s.setAttribute('aria-hidden', on ? 'false' : 'true');
            });
            body.querySelectorAll('.pj-thumb').forEach(function (t, n) {
                t.classList.toggle('is-active', n === index);
                if (n === index) { t.setAttribute('aria-current', 'true'); } else { t.removeAttribute('aria-current'); }
            });
            var cur = list[index];
            var c = body.querySelector('.pj-count');
            if (c) { c.textContent = (index + 1) + ' / ' + list.length; }
            var t1 = body.querySelector('.pj-cap-title');
            var t2 = body.querySelector('.pj-cap-text');
            if (t1) { t1.textContent = cur.getAttribute('data-title') || ''; }
            if (t2) { t2.textContent = cur.getAttribute('data-cap') || ''; }
            var th = body.querySelector('.pj-thumb.is-active');
            var strip = body.querySelector('.pj-thumbs');
            if (th && strip && strip.scrollWidth > strip.clientWidth) {
                strip.scrollTo({ left: th.offsetLeft - (strip.clientWidth - th.offsetWidth) / 2, behavior: reduce ? 'auto' : 'smooth' });
            }
        }

        function lockScroll() {
            scrollY = window.pageYOffset;
            var gap = window.innerWidth - root.clientWidth;
            root.style.setProperty('--pj-gap', gap + 'px');
            root.classList.add('pj-lock');
        }
        function unlockScroll() {
            root.classList.remove('pj-lock');
            root.style.removeProperty('--pj-gap');
            // Keep the page exactly where it was.
            if (Math.abs(window.pageYOffset - scrollY) > 1) { window.scrollTo(0, scrollY); }
        }

        function open(id, from) {
            var tpl = document.getElementById('pj-tpl-' + id);
            if (!tpl || !modal.hidden && !closing) { return; }
            clearTimeout(closeTimer);
            closing = false;
            opener = from || null;
            body.innerHTML = '';
            body.appendChild(tpl.content.cloneNode(true));
            body.scrollTop = 0;
            var info = body.querySelector('.pj-info');
            if (info) { info.scrollTop = 0; }
            count = slides().length;
            modal.classList.remove('is-closing');
            modal.hidden = false;
            lockScroll();
            show(0);
            // next frame so the entrance animation actually runs
            requestAnimationFrame(function () {
                requestAnimationFrame(function () { modal.classList.add('is-open'); });
            });
            closeBtn.focus({ preventScroll: true });
        }

        function close() {
            if (modal.hidden || closing) { return; }
            closing = true;
            modal.classList.remove('is-open');
            modal.classList.add('is-closing');
            function done() {
                modal.hidden = true;
                modal.classList.remove('is-closing');
                body.innerHTML = '';
                closing = false;
                unlockScroll();
                if (opener && document.contains(opener)) { opener.focus({ preventScroll: true }); }
                opener = null;
            }
            if (reduce) { done(); } else { closeTimer = setTimeout(done, 230); }
        }

        // Cards (one listener for the whole section)
        document.getElementById('projects').addEventListener('click', function (e) {
            var b = e.target.closest('[data-pj-open]');
            if (b) { open(b.getAttribute('data-pj-open'), b); }
        });

        // Inside the pop-up: close, arrows, thumbnails
        modal.addEventListener('click', function (e) {
            if (e.target.closest('[data-pj-close]')) { close(); return; }
            if (e.target.closest('.pj-prev')) { show(index - 1); return; }
            if (e.target.closest('.pj-next')) { show(index + 1); return; }
            var t = e.target.closest('.pj-thumb');
            if (t) { show(parseInt(t.getAttribute('data-go'), 10) || 0); }
        });

        // Keyboard: Escape, arrows, and a Tab trap
        document.addEventListener('keydown', function (e) {
            if (modal.hidden) { return; }
            if (e.key === 'Escape') { e.preventDefault(); close(); return; }
            if ((e.key === 'ArrowLeft' || e.key === 'ArrowRight') && count > 1) {
                var tag = (document.activeElement && document.activeElement.tagName) || '';
                if (tag === 'INPUT' || tag === 'TEXTAREA') { return; }
                e.preventDefault();
                show(index + (e.key === 'ArrowRight' ? 1 : -1));
                return;
            }
            if (e.key === 'Tab') {
                var f = Array.prototype.filter.call(
                    dialog.querySelectorAll('a[href], button:not([disabled]), [tabindex="0"]'),
                    function (el) { return el.offsetParent !== null; }
                );
                if (!f.length) { e.preventDefault(); dialog.focus(); return; }
                var first = f[0], last = f[f.length - 1], a = document.activeElement;
                if (!dialog.contains(a)) { e.preventDefault(); first.focus(); }
                else if (e.shiftKey && a === first) { e.preventDefault(); last.focus(); }
                else if (!e.shiftKey && a === last) { e.preventDefault(); first.focus(); }
            }
        });

        // Swipe on the picture (phones)
        var sx = 0, sy = 0, tracking = false;
        modal.addEventListener('touchstart', function (e) {
            if (!e.target.closest('.pj-stage') || e.touches.length !== 1) { tracking = false; return; }
            tracking = true; sx = e.touches[0].clientX; sy = e.touches[0].clientY;
        }, { passive: true });
        modal.addEventListener('touchend', function (e) {
            if (!tracking) { return; }
            tracking = false;
            var t = e.changedTouches[0], dx = t.clientX - sx, dy = t.clientY - sy;
            if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy) * 1.4 && count > 1) {
                show(index + (dx < 0 ? 1 : -1));
            }
        }, { passive: true });
    })();
    </script>

</section>




    <!-- =========================
         HOW IDEAS BECOME SOLUTIONS
         A glowing "signal path" that draws itself as you scroll.
         Each stage can be opened for more detail.
    ========================== -->
    <?php
    $process_stages = array(
        array(
            'icon'    => 'fa-magnifying-glass',
            'title'   => 'Identify the Problem',
            'summary' => 'We start by understanding who needs help and what is really going wrong.',
            'detail'  => 'We talk with the people involved, look at how the problem happens today, and write clear goals. This keeps us solving the real issue instead of only its visible symptoms.',
            'tools'   => array( 'Interviews', 'Observation', 'Problem statement' ),
        ),
        array(
            'icon'    => 'fa-lightbulb',
            'title'   => 'Explore Ideas',
            'summary' => 'We research possible approaches and choose the most practical one.',
            'detail'  => 'We compare existing solutions, brainstorm together, and check which idea fits our time, skills, and budget. The best idea is the one we can actually build well.',
            'tools'   => array( 'Research', 'Brainstorming', 'Feasibility check' ),
        ),
        array(
            'icon'    => 'fa-compass-drafting',
            'title'   => 'Plan and Design',
            'summary' => 'We organize requirements, shape the structure, and pick the technologies.',
            'detail'  => 'We list what the solution must do, sketch the screens and data, divide the tasks among teammates, and decide which tools to use before writing code.',
            'tools'   => array( 'Requirements', 'Wireframes', 'Diagrams', 'Task planning' ),
        ),
        array(
            'icon'    => 'fa-code',
            'title'   => 'Develop and Build',
            'summary' => 'We turn the plan into a working website, system, or device.',
            'detail'  => 'We build step by step, save our progress with version control, and review each other\'s work so the parts fit together into one working solution.',
            'tools'   => array( 'HTML &amp; CSS', 'PHP &amp; WordPress', 'Git &amp; GitHub', 'Arduino / ESP32' ),
        ),
        array(
            'icon'    => 'fa-bug',
            'title'   => 'Test and Improve',
            'summary' => 'We look for errors, fix them, and refine what we built.',
            'detail'  => 'We try the solution the way real users would, track down bugs, and improve the weak spots. What we learn here often sends us back to plan or build again.',
            'tools'   => array( 'Debugging', 'Peer testing', 'Feedback' ),
        ),
        array(
            'icon'    => 'fa-circle-check',
            'title'   => 'Deliver the Solution',
            'summary' => 'We present a working result that answers the original problem.',
            'detail'  => 'We deploy it, write simple documentation, and show the result to the people it was made for, then check that it really solves what we set out to fix.',
            'tools'   => array( 'Deployment', 'Documentation', 'Demo' ),
        ),
    );
    ?>
    <section class="content-section process-section" id="process" aria-labelledby="process-title">

        <span class="section-label">FROM IDEA TO IMPLEMENTATION</span>

        <h2 id="process-title">How Ideas Become <span class="process-accent">Solutions</span></h2>

        <p class="section-intro">
            Every project we build follows the same path, from understanding a
            problem to delivering something that works. Select a stage to see
            what happens there.
        </p>

        <div class="px-path" data-px-path>

            <span class="px-line" aria-hidden="true" data-px-line>
                <span class="px-line-fill"></span>
                <span class="px-spark"></span>
            </span>

            <ol class="px-stages">
                <?php foreach ( $process_stages as $index => $stage ) :
                    $number = str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT );
                    $detail_id = 'px-detail-' . ( $index + 1 );
                    ?>
                    <li class="px-stage" data-px-stage>
                        <span class="px-node" aria-hidden="true">
                            <i class="fas <?php echo esc_attr( $stage['icon'] ); ?>"></i>
                        </span>

                        <div class="px-body">
                            <span class="px-num" aria-hidden="true"><?php echo esc_html( $number ); ?></span>

                            <h3>
                                <button type="button" class="px-btn" aria-expanded="false"
                                        aria-controls="<?php echo esc_attr( $detail_id ); ?>">
                                    <span class="px-btn-text"><?php echo esc_html( $stage['title'] ); ?></span>
                                    <i class="fas fa-chevron-down px-chevron" aria-hidden="true"></i>
                                </button>
                            </h3>

                            <p class="px-summary"><?php echo esc_html( $stage['summary'] ); ?></p>

                            <div class="px-more" id="<?php echo esc_attr( $detail_id ); ?>">
                                <div class="px-more-inner">
                                    <p><?php echo esc_html( $stage['detail'] ); ?></p>
                                    <ul class="px-tools" aria-label="Tools and methods for this stage">
                                        <?php foreach ( $stage['tools'] as $tool ) : ?>
                                            <li><?php echo wp_kses( $tool, array() ); ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ol>
        </div>

        <p class="px-note">
            <i class="fas fa-rotate" aria-hidden="true"></i>
            Real projects loop: what we learn while testing often sends us back to plan or build again.
        </p>

        <script>
        (function () {
            "use strict";

            var path = document.querySelector("[data-px-path]");

            if (!path) {
                return;
            }

            var line = path.querySelector("[data-px-line]");
            var stages = Array.prototype.slice.call(path.querySelectorAll("[data-px-stage]"));
            var reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
            var queued = false;

            function setOpen(stage, open) {
                var button = stage.querySelector(".px-btn");
                stage.classList.toggle("is-open", open);
                button.setAttribute("aria-expanded", open ? "true" : "false");
            }

            // Click a stage (its title, number, icon or text) to open or close it. One open at a time.
            stages.forEach(function (stage) {
                stage.addEventListener("click", function (event) {
                    if (window.getSelection && String(window.getSelection())) {
                        return;
                    }

                    var wasOpen = stage.classList.contains("is-open");

                    stages.forEach(function (other) {
                        setOpen(other, false);
                    });

                    setOpen(stage, !wasOpen);
                });
            });

            // Everyone sees everything if motion is reduced.
            function lightAll() {
                path.style.setProperty("--px", "1");
                stages.forEach(function (stage) {
                    stage.classList.add("is-in", "is-lit");
                });
            }

            // Draw the line as the visitor scrolls and light each stage the spark reaches.
            function update() {
                queued = false;

                // The line runs from the centre of the first stage icon to the centre of the last one.
                var pathBox = path.getBoundingClientRect();
                var firstBox = stages[0].querySelector(".px-node").getBoundingClientRect();
                var lastBox = stages[stages.length - 1].querySelector(".px-node").getBoundingClientRect();
                var firstCentre = firstBox.top + firstBox.height / 2;
                var lastCentre = lastBox.top + lastBox.height / 2;

                line.style.top = (firstCentre - pathBox.top) + "px";
                line.style.height = Math.max(lastCentre - firstCentre, 1) + "px";

                if (reduce) {
                    return;     // reduced motion: everything stays fully drawn and lit
                }

                var viewport = window.innerHeight || 1;
                var rect = line.getBoundingClientRect();
                var target = viewport * 0.62;
                var progress = (target - rect.top) / Math.max(rect.height, 1);
                progress = Math.max(0, Math.min(1, progress));

                path.style.setProperty("--px", progress.toFixed(4));

                var sparkY = rect.top + progress * rect.height;

                stages.forEach(function (stage) {
                    var node = stage.querySelector(".px-node").getBoundingClientRect();
                    var centre = node.top + node.height / 2;
                    stage.classList.toggle("is-lit", centre <= sparkY + 4);
                });
            }

            function queue() {
                if (!queued) {
                    queued = true;
                    window.requestAnimationFrame(update);
                }
            }

            if (reduce) {
                lightAll();

                if ("ResizeObserver" in window) {
                    new ResizeObserver(update).observe(path);
                }

                update();
                return;
            }

            path.classList.add("tt-px-ready");

            if ("IntersectionObserver" in window) {
                var seen = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add("is-in");
                            seen.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.2 });

                stages.forEach(function (stage) {
                    seen.observe(stage);
                });
            } else {
                stages.forEach(function (stage) {
                    stage.classList.add("is-in");
                });
            }

            window.addEventListener("scroll", queue, { passive: true });
            window.addEventListener("resize", queue);

            if ("ResizeObserver" in window) {
                new ResizeObserver(queue).observe(path);
            }

            update();
        })();
        </script>

    </section>



    <!-- =========================
         OUR SERVICES
         Six compact cards. Hover (or tap) a card to see what we can do.
         Only services that our skills and projects on this site support.
    ========================== -->
    <?php
    $services = array(
        array(
            'icon'  => 'fa-globe',
            'title' => 'Website Development',
            'desc'  => 'Responsive, clean websites and WordPress themes for people and organizations.',
            'more'  => array( 'Responsive layouts', 'Custom WordPress themes', 'Light / dark mode and animations' ),
            'seen'  => 'This portfolio website',
        ),
        array(
            'icon'  => 'fa-laptop-code',
            'title' => 'Web App Development',
            'desc'  => 'Data-driven web systems with forms, accounts, and dashboards.',
            'more'  => array( 'Logins and user accounts', 'Forms and records', 'PHP, JavaScript, React basics' ),
            'seen'  => 'TEMU system',
        ),
        array(
            'icon'  => 'fa-database',
            'title' => 'Database Management',
            'desc'  => 'Organized, reliable data storage for the systems we build.',
            'more'  => array( 'Tables and relationships', 'SQL queries and reports', 'Excel and Google Sheets' ),
            'seen'  => 'TEMU capstone',
        ),
        array(
            'icon'  => 'fa-microchip',
            'title' => 'IoT and Arduino',
            'desc'  => 'Sensor-based devices that monitor, alert, and act automatically.',
            'more'  => array( 'ESP32 and Arduino circuits', 'Sensors, LCD, buzzer, relay', 'Alerts and automation' ),
            'seen'  => 'PechayGuard',
        ),
        array(
            'icon'  => 'fa-screwdriver-wrench',
            'title' => 'Hardware and Device Support',
            'desc'  => 'Hands-on help with computers and smartphones when something goes wrong.',
            'more'  => array( 'Hardware troubleshooting', 'Component identification', 'Smartphone setup and fixes' ),
            'seen'  => 'Our group skills',
        ),
        array(
            'icon'  => 'fa-cloud-arrow-up',
            'title' => 'Cloud Deployment (Basics)',
            'desc'  => 'Putting projects online and keeping the code safe and organized.',
            'more'  => array( 'Git and GitHub', 'Hosting and auto-deploy', 'AWS, Azure, GCP basics' ),
            'seen'  => 'This website',
        ),
    );
    ?>
    <section class="content-section services-section" id="services" aria-labelledby="services-title">

        <span class="sv-bridge" aria-hidden="true"></span>

        <span class="section-label">WHAT WE DO</span>

        <h2 id="services-title">Our <span class="services-accent">Services</span></h2>

        <p class="section-intro">
            Based on the projects and skills shown on this site, here is what
            our team can help build and fix. Hover or tap a card to learn more.
        </p>

        <ul class="sv-list" data-sv-list>
            <?php foreach ( $services as $service ) : ?>
                <li class="sv-item">
                    <button type="button" class="sv-card" aria-expanded="false">
                        <span class="sv-front">
                            <span class="sv-icon" aria-hidden="true"><i class="fas <?php echo esc_attr( $service['icon'] ); ?>"></i></span>
                            <span class="sv-title"><?php echo esc_html( $service['title'] ); ?></span>
                            <span class="sv-desc"><?php echo esc_html( $service['desc'] ); ?></span>
                            <span class="sv-hint" aria-hidden="true"><span class="sv-hint-a">Learn more</span><span class="sv-hint-b">Close</span><i class="fas fa-chevron-down"></i></span>
                        </span>

                        <span class="sv-more">
                            <span class="sv-more-title"><?php echo esc_html( $service['title'] ); ?></span>
                            <span class="sv-more-label">What we can do</span>
                            <?php foreach ( $service['more'] as $point ) : ?>
                                <span class="sv-point"><?php echo esc_html( $point ); ?></span>
                            <?php endforeach; ?>
                            <span class="sv-seen">Seen in: <?php echo esc_html( $service['seen'] ); ?></span>
                        </span>
                    </button>
                </li>
            <?php endforeach; ?>
        </ul>

        <p class="sv-swipe" aria-hidden="true">Swipe to see more <i class="fas fa-arrow-right"></i></p>

        <script>
        (function () {
            "use strict";

            var list = document.querySelector("[data-sv-list]");

            if (!list) {
                return;
            }

            var cards = Array.prototype.slice.call(list.querySelectorAll(".sv-card"));
            var items = Array.prototype.slice.call(list.querySelectorAll(".sv-item"));
            var reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

            function closeAll() {
                cards.forEach(function (card) {
                    card.classList.remove("is-open");
                    card.setAttribute("aria-expanded", "false");
                });
            }

            // Tap / click / Enter: open this card (only one at a time). Tap again to close.
            list.addEventListener("click", function (event) {
                var card = event.target.closest(".sv-card");

                if (!card) {
                    return;
                }

                var wasOpen = card.classList.contains("is-open");
                closeAll();

                if (!wasOpen) {
                    card.classList.add("is-open");
                    card.setAttribute("aria-expanded", "true");
                }
            });

            document.addEventListener("click", function (event) {
                if (!list.contains(event.target)) {
                    closeAll();
                }
            });

            document.addEventListener("keydown", function (event) {
                if (event.key === "Escape") {
                    closeAll();
                }
            });

            // A soft glow follows the mouse around the card (mouse only, never touch).
            list.addEventListener("pointermove", function (event) {
                if (event.pointerType === "touch" || reduce) {
                    return;
                }

                var card = event.target.closest(".sv-card");

                if (!card) {
                    return;
                }

                var box = card.getBoundingClientRect();
                card.style.setProperty("--mx", (event.clientX - box.left) + "px");
                card.style.setProperty("--my", (event.clientY - box.top) + "px");
            }, { passive: true });

            // Cards glide in one after another when the section scrolls into view.
            if (reduce || !("IntersectionObserver" in window)) {
                return;
            }

            list.classList.add("tt-sv-ready");

            items.forEach(function (item, index) {
                item.style.setProperty("--sv-delay", (index * 0.08).toFixed(2) + "s");
            });

            var seen = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("is-in");
                        seen.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.15 });

            items.forEach(function (item) {
                seen.observe(item);
            });
        })();
        </script>

    </section>


    <!-- =========================
         CONTACT SECTION
    ========================== -->
    <section class="content-section contact-section" id="contact">

    <div class="contact-panel">

        <!-- LEFT: intro, contact details, Meet the team -->
        <div class="contact-panel-intro">
            <span class="section-label">GET IN TOUCH</span>
            <h2>Let's work<br>together.</h2>
            <p class="contact-panel-copy">
                Have a project, question, or idea? We'd love to hear from you.
                Send our team a message and let's start a conversation.
            </p>

            <ul class="contact-info-list contact-icon-links" aria-label="Contact and social links">
                <li>
                    <a href="https://mail.google.com/mail/?view=cm&amp;fs=1&amp;to=<?php echo rawurlencode( $team_email ); ?>" target="_blank" rel="noopener noreferrer"
                       aria-label="Email Tech Titans" title="Email us">
                        <i class="fas fa-envelope" aria-hidden="true"></i>
                    </a>
                </li>
                <li>
                    <a href="<?php echo esc_url( techtitans_tel( $team_phone ) ); ?>"
                       aria-label="Call Tech Titans" title="Call us">
                        <i class="fas fa-phone" aria-hidden="true"></i>
                    </a>
                </li>
                <li>
                    <a href="https://www.linkedin.com/in/techtitans-undefined-4862a0450/"
                       target="_blank" rel="noopener noreferrer"
                       aria-label="Tech Titans on LinkedIn" title="LinkedIn">
                        <i class="fab fa-linkedin-in" aria-hidden="true"></i>
                    </a>
                </li>
                <li>
                    <a href="https://github.com/Kaizoookak"
                       target="_blank" rel="noopener noreferrer"
                       aria-label="Tech Titans on GitHub" title="GitHub">
                        <i class="fab fa-github" aria-hidden="true"></i>
                    </a>
                </li>
            </ul>

            <div class="contact-team-card">
                <h3>Meet the team</h3>
                <ul class="contact-team-list">
                    <?php foreach ( $members as $contact_index => $member ) : ?>
                        <li class="contact-team-row">
                            <button type="button" class="contact-team-open"
                                    data-profile-index="<?php echo esc_attr( $contact_index ); ?>"
                                    aria-haspopup="dialog"
                                    aria-label="View full profile of <?php echo esc_attr( $member['name'] ); ?>, <?php echo esc_attr( $member['role'] ); ?>">
                                <img class="contact-team-photo"
                                     src="<?php echo esc_url( $images . $member['photo'] ); ?>"
                                     alt="" loading="lazy">
                                <span class="contact-team-name">
                                    <strong><?php echo esc_html( $member['name'] ); ?></strong>
                                    <small><?php echo esc_html( $member['role'] ); ?></small>
                                </span>
                            </button>
                            <span class="contact-team-actions">
                                <a href="https://mail.google.com/mail/?view=cm&amp;fs=1&amp;to=<?php echo rawurlencode( $member['email'] ); ?>" target="_blank" rel="noopener noreferrer"
                                   aria-label="Email <?php echo esc_attr( $member['name'] ); ?>" title="Email">
                                    <i class="fas fa-envelope" aria-hidden="true"></i>
                                </a>
                                <a href="<?php echo esc_url( techtitans_tel( $member['phone'] ) ); ?>"
                                   aria-label="Call <?php echo esc_attr( $member['name'] ); ?>" title="Call">
                                    <i class="fas fa-phone" aria-hidden="true"></i>
                                </a>
                                <a href="<?php echo esc_url( $member['facebook'] ); ?>"
                                   target="_blank" rel="noopener noreferrer"
                                   aria-label="<?php echo esc_attr( $member['name'] ); ?> on Facebook" title="Facebook">
                                    <i class="fab fa-facebook-f" aria-hidden="true"></i>
                                </a>
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <!-- RIGHT: contact form (same working email handler and security fields) -->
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

</section>

</main>

<?php get_footer(); ?>