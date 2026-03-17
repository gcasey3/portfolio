<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body>
    <div class="container">
    <header class="siteHeader">
        <div class="inner">
            <h1 class="logo"><a href="<?php echo home_url(); ?>">MORITAKE GRANT</a></h1>
            <nav class="globalNav">
                <ul class="globalNav__list active">
                    <li class="globalNav__item"><a href="<?php echo home_url(); ?>#first">My Design<span>私のデザイン</span></a></li>
                    <li class="globalNav__item"><a href="<?php echo home_url('/works/'); ?>">Works<span>作品</span></a></li>
                    <li class="globalNav__item"><a href="<?php echo home_url(); ?>#third">About<span>私について</span></a></li>
                    <li class="globalNav__item"><a href="<?php echo home_url('/blog/'); ?>">Blog<span>日記</span></a></li>
                    <li class="globalNav__item"><a href="<?php echo home_url('/contact/'); ?>">Contact<span>お問合せ</span></a></li>
                </ul>
            </nav>
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </header>
    <main>
