<?php

/**
 * Tech Titans Projects content type.
 * Projects are managed from WordPress Admin > Projects.
 */
function techtitans_register_project_post_type() {
    $labels = array(
        'name'               => 'Projects',
        'singular_name'      => 'Project',
        'menu_name'          => 'Projects',
        'add_new'            => 'Add New Project',
        'add_new_item'       => 'Add New Project',
        'edit_item'          => 'Edit Project',
        'new_item'           => 'New Project',
        'view_item'          => 'View Project',
        'search_items'       => 'Search Projects',
        'not_found'          => 'No projects found',
        'not_found_in_trash' => 'No projects found in Trash',
    );

    register_post_type( 'project', array(
        'labels'             => $labels,
        'public'             => true,
        'show_in_rest'       => true,
        'menu_icon'          => 'dashicons-portfolio',
        'has_archive'        => true,
        'rewrite'            => array( 'slug' => 'projects', 'with_front' => false ),
        'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ),
        'taxonomies'         => array( 'category' ),
    ) );
}
add_action( 'init', 'techtitans_register_project_post_type' );

/**
 * Add project details fields to the Project editor.
 */
function techtitans_add_project_meta_box() {
    add_meta_box(
        'techtitans_project_details',
        'Project Details',
        'techtitans_render_project_meta_box',
        'project',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'techtitans_add_project_meta_box' );

function techtitans_render_project_meta_box( $post ) {
    wp_nonce_field( 'techtitans_save_project_details', 'techtitans_project_details_nonce' );

    $status       = get_post_meta( $post->ID, '_techtitans_project_status', true );
    $category     = get_post_meta( $post->ID, '_techtitans_project_category', true );
    $technologies = get_post_meta( $post->ID, '_techtitans_project_technologies', true );
    $external_url = get_post_meta( $post->ID, '_techtitans_project_external_url', true );
    ?>
    <p>
        <label for="techtitans_project_status"><strong>Project status</strong></label><br>
        <select id="techtitans_project_status" name="techtitans_project_status" style="min-width:260px;">
            <option value="">Select a status</option>
            <?php
            $statuses = array( 'Proposed', 'Planning', 'Ongoing Development', 'In Development', 'Completed', 'Published' );
            foreach ( $statuses as $option ) :
                ?>
                <option value="<?php echo esc_attr( $option ); ?>" <?php selected( $status, $option ); ?>>
                    <?php echo esc_html( $option ); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </p>
    <p>
        <label for="techtitans_project_category"><strong>Project category</strong></label><br>
        <input type="text" id="techtitans_project_category" name="techtitans_project_category"
               value="<?php echo esc_attr( $category ); ?>" class="widefat"
               placeholder="e.g. Web Development, IoT, Capstone Project">
    </p>
    <p>
        <label for="techtitans_project_technologies"><strong>Technologies (comma-separated)</strong></label><br>
        <input type="text" id="techtitans_project_technologies" name="techtitans_project_technologies"
               value="<?php echo esc_attr( $technologies ); ?>" class="widefat"
               placeholder="e.g. WordPress, PHP, MySQL, JavaScript">
    </p>
    <p>
        <label for="techtitans_project_external_url"><strong>External project link (optional)</strong></label><br>
        <input type="url" id="techtitans_project_external_url" name="techtitans_project_external_url"
               value="<?php echo esc_attr( $external_url ); ?>" class="widefat"
               placeholder="https://example.com">
        <span class="description">Use this for a live demo or repository. The project article remains the main Read More destination.</span>
    </p>
    <?php
}

function techtitans_save_project_details( $post_id ) {
    if (
        ! isset( $_POST['techtitans_project_details_nonce'] ) ||
        ! wp_verify_nonce(
            sanitize_text_field( wp_unslash( $_POST['techtitans_project_details_nonce'] ) ),
            'techtitans_save_project_details'
        )
    ) {
        return;
    }

    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    $text_fields = array(
        'techtitans_project_status'       => '_techtitans_project_status',
        'techtitans_project_category'     => '_techtitans_project_category',
        'techtitans_project_technologies' => '_techtitans_project_technologies',
    );

    foreach ( $text_fields as $field => $meta_key ) {
        if ( isset( $_POST[ $field ] ) ) {
            update_post_meta(
                $post_id,
                $meta_key,
                sanitize_text_field( wp_unslash( $_POST[ $field ] ) )
            );
        }
    }

    if ( isset( $_POST['techtitans_project_external_url'] ) ) {
        $url = esc_url_raw( wp_unslash( $_POST['techtitans_project_external_url'] ) );
        if ( $url ) {
            update_post_meta( $post_id, '_techtitans_project_external_url', $url );
        } else {
            delete_post_meta( $post_id, '_techtitans_project_external_url' );
        }
    }
}
add_action( 'save_post_project', 'techtitans_save_project_details' );

/**
 * Load the project article interactions only on project pages.
 */
function techtitans_project_article_assets() {
    if ( is_singular( 'project' ) || is_post_type_archive( 'project' ) ) {
        $script_path = get_template_directory() . '/js/project-articles.js';
        if ( file_exists( $script_path ) ) {
            wp_enqueue_script(
                'techtitans-project-articles',
                get_template_directory_uri() . '/js/project-articles.js',
                array(),
                filemtime( $script_path ),
                true
            );
        }
    }
}
add_action( 'wp_enqueue_scripts', 'techtitans_project_article_assets', 20 );

/**
 * Flush project archive rewrite rules when the theme is activated.
 */
function techtitans_project_theme_activation() {
    techtitans_register_project_post_type();
    flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'techtitans_project_theme_activation' );
