<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main-content">Skip to main content</a>

<header class="site-header" id="site-header">

    <a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
        <i class="fas fa-laptop-code" aria-hidden="true"></i>
        Tech <span>Titans</span>
    </a>

    <button class="nav-toggle" type="button"
            aria-expanded="false"
            aria-controls="primary-nav"
            aria-label="Open menu">
        <span class="nav-toggle-bars" aria-hidden="true"></span>
    </button>

    <div class="nav-panel" id="primary-nav">

        <nav class="nav-menu" aria-label="Main navigation">
            <a href="<?php echo esc_url( home_url( '/#home' ) ); ?>"><i class="fas fa-home" aria-hidden="true"></i> Home</a>
            <a href="<?php echo esc_url( home_url( '/#about' ) ); ?>"><i class="fas fa-user" aria-hidden="true"></i> About</a>
            <a href="<?php echo esc_url( home_url( '/#team' ) ); ?>"><i class="fas fa-users" aria-hidden="true"></i> Team</a>
            <a href="<?php echo esc_url( home_url( '/#skills' ) ); ?>"><i class="fas fa-chart-bar" aria-hidden="true"></i> Our Skills</a>
            <a href="<?php echo esc_url( home_url( '/#projects' ) ); ?>"><i class="fas fa-code" aria-hidden="true"></i> Projects</a>
            <a href="<?php echo esc_url( home_url( '/#process' ) ); ?>"><i class="fas fa-diagram-project" aria-hidden="true"></i> Process</a>
        </nav>

        <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" class="connect-btn">
            <i class="fas fa-paper-plane" aria-hidden="true"></i> Let's Connect
        </a>

    </div>

    <!-- Light / Dark mode. js/header-effects.js switches it and remembers the choice. -->
    <button class="theme-toggle" type="button" aria-pressed="false" aria-label="Switch to dark mode" title="Switch to dark mode">
        <svg class="theme-icon theme-icon-moon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z"/></svg>
        <svg class="theme-icon theme-icon-sun" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="4.2" fill="currentColor"/><g stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 2.5v2.4M12 19.1v2.4M2.5 12h2.4M19.1 12h2.4M5.3 5.3 7 7M17 17l1.7 1.7M18.7 5.3 17 7M7 17l-1.7 1.7"/></g></svg>
    </button>

</header>