<?php
/**
 * Front page template for the luxury watch store.
 */

get_header();

$hero_image = get_stylesheet_directory_uri() . '/watchss/luxury_watch.png';
$shop_page_url = home_url( '/' );

if ( class_exists( 'WooCommerce' ) && function_exists( 'wc_get_page_permalink' ) ) {
    $shop_page_url = wc_get_page_permalink( 'shop' );
}

$featured_categories = array();
if ( class_exists( 'WooCommerce' ) ) {
    $featured_categories = get_terms( array(
        'taxonomy'   => 'product_cat',
        'hide_empty' => true,
        'orderby'    => 'count',
        'order'      => 'DESC',
        'number'     => 3,
    ) );
}

$featured_products = array();
$best_sellers      = array();

if ( class_exists( 'WooCommerce' ) ) {
    $featured_products = wc_get_products( array(
        'status'   => 'publish',
        'limit'    => 4,
        'featured' => true,
    ) );

    $best_sellers = wc_get_products( array(
        'status'  => 'publish',
        'limit'   => 4,
        'orderby' => 'popularity',
    ) );
}

$why_choose_us = array(
    array(
        'title' => __( 'Swiss Precision', 'woodmart-child' ),
        'copy'  => __( 'Each timepiece is curated for exceptional craftsmanship, accuracy and enduring value.', 'woodmart-child' ),
    ),
    array(
        'title' => __( 'Complimentary Concierge', 'woodmart-child' ),
        'copy'  => __( 'Our specialists help you select the perfect piece for your style and occasion.', 'woodmart-child' ),
    ),
    array(
        'title' => __( 'Trusted Delivery', 'woodmart-child' ),
        'copy'  => __( 'Secure packaging and fast global delivery protect every purchase with care.', 'woodmart-child' ),
    ),
);

$testimonials = array(
    array(
        'quote' => __( 'A flawless experience from discovery to delivery. The finish and care are second to none.', 'woodmart-child' ),
        'name'  => __( 'Nadia R.', 'woodmart-child' ),
    ),
    array(
        'quote' => __( 'The collection feels refined, modern and deeply luxurious. Every detail is considered.', 'woodmart-child' ),
        'name'  => __( 'Julian M.', 'woodmart-child' ),
    ),
    array(
        'quote' => __( 'The craftsmanship is exceptional. It feels like owning a piece of horological history.', 'woodmart-child' ),
        'name'  => __( 'Clara D.', 'woodmart-child' ),
    ),
);
?>

<main id="luxury-watch-home" class="luxury-watch-home">
    <section class="hero-section">
        <div class="hero-copy">
            <p class="eyebrow"><?php esc_html_e( 'Luxury timepieces, redefined', 'woodmart-child' ); ?></p>
            <h1><?php esc_html_e( 'Discover the art of elevated watchmaking.', 'woodmart-child' ); ?></h1>
            <p><?php esc_html_e( 'Crafted for connoisseurs, our collection pairs refined design with Swiss precision and timeless presence.', 'woodmart-child' ); ?></p>
            <div class="hero-actions">
                <a class="button button-primary" href="<?php echo esc_url( $shop_page_url ); ?>"><?php esc_html_e( 'Explore the collection', 'woodmart-child' ); ?></a>
                <a class="button button-secondary" href="#why-choose-us"><?php esc_html_e( 'Why choose us', 'woodmart-child' ); ?></a>
            </div>
        </div>
        <div class="hero-media">
            <img src="<?php echo esc_url( $hero_image ); ?>" alt="<?php esc_attr_e( 'Luxury watch illustration', 'woodmart-child' ); ?>" />
        </div>
    </section>

    <section class="section section-categories" aria-labelledby="featured-categories-title">
        <div class="section-heading">
            <p class="eyebrow"><?php esc_html_e( 'Curated categories', 'woodmart-child' ); ?></p>
            <h2 id="featured-categories-title"><?php esc_html_e( 'Collections tailored for modern collectors', 'woodmart-child' ); ?></h2>
        </div>
        <?php if ( ! empty( $featured_categories ) && ! is_wp_error( $featured_categories ) ) : ?>
            <?php $category_images = array(
                get_stylesheet_directory_uri() . '/watchss/automatic_watch.png',
                get_stylesheet_directory_uri() . '/watchss/classic_watch.png',
                get_stylesheet_directory_uri() . '/watchss/luxury_watch.png',
            ); ?>
            <div class="card-grid categories-grid">
                <?php foreach ( $featured_categories as $index => $category ) : ?>
                    <?php $category_link = get_term_link( $category ); ?>
                    <?php $image_url = isset( $category_images[ $index ] ) ? $category_images[ $index ] : end( $category_images ); ?>
                    <article class="feature-card category-card">
                        <a href="<?php echo esc_url( $category_link ); ?>">
                            <img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $category->name ); ?>" />
                            <div class="feature-card-content">
                                <h3><?php echo esc_html( $category->name ); ?></h3>
                                <p><?php echo esc_html( $category->description ? wp_strip_all_tags( $category->description ) : __( 'Discover the latest in refined horology.', 'woodmart-child' ) ); ?></p>
                            </div>
                        </a>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <section class="section section-products" aria-labelledby="featured-products-title">
        <div class="section-heading">
            <p class="eyebrow"><?php esc_html_e( 'Featured pieces', 'woodmart-child' ); ?></p>
            <h2 id="featured-products-title"><?php esc_html_e( 'Signature watches for a bold statement', 'woodmart-child' ); ?></h2>
        </div>
        <?php if ( ! empty( $featured_products ) ) : ?>
            <div class="card-grid product-grid">
                <?php foreach ( $featured_products as $product ) : ?>
                    <article class="product-card">
                        <a href="<?php echo esc_url( $product->get_permalink() ); ?>">
                            <div class="product-card-image">
                                <?php echo wp_kses_post( get_the_post_thumbnail( $product->get_id(), 'large' ) ); ?>
                            </div>
                            <div class="product-card-content">
                                <h3><?php echo esc_html( $product->get_name() ); ?></h3>
                                <p class="product-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></p>
                            </div>
                        </a>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <section class="section promo-banner" aria-label="Editorial banner">
        <div class="promo-copy">
            <p class="eyebrow"><?php esc_html_e( 'Limited edition release', 'woodmart-child' ); ?></p>
            <h2><?php esc_html_e( 'A sculptural design with a heritage movement.', 'woodmart-child' ); ?></h2>
            <p><?php esc_html_e( 'Elevate your wrist with a timepiece that balances modern lines, premium finishing and confident presence.', 'woodmart-child' ); ?></p>
            <a class="button button-primary" href="<?php echo esc_url( $shop_page_url ); ?>"><?php esc_html_e( 'Shop the collection', 'woodmart-child' ); ?></a>
        </div>
        <div class="promo-visual">
            <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/watchss/classic_watch.png' ); ?>" alt="<?php esc_attr_e( 'Luxury watch promotional artwork', 'woodmart-child' ); ?>" />
        </div>
    </section>

    <section class="section section-why-us" id="why-choose-us" aria-labelledby="why-choose-us-title">
        <div class="section-heading">
            <p class="eyebrow"><?php esc_html_e( 'Why collectors choose us', 'woodmart-child' ); ?></p>
            <h2 id="why-choose-us-title"><?php esc_html_e( 'A refined shopping experience, built around trust and service.', 'woodmart-child' ); ?></h2>
        </div>
        <div class="card-grid why-grid">
            <?php foreach ( $why_choose_us as $item ) : ?>
                <article class="feature-card">
                    <h3><?php echo esc_html( $item['title'] ); ?></h3>
                    <p><?php echo esc_html( $item['copy'] ); ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section testimonials-section" aria-labelledby="testimonials-title">
        <div class="section-heading">
            <p class="eyebrow"><?php esc_html_e( 'Client feedback', 'woodmart-child' ); ?></p>
            <h2 id="testimonials-title"><?php esc_html_e( 'Trusted by clients seeking extraordinary style.', 'woodmart-child' ); ?></h2>
        </div>
        <div class="card-grid testimonial-grid">
            <?php foreach ( $testimonials as $testimonial ) : ?>
                <article class="feature-card testimonial-card">
                    <p class="testimonial-quote">“<?php echo esc_html( $testimonial['quote'] ); ?>”</p>
                    <p class="testimonial-name"><?php echo esc_html( $testimonial['name'] ); ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section newsletter-section" aria-labelledby="newsletter-title">
        <div class="newsletter-copy">
            <p class="eyebrow"><?php esc_html_e( 'Stay connected', 'woodmart-child' ); ?></p>
            <h2 id="newsletter-title"><?php esc_html_e( 'Receive first access to rare releases and private offers.', 'woodmart-child' ); ?></h2>
        </div>
        <form class="newsletter-form" action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get">
            <label class="screen-reader-text" for="newsletter-email"><?php esc_html_e( 'Email address', 'woodmart-child' ); ?></label>
            <input id="newsletter-email" type="email" name="email" placeholder="<?php esc_attr_e( 'Email address', 'woodmart-child' ); ?>" />
            <button type="submit"><?php esc_html_e( 'Join the list', 'woodmart-child' ); ?></button>
        </form>
    </section>

    <section class="section instagram-section" aria-labelledby="gallery-title">
        <div class="section-heading">
            <p class="eyebrow"><?php esc_html_e( 'Inspired living', 'woodmart-child' ); ?></p>
            <h2 id="gallery-title"><?php esc_html_e( 'A gallery of refined details and modern luxury.', 'woodmart-child' ); ?></h2>
        </div>
        <div class="card-grid gallery-grid">
            <article class="gallery-card"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/watchss/automatic_watch.png' ); ?>" alt="<?php esc_attr_e( 'Luxury lifestyle detail', 'woodmart-child' ); ?>" /></article>
            <article class="gallery-card"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/watchss/classic_watch.png' ); ?>" alt="<?php esc_attr_e( 'Luxury watch detail', 'woodmart-child' ); ?>" /></article>
            <article class="gallery-card"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/watchss/luxury_watch.png' ); ?>" alt="<?php esc_attr_e( 'Luxury watch design', 'woodmart-child' ); ?>" /></article>
            <article class="gallery-card"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/watchss/refind_horology.png' ); ?>" alt="<?php esc_attr_e( 'Luxury watch styling', 'woodmart-child' ); ?>" /></article>
        </div>
    </section>
</main>

<?php get_footer(); ?>
