
<?php
/**
 * Projects Archive Template - Tech Titans
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<main class="project-archive">

    <!-- Archive Hero -->
    <header class="project-archive-hero">

        <div class="project-archive-hero-inner">

            <span class="section-label">OUR WORK</span>

            <h1>Projects &amp; Case Studies</h1>

            <p>
                Explore the systems, experiments, and digital solutions
                our team is developing. Discover each project's goals,
                process, features, and technologies.
            </p>

        </div>

    </header>


    <!-- Projects -->
    <section class="project-archive-section">

        <?php if ( have_posts() ) : ?>

            <div class="project-archive-grid">

                <?php while ( have_posts() ) : the_post();

                    $project_id = get_the_ID();

                    $status = get_post_meta(
                        $project_id,
                        '_techtitans_project_status',
                        true
                    );

                    $category = get_post_meta(
                        $project_id,
                        '_techtitans_project_category',
                        true
                    );

                    $technologies = get_post_meta(
                        $project_id,
                        '_techtitans_project_technologies',
                        true
                    );

                    $technology_list = array_filter(
                        array_map(
                            'trim',
                            explode( ',', (string) $technologies )
                        )
                    );

                    $description = get_the_excerpt();

                    if ( empty( $description ) ) {
                        $description = wp_trim_words(
                            wp_strip_all_tags(
                                strip_shortcodes( get_the_content() )
                            ),
                            25,
                            '...'
                        );
                    }
                ?>

                    <article class="project-archive-card">

                        <!-- Project Image -->
                        <a
                            class="project-card-image"
                            href="<?php the_permalink(); ?>"
                            aria-label="<?php echo esc_attr( 'View ' . get_the_title() ); ?>"
                        >

                            <?php if ( has_post_thumbnail() ) : ?>

                                <?php
                                the_post_thumbnail(
                                    'medium_large',
                                    array(
                                        'loading' => 'lazy',
                                        'alt' => esc_attr( get_the_title() ),
                                    )
                                );
                                ?>

                            <?php else : ?>

                                <div class="project-placeholder">
                                    <span>TECH TITANS</span>
                                </div>

                            <?php endif; ?>

                        </a>


                        <!-- Card Content -->
                        <div class="project-archive-card-body">

                            <div class="project-card-labels">

                                <?php if ( $status ) : ?>

                                    <span class="project-status project-status-progress">
                                        <?php echo esc_html( $status ); ?>
                                    </span>

                                <?php endif; ?>

                                <?php if ( $category ) : ?>

                                    <span class="project-category">
                                        <?php echo esc_html( $category ); ?>
                                    </span>

                                <?php endif; ?>

                            </div>


                            <h2>
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </h2>


                            <?php if ( $description ) : ?>

                                <p class="project-card-description">
                                    <?php echo esc_html( $description ); ?>
                                </p>

                            <?php endif; ?>


                            <!-- Technologies -->
                            <?php if ( $technology_list ) : ?>

                                <div class="tech-tags">

                                    <?php foreach ( array_slice( $technology_list, 0, 5 ) as $technology ) : ?>

                                        <span>
                                            <?php echo esc_html( $technology ); ?>
                                        </span>

                                    <?php endforeach; ?>

                                    <?php if ( count( $technology_list ) > 5 ) : ?>

                                        <span>
                                            +<?php echo esc_html( count( $technology_list ) - 5 ); ?> more
                                        </span>

                                    <?php endif; ?>

                                </div>

                            <?php endif; ?>


                            <!-- Read More -->
                            <a
                                class="project-link"
                                href="<?php the_permalink(); ?>"
                            >
                                Read More
                                <i class="fas fa-arrow-right" aria-hidden="true"></i>
                            </a>

                        </div>

                    </article>

                <?php endwhile; ?>

            </div>


            <!-- Pagination -->
            <nav class="project-pagination" aria-label="Projects pagination">

                <?php
                the_posts_pagination(
                    array(
                        'mid_size'  => 2,
                        'prev_text' => '&larr; Previous',
                        'next_text' => 'Next &rarr;',
                    )
                );
                ?>

            </nav>


        <?php else : ?>

            <!-- Empty State -->
            <div class="project-empty-state">

                <h2>No Project Articles Yet</h2>

                <p>
                    Our projects will appear here as soon as
                    published project articles become available.
                </p>

                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                    Return Home
                </a>

            </div>

        <?php endif; ?>

    </section>

</main>

<?php get_footer(); ?>
