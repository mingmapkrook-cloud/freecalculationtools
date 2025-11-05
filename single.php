<?php
/**
 * The main template file
 *
 * @package Free_Calculators_Online
 */
get_header(); ?>

<div class="single-blog-item  wow move-up animated container mt-5 section-space--mb_100" style="visibility: visible;">

    <!-- Post info Start -->
    <div class="post-info lg-blog-post-info">
        <div class="post-info lg-blog-post-info">
            <h1 class="post-title text-center"><?php the_title();?></h1>
            <div class="post-excerpt mt-15">
                <p><?php echo the_content(); ?></p>
            </div>
        </div>
    </div>
    <!-- Post info End -->
</div>
<?php get_footer(); ?>
</body>
</html>