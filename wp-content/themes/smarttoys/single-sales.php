<?php
get_header();
global $post;
?>

    <main class="main">
        <section class="sales-section">
            <div class="container">
                <?=get_the_content(null,false, $post);?>
            </div>
        </section>
    </main>
<?php get_footer();?>