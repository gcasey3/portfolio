<?php
// ===========================================
// HOME PAGE
// ===========================================
// WordPress uses this file automatically for the home page
// when you set a "static front page" in Settings > Reading.
//
// get_header() = loads header.php
// get_footer() = loads footer.php
// get_template_directory_uri() = path to this theme folder (replaces "./lib/")
?>
<?php get_header(); ?>

        <section class="firstView">
            <div class="firstView__inner">
                <picture class="firstView__logo">
                <source srcset="<?php echo get_template_directory_uri(); ?>/lib/img/logo_sp2.png" media="(max-width: 400px)">
                <img src="<?php echo get_template_directory_uri(); ?>/lib/img/logo2.png" alt="Balance Run & Design">
                </picture>
                 <picture class="firstView__logoCatch">
                <source srcset="<?php echo get_template_directory_uri(); ?>/lib/img/logocatch_sp.png" media="(max-width: 400px)">
                <img src="<?php echo get_template_directory_uri(); ?>/lib/img/logo_catch.png" alt="Balance Run & Design">
                </picture>
            </div>
        </section>

        <section class="myDesign" id="first">
            <div class="inner">
                <span class="myDesign__label">My Design</span>
                <h2 class="myDesign__title">
                進みながら、整え、<br>形にする。
                </h2>
                <div class="slider-wrapper">
                    <ul class="slider">
                        <li class="slide"><img src="<?php echo get_template_directory_uri(); ?>/lib/img/bg--text.svg" alt="" /></li>
                        <li class="slide"><img src="<?php echo get_template_directory_uri(); ?>/lib/img/bg--text.svg" alt="" /></li>
                    </ul>
                </div>
                <div class="myDesign__content">
                    <div class="myDesign__images">
                        <img src="<?php echo get_template_directory_uri(); ?>/lib/img/md1.jpg" alt="">
                        <img src="<?php echo get_template_directory_uri(); ?>/lib/img/md2.jpg" alt="">
                        <img src="<?php echo get_template_directory_uri(); ?>/lib/img/md3.jpg" alt="">
                    </div>
                    <div class="myDesign__text">
                        <p>
                            私にとってランニングもデザインも、「目的に向かって一歩ずつ進むこと」です。速さだけでなく、バランスを取りながら小さな積み重ねを大切にしています。走る中で感じたリズムや集中力を、デザインにも丁寧に落とし込む。
                        </p>
                        <p>
                            デザインを通じて、自分らしいペースで、誰かの背中をそっと押せるような存在でありたいと思っています。
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="myWorks" id="second">
            <div class="inner">
                <div class="myWorks__Branding">
                    <h3>MY BRANDING</h3>
                    <a href="<?php echo home_url('/works/scoopadoo/'); ?>"><img src="<?php echo get_template_directory_uri(); ?>/lib/img/scoopadoo.jpg" alt=""></a>
                </div>
                <div class="myWorks__Web">
                        <h3>WEB DESIGN</h3>
                    <div class="myWorks__Web__item">
                        <a href="<?php echo home_url('/works/takaoworkation/'); ?>"><img src="<?php echo get_template_directory_uri(); ?>/lib/img/takaoworkation.jpg" alt=""></a>
                        <span class="tag tag-web">WEBサイト</span>
                        <h4>TAKAO WORKATION</h4>
                    </div>
                </div>
                <div class="myWorks__Graphic">
                 <h3>GRAPHIC</h3>
                <div class="myWorks__Graphic__items">
                    <div class="myWorks__Graphic__item">
                        <a href="<?php echo home_url('/works/scoopadoo/'); ?>"><img src="<?php echo get_template_directory_uri(); ?>/lib/img/scoopadoo0.jpg" alt=""></a>
                        <span class="tag">ブランディング</span>
                        <h4>SCOOPADOO</h4>
                    </div>
                    <div class="myWorks__Graphic__item">
                        <a href="<?php echo home_url('/works/ecodonuts/'); ?>"><img src="<?php echo get_template_directory_uri(); ?>/lib/img/ecodonuts.jpg" alt=""></a>
                        <span class="tag">チラシ</span>
                        <h4>ECO DONUTS</h4>
                    </div>
                    <div class="myWorks__Graphic__item">
                        <a href="<?php echo home_url('/works/gingerfizz/'); ?>"><img src="<?php echo get_template_directory_uri(); ?>/lib/img/gingerfizz.jpg" alt=""></a>
                        <span class="tag">ロゴ</span>
                        <h4>GINGERFIZZ</h4>
                    </div>
                </div>
                <a class="btn" href="<?php echo home_url('/works/'); ?>">View More</a>
            </div>
        </section>

        <section class="mySkills">
            <div class="inner">
                    <h3>
                        <span class="jp">お手伝いできること</span>
                        <span class="en">
                            <img src="<?php echo get_template_directory_uri(); ?>/lib/img/whaticando.svg" alt="What I can do">
                        </span>
                    </h3>
                <div class="mySkills__list">
                    <div class="mySkills__item">
                        <img src="<?php echo get_template_directory_uri(); ?>/lib/img/visualdesign.png" alt="">
                    </div>
                    <div class="mySkills__item">
                        <img src="<?php echo get_template_directory_uri(); ?>/lib/img/cmsmanagement.png" alt="">
                    </div>
                    <div class="mySkills__item">
                        <img src="<?php echo get_template_directory_uri(); ?>/lib/img/webdevelopment.png" alt="">
                    </div>
                </div>
            </div>
        </section>

        <section class="aboutMe" id="third">
            <div class="inner">
                <div class="aboutMe__wrapper">
                    <div class="aboutMe__information">
                    <span class="aboutMe__label">About Me</span>
                    <h2 class="aboutMe__title">
                    一歩ずつ、バランスを
                    <br>大切に進む。
                    </h2>
                    <p>アメリカにて出生。2016年大学を卒業、来日。<br>
                        2019年より日本語学びつつ様々な業界を経験し、<br>
                        日本の文化と言語を学習。<br>
                        2023年よりデジタルハリウッド本校で、UIUXを専攻。<br>
                        2025年よりデザイン事務所にてWebデザイナーとして勤務しております。</p>
                        <a class="btn" href="<?php echo home_url('/contact/'); ?>">CONTACT ME</a>
                    </div>
                    <div class="aboutMe__image">
                        <img src="<?php echo get_template_directory_uri(); ?>/lib/img/aboutme.jpg" alt="">
                    </div>
                </div>
            </div>
        </section>

        <section class="myBlog" id="fourth">
            <div class="inner">
                <h3>BLOG</h3>
                <div class="myBlog__wrapper">
                    <div class="myBlog__first">
                        <a href=""><img src="<?php echo get_template_directory_uri(); ?>/lib/img/blog1.jpg" alt=""></a>
                        <span class="tag tag-blog">Life</span>
                        <span class="tag tag-blog">Book</span>
                        <h4>タイトル</h4>
                        <p>2025.05.24</p>
                    </div>
                    <div class="myBlog__second">
                        <a href=""><img src="<?php echo get_template_directory_uri(); ?>/lib/img/blog2.jpg" alt=""></a>
                         <span class="tag tag-blog">Life</span>
                        <span class="tag tag-blog">Book</span>
                        <h4>タイトル</h4>
                        <p>2025.05.24</p>
                    </div>
                    <div class="myBlog__third">
                        <a href=""><img src="<?php echo get_template_directory_uri(); ?>/lib/img/blog3.jpg" alt=""></a>
                            <span class="tag tag-blog">Life</span>
                            <span class="tag tag-blog">Book</span>
                            <h4>タイトル</h4>
                            <p>2025.05.24</p>
                    </div>
                </div>
                <a class="btn" href="<?php echo home_url('/blog/'); ?>">View More</a>
            </div>
        </section>

<?php get_footer(); ?>
