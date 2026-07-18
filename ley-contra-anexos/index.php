<?php
/**
 * Plantilla principal.
 *
 * @package LeyContraAnexos
 */

get_header();
?>
<main id="contenido" class="site-main">
    <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>
            <article <?php post_class('content-card'); ?>>
                <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                <div class="entry-summary"><?php the_excerpt(); ?></div>
            </article>
        <?php endwhile; ?>
        <?php the_posts_pagination(); ?>
    <?php else : ?>
        <section class="content-card">
            <h2><?php esc_html_e('Contenido próximamente', 'ley-contra-anexos'); ?></h2>
            <p><?php esc_html_e('La iniciativa se está preparando para publicarse.', 'ley-contra-anexos'); ?></p>
        </section>
    <?php endif; ?>
</main>
<?php
get_footer();
