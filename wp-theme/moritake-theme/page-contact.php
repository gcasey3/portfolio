<?php
// ===========================================
// CONTACT PAGE
// ===========================================
// WordPress uses this automatically when the page slug is "contact".
?>
<?php get_header(); ?>

        <section class="contact">
            <div class="inner">
                    <h2 class="contact__title">
                    CONTACT
                    </h2>
                    <p>お問い合わせは下記のフォームからお願い致します<br>
                    ※すべての項目は必須項目です。</p>
                    <div class="form-wrapper">
                        <form class="form">
                            <div class="input-group">
                            <input type="text" id="name" required>
                            <label for="name">Your Name</label>
                            </div>
                            <div class="input-group">
                            <input type="email" id="email" required>
                            <label for="email">Email</label>
                            </div>
                            <div class="input-group">
                            <textarea id="message" rows="8" required></textarea>
                            <label for="message">Your Message</label>
                            </div>
                            <button type="submit">Submit</button>
                        </form>
                    </div>
            </div>
        </section>

<?php get_footer(); ?>
