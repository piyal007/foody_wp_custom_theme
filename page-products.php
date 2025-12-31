<?php
/**
 * Template Name: Products Page
 * Description: Template for displaying products
 */

get_header(); ?>

<!-- Page Header Start -->
<div class="container-fluid page-header mb-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container">
        <h1 class="display-3 mb-3 animated slideInDown">Products</h1>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a class="text-body" href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
                <li class="breadcrumb-item text-dark active" aria-current="page">Products</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Page Header End -->

<!-- Product Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-0 gx-5 align-items-end">
            <div class="col-lg-6">
                <div class="section-header text-start mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
                    <h1 class="display-5 mb-3">Our Products</h1>
                    <p>Tempor ut dolore lorem kasd vero ipsum sit eirmod sit. Ipsum diam justo sed rebum vero dolor duo.</p>
                </div>
            </div>
            <div class="col-lg-6 text-start text-lg-end wow slideInRight" data-wow-delay="0.1s">
                <ul class="nav nav-pills d-inline-flex justify-content-end mb-5">
                    <li class="nav-item me-2">
                        <a class="btn btn-outline-primary border-2 active" data-bs-toggle="pill" href="#tab-1">Vegetable</a>
                    </li>
                    <li class="nav-item me-2">
                        <a class="btn btn-outline-primary border-2" data-bs-toggle="pill" href="#tab-2">Fruits</a>
                    </li>
                    <li class="nav-item me-0">
                        <a class="btn btn-outline-primary border-2" data-bs-toggle="pill" href="#tab-3">Fresh</a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="tab-content">
            <div id="tab-1" class="tab-pane fade show p-0 active">
                <div class="row g-4">
                    <?php
                    // Query products with category 'vegetable'
                    $args = array(
                        'post_type' => 'product',
                        'posts_per_page' => 8,
                        'tax_query' => array(
                            array(
                                'taxonomy' => 'product_category',
                                'field' => 'slug',
                                'terms' => 'vegetable',
                            ),
                        ),
                    );
                    $vegetable_query = new WP_Query($args);
                    
                    if ($vegetable_query->have_posts()) :
                        while ($vegetable_query->have_posts()) : $vegetable_query->the_post();
                            $price = get_post_meta(get_the_ID(), '_product_price', true);
                            $old_price = get_post_meta(get_the_ID(), '_product_old_price', true);
                            $badge = get_post_meta(get_the_ID(), '_product_badge', true);
                            ?>
                            <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                                <div class="product-item">
                                    <div class="position-relative bg-light overflow-hidden">
                                        <?php if (has_post_thumbnail()) : ?>
                                            <?php the_post_thumbnail('medium', array('class' => 'img-fluid w-100')); ?>
                                        <?php else : ?>
                                            <img class="img-fluid w-100" src="<?php echo get_template_directory_uri(); ?>/img/product-1.jpg" alt="<?php the_title(); ?>">
                                        <?php endif; ?>
                                        <?php if ($badge) : ?>
                                            <div class="bg-secondary rounded text-white position-absolute start-0 top-0 m-4 py-1 px-3"><?php echo esc_html($badge); ?></div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="text-center p-4">
                                        <a class="d-block h5 mb-2" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                        <?php if ($price) : ?>
                                            <span class="text-primary me-1">$<?php echo esc_html($price); ?></span>
                                        <?php endif; ?>
                                        <?php if ($old_price) : ?>
                                            <span class="text-body text-decoration-line-through">$<?php echo esc_html($old_price); ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="d-flex border-top">
                                        <small class="w-50 text-center border-end py-2">
                                            <a class="text-body" href="<?php the_permalink(); ?>"><i class="fa fa-eye text-primary me-2"></i>View detail</a>
                                        </small>
                                        <small class="w-50 text-center py-2">
                                            <a class="text-body" href=""><i class="fa fa-shopping-bag text-primary me-2"></i>Add to cart</a>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        <?php
                        endwhile;
                        wp_reset_postdata();
                    else :
                        // Fallback to static products if no posts
                        for ($i = 1; $i <= 8; $i++) :
                        ?>
                            <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                                <div class="product-item">
                                    <div class="position-relative bg-light overflow-hidden">
                                        <img class="img-fluid w-100" src="<?php echo get_template_directory_uri(); ?>/img/product-<?php echo $i; ?>.jpg" alt="">
                                        <div class="bg-secondary rounded text-white position-absolute start-0 top-0 m-4 py-1 px-3">New</div>
                                    </div>
                                    <div class="text-center p-4">
                                        <a class="d-block h5 mb-2" href="">Fresh Tomato</a>
                                        <span class="text-primary me-1">$19.00</span>
                                        <span class="text-body text-decoration-line-through">$29.00</span>
                                    </div>
                                    <div class="d-flex border-top">
                                        <small class="w-50 text-center border-end py-2">
                                            <a class="text-body" href=""><i class="fa fa-eye text-primary me-2"></i>View detail</a>
                                        </small>
                                        <small class="w-50 text-center py-2">
                                            <a class="text-body" href=""><i class="fa fa-shopping-bag text-primary me-2"></i>Add to cart</a>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        <?php
                        endfor;
                    endif;
                    ?>
                    <div class="col-12 text-center wow fadeInUp" data-wow-delay="0.1s">
                        <a class="btn btn-primary rounded-pill py-3 px-5" href="">Browse More Products</a>
                    </div>
                </div>
            </div>
            <div id="tab-2" class="tab-pane fade show p-0">
                <div class="row g-4">
                    <?php
                    // Query products with category 'fruits'
                    $args = array(
                        'post_type' => 'product',
                        'posts_per_page' => 8,
                        'tax_query' => array(
                            array(
                                'taxonomy' => 'product_category',
                                'field' => 'slug',
                                'terms' => 'fruits',
                            ),
                        ),
                    );
                    $fruits_query = new WP_Query($args);
                    
                    if ($fruits_query->have_posts()) :
                        while ($fruits_query->have_posts()) : $fruits_query->the_post();
                            $price = get_post_meta(get_the_ID(), '_product_price', true);
                            $old_price = get_post_meta(get_the_ID(), '_product_old_price', true);
                            $badge = get_post_meta(get_the_ID(), '_product_badge', true);
                            ?>
                            <div class="col-xl-3 col-lg-4 col-md-6">
                                <div class="product-item">
                                    <div class="position-relative bg-light overflow-hidden">
                                        <?php if (has_post_thumbnail()) : ?>
                                            <?php the_post_thumbnail('medium', array('class' => 'img-fluid w-100')); ?>
                                        <?php else : ?>
                                            <img class="img-fluid w-100" src="<?php echo get_template_directory_uri(); ?>/img/product-1.jpg" alt="<?php the_title(); ?>">
                                        <?php endif; ?>
                                        <?php if ($badge) : ?>
                                            <div class="bg-secondary rounded text-white position-absolute start-0 top-0 m-4 py-1 px-3"><?php echo esc_html($badge); ?></div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="text-center p-4">
                                        <a class="d-block h5 mb-2" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                        <?php if ($price) : ?>
                                            <span class="text-primary me-1">$<?php echo esc_html($price); ?></span>
                                        <?php endif; ?>
                                        <?php if ($old_price) : ?>
                                            <span class="text-body text-decoration-line-through">$<?php echo esc_html($old_price); ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="d-flex border-top">
                                        <small class="w-50 text-center border-end py-2">
                                            <a class="text-body" href="<?php the_permalink(); ?>"><i class="fa fa-eye text-primary me-2"></i>View detail</a>
                                        </small>
                                        <small class="w-50 text-center py-2">
                                            <a class="text-body" href=""><i class="fa fa-shopping-bag text-primary me-2"></i>Add to cart</a>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        <?php
                        endwhile;
                        wp_reset_postdata();
                    else :
                        // Fallback to static products
                        for ($i = 1; $i <= 6; $i++) :
                        ?>
                            <div class="col-xl-3 col-lg-4 col-md-6">
                                <div class="product-item">
                                    <div class="position-relative bg-light overflow-hidden">
                                        <img class="img-fluid w-100" src="<?php echo get_template_directory_uri(); ?>/img/product-<?php echo $i; ?>.jpg" alt="">
                                        <div class="bg-secondary rounded text-white position-absolute start-0 top-0 m-4 py-1 px-3">New</div>
                                    </div>
                                    <div class="text-center p-4">
                                        <a class="d-block h5 mb-2" href="">Fresh Tomato</a>
                                        <span class="text-primary me-1">$19.00</span>
                                        <span class="text-body text-decoration-line-through">$29.00</span>
                                    </div>
                                    <div class="d-flex border-top">
                                        <small class="w-50 text-center border-end py-2">
                                            <a class="text-body" href=""><i class="fa fa-eye text-primary me-2"></i>View detail</a>
                                        </small>
                                        <small class="w-50 text-center py-2">
                                            <a class="text-body" href=""><i class="fa fa-shopping-bag text-primary me-2"></i>Add to cart</a>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        <?php
                        endfor;
                    endif;
                    ?>
                </div>
            </div>
            <div id="tab-3" class="tab-pane fade show p-0">
                <div class="row g-4">
                    <?php
                    // Query products with category 'fresh'
                    $args = array(
                        'post_type' => 'product',
                        'posts_per_page' => 8,
                        'tax_query' => array(
                            array(
                                'taxonomy' => 'product_category',
                                'field' => 'slug',
                                'terms' => 'fresh',
                            ),
                        ),
                    );
                    $fresh_query = new WP_Query($args);
                    
                    if ($fresh_query->have_posts()) :
                        while ($fresh_query->have_posts()) : $fresh_query->the_post();
                            $price = get_post_meta(get_the_ID(), '_product_price', true);
                            $old_price = get_post_meta(get_the_ID(), '_product_old_price', true);
                            $badge = get_post_meta(get_the_ID(), '_product_badge', true);
                            ?>
                            <div class="col-xl-3 col-lg-4 col-md-6">
                                <div class="product-item">
                                    <div class="position-relative bg-light overflow-hidden">
                                        <?php if (has_post_thumbnail()) : ?>
                                            <?php the_post_thumbnail('medium', array('class' => 'img-fluid w-100')); ?>
                                        <?php else : ?>
                                            <img class="img-fluid w-100" src="<?php echo get_template_directory_uri(); ?>/img/product-1.jpg" alt="<?php the_title(); ?>">
                                        <?php endif; ?>
                                        <?php if ($badge) : ?>
                                            <div class="bg-secondary rounded text-white position-absolute start-0 top-0 m-4 py-1 px-3"><?php echo esc_html($badge); ?></div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="text-center p-4">
                                        <a class="d-block h5 mb-2" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                        <?php if ($price) : ?>
                                            <span class="text-primary me-1">$<?php echo esc_html($price); ?></span>
                                        <?php endif; ?>
                                        <?php if ($old_price) : ?>
                                            <span class="text-body text-decoration-line-through">$<?php echo esc_html($old_price); ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="d-flex border-top">
                                        <small class="w-50 text-center border-end py-2">
                                            <a class="text-body" href="<?php the_permalink(); ?>"><i class="fa fa-eye text-primary me-2"></i>View detail</a>
                                        </small>
                                        <small class="w-50 text-center py-2">
                                            <a class="text-body" href=""><i class="fa fa-shopping-bag text-primary me-2"></i>Add to cart</a>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        <?php
                        endwhile;
                        wp_reset_postdata();
                    else :
                        // Fallback to static products
                        for ($i = 1; $i <= 8; $i++) :
                        ?>
                            <div class="col-xl-3 col-lg-4 col-md-6">
                                <div class="product-item">
                                    <div class="position-relative bg-light overflow-hidden">
                                        <img class="img-fluid w-100" src="<?php echo get_template_directory_uri(); ?>/img/product-<?php echo $i; ?>.jpg" alt="">
                                        <div class="bg-secondary rounded text-white position-absolute start-0 top-0 m-4 py-1 px-3">New</div>
                                    </div>
                                    <div class="text-center p-4">
                                        <a class="d-block h5 mb-2" href="">Fresh Tomato</a>
                                        <span class="text-primary me-1">$19.00</span>
                                        <span class="text-body text-decoration-line-through">$29.00</span>
                                    </div>
                                    <div class="d-flex border-top">
                                        <small class="w-50 text-center border-end py-2">
                                            <a class="text-body" href=""><i class="fa fa-eye text-primary me-2"></i>View detail</a>
                                        </small>
                                        <small class="w-50 text-center py-2">
                                            <a class="text-body" href=""><i class="fa fa-shopping-bag text-primary me-2"></i>Add to cart</a>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        <?php
                        endfor;
                    endif;
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Product End -->

<?php get_footer(); ?>
