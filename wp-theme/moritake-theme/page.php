<?php
// ===========================================
// DEFAULT PAGE TEMPLATE
// ===========================================
// WordPress uses this for any page that doesn't have
// its own specific template file (like page-works.php).
?>
<?php get_header(); ?>

        <section>
            <div class="inner">
                <h2><?php the_title(); ?></h2>
                <?php the_content(); ?>
            </div>
        </section>

<?php get_footer(); ?>
