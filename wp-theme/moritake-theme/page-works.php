<?php
// ===========================================
// WORKS PAGE
// ===========================================
// WordPress uses this automatically when the page slug is "works".
// So create a page in WordPress with the slug "works" and this template kicks in.
?>
<?php get_header(); ?>

        <section class="works">
            <div class="inner">
                <span class="works__label">作品一覧</span>
                    <h2 class="works__title">
                    WORKS
                    </h2>
                    <div class="grid-container">
                        <div class="grid-item">
                            <a href="<?php echo home_url('/works/takaoworkation/'); ?>"><img src="<?php echo get_template_directory_uri(); ?>/lib/img/works__1.jpg" alt=""></a>
                        </div>
                        <div class="grid-item tall">
                            <a href="<?php echo home_url('/works/ecodonuts/'); ?>"><img src="<?php echo get_template_directory_uri(); ?>/lib/img/works__2.jpg" alt=""></a>
                        </div>
                        <div class="grid-item tall">
                            <a href="<?php echo home_url('/works/crushingit/'); ?>"><img src="<?php echo get_template_directory_uri(); ?>/lib/img/works__3.jpg" alt=""></a>
                        </div>
                        <div class="grid-item">
                            <a href="<?php echo home_url('/works/vegibox/'); ?>"><img src="<?php echo get_template_directory_uri(); ?>/lib/img/works__4.jpg" alt=""></a>
                        </div>
                        <div class="grid-item wide tall">
                            <a href="<?php echo home_url('/works/scoopadoo/'); ?>"><img src="<?php echo get_template_directory_uri(); ?>/lib/img/works__5.jpg" alt=""></a>
                        </div>
                        <div class="grid-item">
                            <a href="<?php echo home_url('/works/humannature/'); ?>"><img src="<?php echo get_template_directory_uri(); ?>/lib/img/works__6.jpg" alt=""></a>
                        </div>
                        <div class="grid-item">
                            <a href="<?php echo home_url('/works/unlockyourcreativity/'); ?>"><img src="<?php echo get_template_directory_uri(); ?>/lib/img/works__7.jpg" alt=""></a>
                        </div>
                    </div>
            </div>
        </section>

<?php get_footer(); ?>
