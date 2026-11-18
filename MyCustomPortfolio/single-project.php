<?php
/**
 * Single Project template — Tech Titans.
 */
get_header();

while ( have_posts() ) :
    the_post();
    $project_status = get_post_meta( get_the_ID(), '_techtitans_project_status', true );
    $project_category = get_post_meta( get_the_ID(), '_techtitans_project_category', true );
    $project_technologies = get_post_meta( get_the_ID(), '_techtitans_project_technologies', true );
    $project_external_url = get_post_meta( get_the_ID(), '_techtitans_project_external_url', true );
    $technology_list = array_filter( array_map( 'trim', explode( ',', (string) $project_technologies ) ) );
    ?>
    <main class="project-article">
        <div class="project-reading-progress" aria-hidden="true"></div>

        <header class="project-article-hero">
            <div class="project-article-hero-inner">
                <div class="project-breadcrumb">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
                    <span aria-hidden="true"> / </span>
                    <a href="<?php echo esc_url( get_post_type_archive_link( 'project' ) ); ?>">Projects</a>
                    <span aria-hidden="true"> / </span>
                    <span><?php the_title(); ?></span>
                </div>

                <?php if ( $project_category ) : ?>
                    <span class="project-status project-status-active"><?php echo esc_html( $project_category ); ?></span>
                <?php endif; ?>

                <h1><?php the_title(); ?></h1>

                <?php if ( has_excerpt() ) : ?>
                    <p class="project-article-excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
                <?php endif; ?>

                <div class="project-article-meta">
                    <?php if ( $project_status ) : ?><span><?php echo esc_html( $project_status ); ?></span><?php endif; ?>
                    <span>Updated <?php echo esc_html( get_the_modified_date() ); ?></span>
                    <?php if ( $technology_list ) : ?><span><?php echo esc_html( count( $technology_list ) ); ?> technologies listed</span><?php endif; ?>
                </div>
            </div>
        </header>

        <?php if ( has_post_thumbnail() ) : ?>
            <div class="project-article-featured-image" style="width:min(1050px,88%);margin:38px auto 0;">
                <?php the_post_thumbnail( 'large', array( 'style' => 'display:block;width:100%;max-height:520px;object-fit:cover;border-radius:22px;' ) ); ?>
            </div>
        <?php endif; ?>

        <div class="project-article-layout">
            <aside class="project-article-sidebar" aria-label="Article navigation">
                <h2>On this page</h2>
                <nav><ol class="project-toc" id="project-toc">
                    <li><a href="#project-overview">Project overview</a></li>
                </ol></nav>
                <?php if ( $technology_list ) : ?>
                    <h2 style="margin-top:24px;">Technologies</h2>
                    <div class="tech-tags">
                        <?php foreach ( $technology_list as $technology ) : ?>
                            <span><?php echo esc_html( $technology ); ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </aside>

            <article class="project-article-content" id="project-article-content">
                <h2 id="project-overview">Project Overview</h2>
                <?php the_content(); ?>

                <a class="project-article-back" href="<?php echo esc_url( get_post_type_archive_link( 'project' ) ); ?>">
                    <i class="fas fa-arrow-left" aria-hidden="true"></i> Back to all projects
                </a>
                <?php if ( $project_external_url ) : ?>
                    <a class="project-article-external" href="<?php echo esc_url( $project_external_url ); ?>" target="_blank" rel="noopener noreferrer">
                        Open related link <i class="fas fa-arrow-up-right-from-square" aria-hidden="true"></i>
                    </a>
                <?php endif; ?>
            </article>
        </div>

        <?php
        $related = new WP_Query( array(
            'post_type'      => 'project',
            'post_status'    => 'publish',
            'posts_per_page' => 3,
            'post__not_in'   => array( get_the_ID() ),
            'orderby'        => 'date',
            'order'          => 'DESC',
        ) );
        if ( $related->have_posts() ) :
            ?>
            <section class="project-related">
                <div class="project-related-inner">
                    <h2>More projects</h2>
                    <div class="project-archive-grid" style="width:100%;padding:0;">
                        <?php while ( $related->have_posts() ) : $related->the_post(); ?>
                            <article class="project-archive-card">
                                <a href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( 'Read more about ' . get_the_title() ); ?>">
                                    <?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'medium_large' ); else : ?>
                                        <div style="height:100%;min-height:205px;background:linear-gradient(135deg,#07172f,#0866df);"></div>
                                    <?php endif; ?>
                                </a>
                                <div class="project-archive-card-body">
                                    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                                    <p><?php echo esc_html( get_the_excerpt() ); ?></p>
                                    <a class="project-link" href="<?php the_permalink(); ?>">Read More <i class="fas fa-arrow-right"></i></a>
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

    <div class="project-lightbox" id="project-lightbox" role="dialog" aria-modal="true" aria-label="Image preview">
        <button class="project-lightbox-close" type="button" aria-label="Close image preview">&times;</button>
        <img src="" alt="">
    </div>
    <?php
endwhile;

get_footer();
