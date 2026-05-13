<?php
/**
 * Glitch Tech — Service Detail Page Template
 * Template Name: Service Detail
 *
 * Hero, What We Do, Process, Pricing, FAQ accordion, Related Case Studies, CTA.
 *
 * @package GlitchTech
 */

get_header();

while ( have_posts() ) :
    the_post();

    $post_id  = get_the_ID();
    $slug     = get_post_field( 'post_name', $post_id );

    // Pull JSON meta fields
    $process_json = get_post_meta( $post_id, '_gt_service_process', true );
    $pricing_json = get_post_meta( $post_id, '_gt_service_pricing', true );
    $faq_json     = get_post_meta( $post_id, '_gt_service_faq', true );

    $process_steps = $process_json ? json_decode( $process_json, true ) : [];
    $pricing_tiers = $pricing_json ? json_decode( $pricing_json, true ) : [];
    $faqs          = $faq_json     ? json_decode( $faq_json,     true ) : [];

    // Related case studies — match industry taxonomy to service slug
    $related_cs = new WP_Query( [
        'post_type'      => 'case_study',
        'posts_per_page' => 3,
        'tax_query'      => [
            [
                'taxonomy' => 'industry',
                'field'    => 'slug',
                'terms'    => $slug,
            ],
        ],
        'no_found_rows'  => true,
    ] );
?>

<article class="gt-service-detail" style="padding-top:80px">

    <!-- Breadcrumbs -->
    <div class="gt-container" style="padding-top:32px">
        <?php gt_breadcrumbs(); ?>
    </div>

    <!-- Hero -->
    <header class="gt-service-hero gt-section-sm gt-bg-dark gt-scanlines">
        <div class="gt-container">
            <div class="gt-service-hero-inner">
                <span class="gt-section-tag"><?php esc_html_e( '// Service', 'glitch-tech' ); ?></span>
                <h1 class="gt-h1 gt-reveal" style="margin-top:12px"><?php the_title(); ?></h1>
                <?php if ( has_excerpt() ) : ?>
                    <p class="gt-service-tagline"><?php the_excerpt(); ?></p>
                <?php endif; ?>
                <div class="gt-service-hero-actions">
                    <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="gt-btn gt-btn-primary gt-magnetic">
                        <?php esc_html_e( 'Get a Quote →', 'glitch-tech' ); ?>
                    </a>
                    <a href="<?php echo esc_url( home_url( '/work/' ) ); ?>" class="gt-btn gt-btn-ghost">
                        <?php esc_html_e( 'See Our Work', 'glitch-tech' ); ?>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Featured Image -->
    <?php if ( has_post_thumbnail() ) : ?>
        <div class="gt-container">
            <div class="gt-service-featured-img">
                <?php the_post_thumbnail( 'gt-hero', [ 'loading' => 'eager', 'alt' => esc_attr( get_the_title() ) ] ); ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- What We Do — Page Content -->
    <section class="gt-section">
        <div class="gt-container">
            <div class="gt-service-content-layout">

                <div class="gt-service-main-content">
                    <span class="gt-section-tag"><?php esc_html_e( '// What We Do', 'glitch-tech' ); ?></span>
                    <div class="gt-prose" style="margin-top:24px">
                        <?php the_content(); ?>
                    </div>
                </div>

                <!-- Quick facts sidebar -->
                <aside class="gt-service-sidebar">
                    <div class="gt-service-sidebar-card">
                        <h4 class="gt-service-sidebar-title"><?php esc_html_e( 'Quick Facts', 'glitch-tech' ); ?></h4>
                        <ul class="gt-service-sidebar-list">
                            <li>
                                <span class="gt-service-sidebar-icon">✓</span>
                                <?php esc_html_e( 'Customised strategy', 'glitch-tech' ); ?>
                            </li>
                            <li>
                                <span class="gt-service-sidebar-icon">✓</span>
                                <?php esc_html_e( 'Dedicated account manager', 'glitch-tech' ); ?>
                            </li>
                            <li>
                                <span class="gt-service-sidebar-icon">✓</span>
                                <?php esc_html_e( 'Monthly performance reports', 'glitch-tech' ); ?>
                            </li>
                            <li>
                                <span class="gt-service-sidebar-icon">✓</span>
                                <?php esc_html_e( 'Transparent pricing', 'glitch-tech' ); ?>
                            </li>
                        </ul>
                        <div style="margin-top:24px;padding-top:20px;border-top:1px solid var(--gt-border)">
                            <p style="font-size:13px;color:var(--gt-gray-400);margin-bottom:16px">
                                <?php esc_html_e( 'Ready to get started?', 'glitch-tech' ); ?>
                            </p>
                            <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="gt-btn gt-btn-primary" style="width:100%;justify-content:center">
                                <?php esc_html_e( 'Get a Quote →', 'glitch-tech' ); ?>
                            </a>
                        </div>
                    </div>
                </aside>

            </div>
        </div>
    </section>

    <?php if ( ! empty( $process_steps ) ) : ?>
    <!-- Process -->
    <section class="gt-section gt-bg-dark">
        <div class="gt-container">
            <span class="gt-section-tag"><?php esc_html_e( '// Our Process', 'glitch-tech' ); ?></span>
            <h2 class="gt-h2" style="margin-top:12px;margin-bottom:64px">
                <?php
                printf(
                    /* translators: %s service title */
                    esc_html__( 'How We Deliver %s', 'glitch-tech' ),
                    esc_html( get_the_title() )
                );
                ?>
            </h2>
            <div class="gt-service-process-grid">
                <?php foreach ( $process_steps as $index => $step ) : ?>
                    <div class="gt-service-process-step gt-reveal">
                        <div class="gt-service-process-num"><?php echo str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT ); ?></div>
                        <h3 class="gt-service-process-title"><?php echo esc_html( $step['step'] ?? '' ); ?></h3>
                        <p class="gt-service-process-desc"><?php echo esc_html( $step['desc'] ?? '' ); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <?php if ( ! empty( $pricing_tiers ) ) : ?>
    <!-- Pricing Tiers -->
    <section class="gt-section">
        <div class="gt-container">
            <span class="gt-section-tag"><?php esc_html_e( '// Pricing', 'glitch-tech' ); ?></span>
            <h2 class="gt-h2" style="margin-top:12px;margin-bottom:16px"><?php esc_html_e( 'Transparent Pricing', 'glitch-tech' ); ?></h2>
            <p style="color:var(--gt-gray-400);margin-bottom:64px;max-width:560px">
                <?php esc_html_e( 'All prices in NPR. Custom enterprise packages available — contact us for a tailored quote.', 'glitch-tech' ); ?>
            </p>
            <div class="gt-pricing-grid">
                <?php foreach ( $pricing_tiers as $tier ) :
                    $is_featured = ! empty( $tier['featured'] );
                ?>
                    <div class="gt-pricing-card<?php echo $is_featured ? ' gt-pricing-card-featured' : ''; ?>">
                        <?php if ( $is_featured ) : ?>
                            <div class="gt-pricing-badge"><?php esc_html_e( 'Most Popular', 'glitch-tech' ); ?></div>
                        <?php endif; ?>
                        <div class="gt-pricing-tier-name"><?php echo esc_html( $tier['name'] ?? '' ); ?></div>
                        <div class="gt-pricing-price"><?php echo esc_html( $tier['price'] ?? '' ); ?></div>
                        <div class="gt-pricing-period"><?php echo esc_html( $tier['period'] ?? __( '/ month', 'glitch-tech' ) ); ?></div>
                        <?php if ( ! empty( $tier['features'] ) && is_array( $tier['features'] ) ) : ?>
                            <ul class="gt-pricing-features">
                                <?php foreach ( $tier['features'] as $feature ) : ?>
                                    <li>
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--gt-cyan)" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                        <?php echo esc_html( $feature ); ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                        <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="gt-btn <?php echo $is_featured ? 'gt-btn-primary' : 'gt-btn-ghost'; ?>" style="width:100%;justify-content:center;margin-top:auto">
                            <?php esc_html_e( 'Get Started →', 'glitch-tech' ); ?>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <?php if ( ! empty( $faqs ) ) : ?>
    <!-- FAQ Accordion -->
    <section class="gt-section gt-bg-dark">
        <div class="gt-container">
            <div class="gt-faq-layout">
                <div>
                    <span class="gt-section-tag"><?php esc_html_e( '// FAQ', 'glitch-tech' ); ?></span>
                    <h2 class="gt-h2" style="margin-top:12px">
                        <?php esc_html_e( 'Frequently Asked Questions', 'glitch-tech' ); ?>
                    </h2>
                    <p style="color:var(--gt-gray-400);margin-top:16px">
                        <?php esc_html_e( 'Got more questions? Reach out at hello@theglitchtech.com', 'glitch-tech' ); ?>
                    </p>
                </div>
                <div class="gt-accordion" id="gt-faq-accordion">
                    <?php foreach ( $faqs as $index => $faq ) : ?>
                        <div class="gt-accordion-item">
                            <button class="gt-accordion-trigger"
                                    id="gt-faq-q-<?php echo (int) $index; ?>"
                                    aria-expanded="false"
                                    aria-controls="gt-faq-a-<?php echo (int) $index; ?>">
                                <?php echo esc_html( $faq['q'] ?? '' ); ?>
                                <svg class="gt-accordion-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
                            </button>
                            <div class="gt-accordion-panel"
                                 id="gt-faq-a-<?php echo (int) $index; ?>"
                                 role="region"
                                 aria-labelledby="gt-faq-q-<?php echo (int) $index; ?>"
                                 hidden>
                                <p><?php echo wp_kses_post( $faq['a'] ?? '' ); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Related Case Studies -->
    <?php if ( $related_cs->have_posts() ) : ?>
        <section class="gt-section">
            <div class="gt-container">
                <span class="gt-section-tag"><?php esc_html_e( '// Proof of Work', 'glitch-tech' ); ?></span>
                <h2 class="gt-h2" style="margin-top:12px;margin-bottom:64px"><?php esc_html_e( 'Related Case Studies', 'glitch-tech' ); ?></h2>
                <div class="gt-case-grid">
                    <?php
                    while ( $related_cs->have_posts() ) :
                        $related_cs->the_post();
                        $cs_id = get_the_ID();
                        $cs_client = get_post_meta( $cs_id, '_gt_client', true );
                    ?>
                        <article class="gt-case-card gt-reveal">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <a href="<?php the_permalink(); ?>" class="gt-case-card-thumb">
                                    <?php the_post_thumbnail( 'gt-card', [ 'loading' => 'lazy', 'alt' => esc_attr( get_the_title() ) ] ); ?>
                                </a>
                            <?php endif; ?>
                            <div class="gt-case-card-body">
                                <?php if ( $cs_client ) : ?>
                                    <div class="gt-case-card-client"><?php echo esc_html( $cs_client ); ?></div>
                                <?php endif; ?>
                                <h3 class="gt-case-card-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h3>
                                <p class="gt-case-card-excerpt"><?php echo wp_kses_post( wp_trim_words( get_the_excerpt(), 15, '...' ) ); ?></p>
                                <a href="<?php the_permalink(); ?>" class="gt-case-card-link">
                                    <?php esc_html_e( 'Read Case Study →', 'glitch-tech' ); ?>
                                </a>
                            </div>
                        </article>
                    <?php endwhile; wp_reset_postdata(); ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Bottom CTA -->
    <section class="gt-section gt-bg-dark gt-scanlines">
        <div class="gt-container" style="text-align:center">
            <span class="gt-section-tag" style="justify-content:center"><?php esc_html_e( '// Let\'s Talk', 'glitch-tech' ); ?></span>
            <h2 class="gt-h2" style="margin-top:12px;margin-bottom:16px">
                <?php
                printf(
                    /* translators: %s service name */
                    esc_html__( 'Ready to grow with %s?', 'glitch-tech' ),
                    esc_html( get_the_title() )
                );
                ?>
            </h2>
            <p style="color:var(--gt-gray-400);max-width:520px;margin:0 auto 40px">
                <?php esc_html_e( 'Join 300+ brands that trust Glitch Tech to deliver results. Let\'s start with a free consultation.', 'glitch-tech' ); ?>
            </p>
            <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap">
                <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="gt-btn gt-btn-primary gt-magnetic" style="font-size:16px;padding:16px 40px">
                    <?php esc_html_e( 'Start Your Project →', 'glitch-tech' ); ?>
                </a>
                <a href="<?php echo esc_url( home_url( '/work/' ) ); ?>" class="gt-btn gt-btn-ghost">
                    <?php esc_html_e( 'See Our Work', 'glitch-tech' ); ?>
                </a>
            </div>
        </div>
    </section>

</article>

<?php
endwhile;
get_footer();
?>
