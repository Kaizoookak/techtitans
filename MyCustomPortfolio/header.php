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
        </nav>

        <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" class="connect-btn">
            <i class="fas fa-paper-plane" aria-hidden="true"></i> Let's Connect
        </a>

    </div>

</header>