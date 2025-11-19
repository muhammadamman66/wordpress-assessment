<?php
/*
Template Name: Projects Page
Description: A custom page template to display latest projects with featured images and type tabs.
*/

get_header(); ?>

<div class="projects-container">
    <div class="tabs-nav">
        <ul class="project-tabs">
            <li <?php if (!isset($_GET['type'])) echo 'class="active"'; ?>>
                <a href="<?php echo esc_url(remove_query_arg('type')); ?>">All Projects</a>
            </li>
            <?php
            $project_types = get_terms(array(
                'taxonomy'   => 'project_type',
                'hide_empty' => true,
            ));
            if (!empty($project_types) && !is_wp_error($project_types)) :
                foreach ($project_types as $type) : ?>
                    <li <?php if (isset($_GET['type']) && $_GET['type'] === $type->slug) echo 'class="active"'; ?>>
                        <a href="<?php echo esc_url(add_query_arg('type', $type->slug)); ?>"><?php echo esc_html($type->name); ?></a>
                    </li>
            <?php endforeach;
            endif; ?>
        </ul>
    </div>

    <div class="project-box">
        <?php
        $args = array(
            'post_type'      => 'project',
            'posts_per_page' => 3,
            'orderby'        => 'date',
            'order'          => 'DESC',
        );

        // Add tax_query for filtering by project type if selected
        if (isset($_GET['type']) && !empty($_GET['type'])) {
            $args['tax_query'] = array(
                array(
                    'taxonomy' => 'project_type',
                    'field'    => 'slug',
                    'terms'    => sanitize_text_field($_GET['type']),
                ),
            );
        }

        $projects_query = new WP_Query($args);

        if ($projects_query->have_posts()) :
            while ($projects_query->have_posts()) : $projects_query->the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <?php if (has_post_thumbnail()) : ?>
                        <figure class="project-thumbnail">
                            <?php the_post_thumbnail('medium'); ?>
                        </figure>
                    <?php endif; ?>
                    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    <div class="entry-excerpt"><?php the_excerpt(); ?></div>
                </article>
        <?php endwhile;
            wp_reset_postdata();
        else :
            echo '<p>No projects found for this type.</p>';
        endif;
        ?>
    </div>
</div>

<?php get_footer(); ?>