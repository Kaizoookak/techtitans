<?php
/**
 * Projects archive template — Tech Titans.
 */
get_header();
?>
<main class="project-archive">
    <header class="project-archive-hero">
        <span class="section-label">OUR WORK</span>
        <h1>Projects & Case Studies</h1>
        <p>Explore the systems, experiments, and digital solutions our team is working on. Open a project to learn about its goals, process, features, and technologies.</p>
    </header>

    <?php if ( have_posts() ) : ?>
        <div class="project-archive-grid">
            <?php while ( have_posts() ) : the_post();
                $status = get_post_meta( get_the_ID(), '_techtitans_project_status', true );
                $category = get_post_meta( get_the_ID(), '_techtitans_project_category', true );
                $technologies = get_post_meta( get_the_ID(), '_techtitans_project_technologies', true );
                $technology_list = array_filter( array_map( 'trim', explode( ',', (string) $technologies ) ) );
                ?>
                <article class="project-archive-card">
                    <a href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( 'Read more about ' . get_the_title() ); ?>">
                        <?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'medium_large' ); else : ?>
                            <div style="height:100%;min-height:205px;background:linear-gradient(135deg,#07172f,#0866df);"></div>
                        <?php endif; ?>
                    </a>
                    <div class="project-archive-card-body">
                        <?php if ( $status ) : ?><span class="project-status project-status-progress"><?php echo esc_html( $status ); ?></span><?php endif; ?>
                        <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                        <?php if ( has_excerpt() ) : ?><p><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
                        <?php if ( $category ) : ?><p style="margin-bottom:12px;"><strong><?php echo esc_html( $category ); ?></strong></p><?php endif; ?>
                        <?php if ( $technology_list ) : ?>
                            <div class="tech-tags">
                                <?php foreach ( array_slice( $technology_list, 0, 5 ) as $technology ) : ?><span><?php echo esc_html( $technology ); ?></span><?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        <a class="project-link" href="<?php the_permalink(); ?>">Read More <i class="fas fa-arrow-right"></i></a>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>
        <div class="project-pagination" style="padding:0 7% 70px;text-align:center;">
            <?php the_posts_pagination(); ?>
        </div>
    <?php else : ?>
        <div class="project-empty-state">
            <h2>No project articles yet</h2>
            <p>Published project case studies will appear here. In WordPress Admin, open Projects and add your first project.</p>
        </div>
    <?php endif; ?>
</main>
<?php get_footer(); ?>
