<?php

/**
 * Template Name: Gallery Page Temp
 */
get_header();
?>

<style>
    .the_content_area {
        /* background-color: red; */
    }

    .the_content_area img {
        width: 200px;
        height: 100%;
        object-fit: cover;
        border-radius: 12px;
    }

    .the_content_area p {
        display: flex;
        gap: 20px;
    }
</style>

<h2>Hello World</h2>

<?php

if (have_posts()): the_post();

?>

    <h3>The Title:</h3>
    <h3><?php echo the_title() ?></h3>

    <?php
    $gallery_posts_arr = [
        'post_type' => 'gallery',
        'posts_per_page' => -1,
        'order_by' => 'date',
        'order' =>  'ASC'
    ];

    $gallery_fetch_query = new WP_Query($gallery_posts_arr);

    if ($gallery_fetch_query->have_posts()):
        while ($gallery_fetch_query->have_posts()): $gallery_fetch_query->the_post();
    ?>
            <div class=" about-section-slider">
                <div class="col-lg-12 work-card">
                    <div class="card bg-transparent text-white border-0">
                        <!-- <img src="<?php echo the_post_thumbnail_url() ?>" class="card-img"> -->
                        <!-- <div class="overlay-card"></div> -->
                        <div class="card-text-box">
                            <div class="d-flex flex-column align-items-center">
                                <h5 class="fw-semibold text-black "><?php echo the_title() ?></h5>
                                <p><?php echo "Content"; ?></p>
                                <div class="the_content_area">
                                    <?php the_content(); ?>
                                </div>
                                <a href="<?php echo get_permalink() ?>" class="border-btn">Explore More</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        <?php
        endwhile;
        wp_reset_postdata(); // very important to reset!
    else:
        ?>
        <h4>No Slides Found!</h4>

    <?php
    endif;
    ?>


<?php
endif;
?>


<?php
get_footer();
?>