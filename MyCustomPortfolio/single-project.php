
<?php
/**
 * Single Project Template - Tech Titans
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

while ( have_posts() ) :
    the_post();

    $project_id = get_the_ID();

    $project_status = get_post_meta(
        $project_id,
        '_techtitans_project_status',
        true
    );

    $project_category = get_post_meta(
        $project_id,
        '_techtitans_project_category',
        true
    );

    $project_technologies = get_post_meta(
        $project_id,
        '_techtitans_project_technologies',
        true
    );

    $project_external_url = get_post_meta(
        $project_id,
        '_techtitans_project_external_url',
        true
    );

    $technology_list = array_filter(
        array_map(
            'trim',
            explode( ',', (string) $project_technologies )
        )
    );
?>

<main class="project-article">

    <header class="project-article-hero">

        <div class="project-article-hero-inner">

            <div class="project-breadcrumb">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
                /
                <a href="<?php echo esc_url( get_post_type_archive_link( 'project' ) ); ?>">Projects</a>
                /
                <span><?php the_title(); ?></span>
            </div>

            <?php if ( $project_category ) : ?>
                <span class="project-status project-status-active">
                    <?php echo esc_html( $project_category ); ?>
                </span>
            <?php endif; ?>

            <h1><?php the_title(); ?></h1>

            <?php if ( has_excerpt() ) : ?>
                <p class="project-article-excerpt">
                    <?php echo esc_html( get_the_excerpt() ); ?>
                </p>
            <?php endif; ?>

            <div class="project-article-meta">

                <?php if ( $project_status ) : ?>
                    <span><?php echo esc_html( $project_status ); ?></span>
                <?php endif; ?>

                <span>
                    Updated <?php echo esc_html( get_the_modified_date() ); ?>
                </span>

                <?php if ( $technology_list ) : ?>
                    <span>
                        <?php echo esc_html( count( $technology_list ) ); ?>
                        Technologies
                    </span>
                <?php endif; ?>

            </div>

        </div>

    </header>


    <?php if ( has_post_thumbnail() ) : ?>

        <div class="project-article-featured-image">
            <?php the_post_thumbnail( 'large' ); ?>
        </div>

    <?php endif; ?>


    <div class="project-article-layout">

        <aside class="project-article-sidebar">

            <h2>On This Page</h2>

            <nav>
                <ol class="project-toc" id="project-toc">
                    <li>
                        <a href="#project-overview">Project Overview</a>
                    </li>
                </ol>
            </nav>

            <?php if ( $technology_list ) : ?>

                <h2>Technologies</h2>

                <div class="tech-tags">

                    <?php foreach ( $technology_list as $technology ) : ?>

                        <span>
                            <?php echo esc_html( $technology ); ?>
                        </span>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </aside>


        <article
            class="project-article-content"
            id="project-article-content"
        >

            <h2 id="project-overview">Project Overview</h2>

            <div class="project-content-body">
                <?php the_content(); ?>
            </div>


            <?php if ( $project_external_url ) : ?>

                <a
                    class="project-article-external"
                    href="<?php echo esc_url( $project_external_url ); ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    Visit Project
                    <i class="fas fa-arrow-up-right-from-square"></i>
                </a>

            <?php endif; ?>


            <a
                class="project-article-back"
                href="<?php echo esc_url( get_post_type_archive_link( 'project' ) ); ?>"
            >
                <i class="fas fa-arrow-left"></i>
                Back to All Projects
            </a>

        </article>

    </div>


    <?php

    $related = new WP_Query( array(
        'post_type'      => 'project',
        'post_status'    => 'publish',
        'posts_per_page' => 3,
        'post__not_in'   => array( $project_id ),
        'orderby'        => 'date',
        'order'          => 'DESC',
    ) );

    if ( $related->have_posts() ) :
    ?>

        <section class="project-related">

            <div class="project-related-inner">

                <h2>More Projects</h2>

                <div class="project-archive-grid">

                    <?php while ( $related->have_posts() ) : $related->the_post(); ?>

                        <article class="project-archive-card">

                            <a href="<?php the_permalink(); ?>">

                                <?php if ( has_post_thumbnail() ) : ?>

                                    <?php the_post_thumbnail( 'medium_large' ); ?>

                                <?php else : ?>

                                    <div class="project-placeholder"></div>

                                <?php endif; ?>

                            </a>

                            <div class="project-archive-card-body">

                                <h2>
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_title(); ?>
                                    </a>
                                </h2>

                                <p>
                                    <?php echo esc_html( get_the_excerpt() ); ?>
                                </p>

                                <a
                                    class="project-link"
                                    href="<?php the_permalink(); ?>"
                                >
                                    Read More
                                    <i class="fas fa-arrow-right"></i>
                                </a>

                            </div>

                        </article>

                    <?php endwhile; ?>

                </div>

            </div>

        </section>

    <?php
    endif;

    wp_reset_postdata();
    ?>

</main>

<?php
endwhile;

get_footer();
