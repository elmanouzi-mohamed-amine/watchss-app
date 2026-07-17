<?php
/**
 * Custom template for the luxury store pages: About, Contact, FAQ, Track Order and Wishlist.
 * This keeps the Shop page untouched and uses native WooCommerce/WoodMart functionality.
 */

get_header();

$slug = get_post_field( 'post_name', get_the_ID() );
$hero_title = get_the_title();
$hero_copy  = get_the_excerpt() ? get_the_excerpt() : __( 'Une expérience premium pensée pour les amateurs de montres de luxe.', 'woodmart-child' );
$hero_copy  = str_ireplace( 'we are team of expert developers', 'we are a company of watchs', $hero_copy );

$about_sections = array(
    array(
        'title' => __( 'Notre histoire', 'woodmart-child' ),
        'copy'  => __( 'Nous avons créé une maison de montres dédiée à l’élégance, au savoir-faire et à l’héritage horloger.', 'woodmart-child' ),
    ),
    array(
        'title' => __( 'Notre mission', 'woodmart-child' ),
        'copy'  => __( 'Proposer des pièces rares, authentiques et intemporelles à travers une expérience d’achat raffinée.', 'woodmart-child' ),
    ),
    array(
        'title' => __( 'Notre vision', 'woodmart-child' ),
        'copy'  => __( 'Rassembler la précision suisse, le design contemporain et le service sur mesure.', 'woodmart-child' ),
    ),
);

$faq_items = array(
    array(
        'question' => __( 'Quelle est la livraison prévue ?', 'woodmart-child' ),
        'answer'   => __( 'Les commandes sont expédiées en 24 à 48 heures, avec un suivi détaillé et une livraison sécurisée.', 'woodmart-child' ),
    ),
    array(
        'question' => __( 'Quelles méthodes de paiement acceptez-vous ?', 'woodmart-child' ),
        'answer'   => __( 'Nous acceptons les cartes, PayPal, Apple Pay et les paiements sécurisés via WooCommerce.', 'woodmart-child' ),
    ),
    array(
        'question' => __( 'Offrez-vous une garantie ?', 'woodmart-child' ),
        'answer'   => __( 'Oui, chaque montre est couverte par une garantie constructeur et une garantie d’authenticité.', 'woodmart-child' ),
    ),
    array(
        'question' => __( 'Puis-je retourner un article ?', 'woodmart-child' ),
        'answer'   => __( 'Les retours sont possibles dans les 14 jours suivant la réception, sous réserve de conditions.', 'woodmart-child' ),
    ),
    array(
        'question' => __( 'Comment suivre ma commande ?', 'woodmart-child' ),
        'answer'   => __( 'Vous pouvez suivre votre commande directement depuis la page de suivi ou depuis votre compte client.', 'woodmart-child' ),
    ),
    array(
        'question' => __( 'Les modèles sont-ils disponibles immédiatement ?', 'woodmart-child' ),
        'answer'   => __( 'Certains modèles sont en stock, d’autres sont proposés à la commande avec un délai indiqué sur la fiche produit.', 'woodmart-child' ),
    ),
);

$contact_details = array(
    array( 'label' => __( 'Téléphone', 'woodmart-child' ), 'value' => __( '+33 1 84 00 00 00', 'woodmart-child' ) ),
    array( 'label' => __( 'Email', 'woodmart-child' ), 'value' => 'contact@horlogerie-luxe.com' ),
    array( 'label' => __( 'Adresse', 'woodmart-child' ), 'value' => __( '18 Rue de la Paix, 75002 Paris', 'woodmart-child' ) ),
    array( 'label' => __( 'Horaires', 'woodmart-child' ), 'value' => __( 'Lundi au Samedi : 10h00-19h00', 'woodmart-child' ) ),
);
?>

<main class="luxury-page-shell">
    <section class="luxury-hero luxury-hero--page">
        <div class="luxury-hero__content">
            <p class="eyebrow"><?php echo esc_html( $slug === 'wishlist' ? __( 'Liste de souhaits', 'woodmart-child' ) : __( 'Boutique de montres de luxe', 'woodmart-child' ) ); ?></p>
            <h1><?php echo esc_html( $hero_title ); ?></h1>
            <p><?php echo esc_html( $hero_copy ); ?></p>
        </div>
    </section>

    <?php if ( 'about-us' === $slug || 'abaout-us' === $slug ) : ?>
        <section class="luxury-section">
            <div class="luxury-grid luxury-grid--three">
                <?php foreach ( $about_sections as $section ) : ?>
                    <article class="luxury-card">
                        <h2><?php echo esc_html( $section['title'] ); ?></h2>
                        <p><?php echo esc_html( $section['copy'] ); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="luxury-section luxury-section--alt">
            <div class="luxury-grid luxury-grid--two">
                <article class="luxury-card">
                    <h2><?php esc_html_e( 'Pourquoi nous choisir', 'woodmart-child' ); ?></h2>
                    <p><?php esc_html_e( 'Parce que chaque montre est sélectionnée avec rigueur, accompagnée d’un service exceptionnel et livrée avec une élégance sans compromis.', 'woodmart-child' ); ?></p>
                </article>
                <article class="luxury-card">
                    <h2><?php esc_html_e( 'Notre engagement qualité', 'woodmart-child' ); ?></h2>
                    <p><?php esc_html_e( 'Nous travaillons uniquement avec des maisons de prestige et des pièces garanties, avec une attention particulière portée à l’authenticité et à la qualité.', 'woodmart-child' ); ?></p>
                </article>
            </div>
        </section>
    <?php endif; ?>

    <?php if ( 'contact-us' === $slug ) : ?>
        <section class="luxury-section">
            <div class="luxury-grid luxury-grid--two">
                <article class="luxury-card">
                    <h2><?php esc_html_e( 'Nous contacter', 'woodmart-child' ); ?></h2>
                    <p><?php esc_html_e( 'Notre équipe est à votre disposition pour vous conseiller sur vos prochains achats et répondre à toutes vos questions.', 'woodmart-child' ); ?></p>
                    <ul class="luxury-list">
                        <?php foreach ( $contact_details as $detail ) : ?>
                            <li><strong><?php echo esc_html( $detail['label'] ); ?> :</strong> <?php echo esc_html( $detail['value'] ); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </article>
                <article class="luxury-card">
                    <?php echo do_shortcode( '[contact-form-7 id="" title="Contact"]' ); ?>
                </article>
            </div>
        </section>

        <section class="luxury-section luxury-section--alt">
            <div class="luxury-grid luxury-grid--two">
                <article class="luxury-card">
                    <h2><?php esc_html_e( 'WhatsApp', 'woodmart-child' ); ?></h2>
                    <p><a href="https://wa.me/33184000000">+33 1 84 00 00 00</a></p>
                </article>
                <article class="luxury-card">
                    <h2><?php esc_html_e( 'Google Maps', 'woodmart-child' ); ?></h2>
                    <p><?php esc_html_e( 'Paris, France', 'woodmart-child' ); ?></p>
                </article>
            </div>
        </section>
    <?php endif; ?>

    <?php if ( 'faq' === $slug ) : ?>
        <section class="luxury-section">
            <div class="luxury-grid luxury-grid--one">
                <?php foreach ( $faq_items as $item ) : ?>
                    <article class="luxury-card luxury-card--faq">
                        <h2><?php echo esc_html( $item['question'] ); ?></h2>
                        <p><?php echo esc_html( $item['answer'] ); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if ( 'track-order' === $slug ) : ?>
        <section class="luxury-section">
            <div class="luxury-grid luxury-grid--two">
                <article class="luxury-card">
                    <h2><?php esc_html_e( 'Suivi de commande', 'woodmart-child' ); ?></h2>
                    <p><?php esc_html_e( 'Saisissez votre numéro de commande pour visualiser l’état de votre livraison.', 'woodmart-child' ); ?></p>
                    <?php echo do_shortcode( '[woocommerce_order_tracking]' ); ?>
                </article>
                <article class="luxury-card">
                    <h2><?php esc_html_e( 'Votre commande, en toute transparence', 'woodmart-child' ); ?></h2>
                    <p><?php esc_html_e( 'Suivez chaque étape : préparation, expédition, livraison et réception.', 'woodmart-child' ); ?></p>
                </article>
            </div>
        </section>
    <?php endif; ?>

    <?php if ( 'wishlist' === $slug ) : ?>
        <section class="luxury-section">
            <div class="luxury-card luxury-card--wide">
                <h2><?php esc_html_e( 'Votre liste de souhaits', 'woodmart-child' ); ?></h2>
                <p><?php esc_html_e( 'Conservez vos montres préférées et retrouvez-les facilement à tout moment.', 'woodmart-child' ); ?></p>
                <?php echo do_shortcode( '[yith_wcwl_wishlist]' ); ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if ( 'about-us' !== $slug && 'abaout-us' !== $slug && 'contact-us' !== $slug && 'faq' !== $slug && 'track-order' !== $slug && 'wishlist' !== $slug ) : ?>
        <section class="luxury-section">
            <div class="luxury-card luxury-card--wide">
                <?php while ( have_posts() ) : the_post(); ?>
                    <?php the_content(); ?>
                <?php endwhile; ?>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php get_footer(); ?>
