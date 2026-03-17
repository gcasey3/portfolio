<?php
// ===========================================
// BLOG LISTING PAGE
// ===========================================
// WordPress uses this automatically when the page slug is "blog".
// For now this is static HTML (same as your current site).
// Later you can replace this with a WordPress loop to show real blog posts.
?>
<?php get_header(); ?>

        <section class="blog">
            <div class="inner">
                    <h2 class="blog__title"> BLOG</h2>
                    <div class="blog__wrapper">
                        <div class="blog__item">
                            <a href="#"><img src="<?php echo get_template_directory_uri(); ?>/lib/img/blog1.jpg" alt=""></a>
                            <span class="tag tag-blog">Life</span>
                            <span class="tag tag-blog">Book</span>
                            <h4>タイトル</h4>
                            <p>2025.05.24</p>
                        </div>
                        <div class="blog__item">
                            <a href="#"><img src="<?php echo get_template_directory_uri(); ?>/lib/img/blog2.jpg" alt=""></a>
                            <span class="tag tag-blog">Life</span>
                            <span class="tag tag-blog">Book</span>
                            <h4>タイトル</h4>
                            <p>2025.05.24</p>
                        </div>
                        <div class="blog__item">
                            <a href="#"><img src="<?php echo get_template_directory_uri(); ?>/lib/img/blog3.jpg" alt=""></a>
                                <span class="tag tag-blog">Life</span>
                                <span class="tag tag-blog">Book</span>
                                <h4>タイトル</h4>
                                <p>2025.05.24</p>
                        </div>
                    </div>
            </div>
        </section>

<?php get_footer(); ?>
