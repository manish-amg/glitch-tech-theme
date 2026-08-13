<?php
/**
 * Glitch Tech — One-time real content seeder
 *
 * Populates case_study CPT entries from the official GT Company Profile
 * (theglitchtech.com portfolio deck). Every fact used here (client names,
 * campaign names, figures) is sourced directly from that document — no
 * fabricated stats or invented client quotes.
 *
 * Trigger once by visiting: /?gt_seed=RUN (while logged in as admin)
 * Then delete this file or remove the require_once in functions.php.
 *
 * @package GlitchTech
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'init', function () {
    if ( ! isset( $_GET['gt_seed'] ) || 'RUN' !== $_GET['gt_seed'] ) return;
    if ( ! current_user_can( 'manage_options' ) ) return;
    if ( get_option( 'gt_seed_content_done' ) ) {
        wp_die( 'Seed already ran. Delete inc/seed-content.php to reuse.' );
    }

    $case_studies = [
        [
            'title'    => 'Nava Udhyamshala — Antarprerana Entrepreneur Incubation',
            'client'   => 'Antarprerana',
            'industry' => 'NGO / Entrepreneurship',
            'excerpt'  => 'A monthly-based incubation program connecting entrepreneurs from Nepal — run across 10 batches and multiple sectors.',
            'challenge' => 'Antarprerana needed to reach and enroll entrepreneurs — particularly women — across a wide spread of sectors (IT, manufacturing, hospitality & tourism, health, agriculture, real estate, textiles, entertainment, sports, finance) for their Nava Udhyamshala incubation program.',
            'solution'  => 'Glitch Tech ran audience research, content, and campaign management across the program\'s full lifecycle — academic incubation, community incubation, and bootcamp/training series — targeting entrepreneurs aged 20–56 from primary school through master\'s level education.',
            'results_headline' => 'Batch 1–10 results',
            'results_stats' => [
                [ 'num' => '260+', 'label' => 'Women Entrepreneurs Catered' ],
                [ 'num' => '203',  'label' => 'Bootcamp / Training Participants' ],
                [ 'num' => '10',   'label' => 'Sectors Covered' ],
            ],
        ],
        [
            'title'    => '19th Handicraft Trade Fair & 17th Craft Competition',
            'client'   => 'Federation of Handicraft Associations of Nepal',
            'industry' => 'Government / NGO',
            'excerpt'  => 'Nepal\'s biggest craftsmanship event — promotional campaign and event marketing for a national trade fair held at Hyatt Regency, Boudha.',
            'challenge' => 'FHAN needed national-scale promotion for "Handicraft: Prospect for Prosperity" — a trade fair and craft competition positioned as Nepal\'s biggest event of craftsmanship, run in cooperation with the Ministry of Industry, Commerce and Supplies and partners including Nabil Bank, DHL, and Nepal Airlines.',
            'solution'  => 'Glitch Tech produced the event\'s promotional creative and on-the-ground coverage, coordinating messaging across the organizer, government cooperation partners, and official promoters.',
            'results_headline' => '',
            'results_stats' => [],
        ],
        [
            'title'    => '#photoNepal Monthly Photo Contest',
            'client'   => 'Nepal Tourism Board',
            'industry' => 'Government / Tourism',
            'excerpt'  => 'Official photo-sharing platform campaign for Nepal Tourism Board, driving user-generated tourism photography nationwide.',
            'challenge' => 'Nepal Tourism Board wanted an ongoing way to generate authentic tourism photography and engagement from the public, rather than relying solely on commissioned photography.',
            'solution'  => 'Glitch Tech built and ran the #photoNepal monthly photo contest — a recurring campaign where the public submits photos for a chance to win, with the top 3 photographs awarded NPR 25,000 each per month.',
            'results_headline' => 'Monthly contest structure',
            'results_stats' => [
                [ 'num' => 'NPR 25,000', 'label' => 'Prize Per Winning Photo' ],
                [ 'num' => '3',          'label' => 'Winners Selected Monthly' ],
            ],
        ],
        [
            'title'    => 'Two-Wheeler & Trekking Insurance Campaigns',
            'client'   => 'Himalayan Everest Insurance',
            'industry' => 'Insurance',
            'excerpt'  => '"Where your two-wheels find their shield" — animated GIF campaign plus print collateral for trekking insurance.',
            'challenge' => 'Himalayan Everest Insurance needed to make two distinct insurance products — two-wheeler coverage and trekking insurance — approachable and easy to understand for a general audience.',
            'solution'  => 'Glitch Tech produced an animated GIF campaign built around the line "Where Your Two-Wheels Find Their Shield," alongside a print piece breaking down trekking insurance coverage (accident protection, high-altitude sickness and frostbite, and search & rescue on additional premium).',
            'results_headline' => '',
            'results_stats' => [],
        ],
        [
            'title'    => 'Dream IT, Do IT — BSIT Enrollment Campaign',
            'client'   => "King's College",
            'industry' => 'Education',
            'excerpt'  => 'Enrollment-driving campaign for King\'s College BSIT programs — Data Science, Mobile App Development, Software & Application Development, and Cybersecurity & Ethical Hacking.',
            'challenge' => "King's College needed to drive enrollment across four distinct BSIT specializations to a student audience evaluating multiple colleges.",
            'solution'  => 'Glitch Tech built the "Dream IT, Do IT" campaign, positioning each BSIT track clearly and running it alongside King\'s wider brand presence, including their Virtual Australian Education Fair partnership work with e-Planet.',
            'results_headline' => '',
            'results_stats' => [],
        ],
        [
            'title'    => 'Stay Local, Go Global',
            'client'   => 'ACCA',
            'industry' => 'Education',
            'excerpt'  => 'Brand campaign and TVC for ACCA Nepal, promoting global-standard qualification through local learning partners.',
            'challenge' => 'ACCA needed to communicate that Nepali students could pursue an internationally recognized qualification without leaving home, through its network of Gold Approved Learning Partners.',
            'solution'  => 'Glitch Tech developed the "Stay Local, Go Global" campaign line, produced supporting social creative anchored in Nepali imagery (prayer wheels, paragliding over the hills), and a "Freedom" TVC directing viewers to ACCA\'s enrollment site.',
            'results_headline' => '',
            'results_stats' => [],
        ],
        [
            'title'    => 'Roaming Nepal — Website Design & Development',
            'client'   => 'Roaming Nepal Travel & Tours',
            'industry' => 'Travel & Tourism',
            'excerpt'  => 'Full website design and development for Roaming Nepal, including a live flight search and booking interface.',
            'challenge' => 'Roaming Nepal needed a travel agency website that could handle real flight search — origin, destination, dates, and nationality — while representing their brand as a full-service travel and tours operator.',
            'solution'  => 'Glitch Tech designed and developed roamingnepal.com, including the flight search module, About/Contact/Destinations/Blog pages, and ongoing website maintenance.',
            'results_headline' => '',
            'results_stats' => [],
        ],
        [
            'title'    => 'No Minimum Order Campaign',
            'client'   => 'Foodmandu',
            'industry' => 'Tech & IT',
            'excerpt'  => 'Social campaign announcing the removal of Foodmandu\'s Rs. 500 minimum order requirement.',
            'challenge' => "Foodmandu needed to clearly communicate a policy change — removing the Rs. 500 minimum order threshold — in a way that felt like good news, not fine print.",
            'solution'  => 'Glitch Tech built the "Now, No More Minimum Order!" campaign creative, translating the policy change into simple bilingual messaging ("सानो भोक होस् या ठुलो भोक") paired with product photography, alongside moment-driven organic content like the "Guess whose order is this?" engagement post.',
            'results_headline' => '',
            'results_stats' => [],
        ],
        [
            'title'    => 'City Cargo Franchise & Delivery Partner Recruitment',
            'client'   => 'Upaya',
            'industry' => 'Tech & IT / Logistics',
            'excerpt'  => 'Franchise and delivery-partner recruitment campaign for Upaya City Cargo, winner of Best Startup of the Year 2021.',
            'challenge' => 'Upaya City Cargo needed to simultaneously recruit franchise owners nationwide and delivery partners (bike, scooter, and truck operators) to scale its logistics network.',
            'solution'  => 'Glitch Tech ran a dual-track social campaign — one arm promoting franchise ownership across Nepal, the other recruiting delivery partners with a "own your time" message — plus app-download promo codes for first-time users.',
            'results_headline' => '',
            'results_stats' => [
                [ 'num' => '2021', 'label' => 'Best Startup of the Year' ],
            ],
        ],
        [
            'title'    => 'Dharahara Tower Launch Campaign',
            'client'   => 'Brihat Group',
            'industry' => 'Real Estate',
            'excerpt'  => 'Handover and sales campaign for Brihat\'s Dharahara Tower residential development.',
            'challenge' => 'Brihat needed to drive final-unit sales and communicate handover-readiness for Dharahara Tower, located two minutes from the historic Dharahara tower.',
            'solution'  => 'Glitch Tech produced the "Ready to Be Handovered" and "Own Now" campaign creative, highlighting proximity to the historic landmark and limited remaining units.',
            'results_headline' => '',
            'results_stats' => [],
        ],
    ];

    $created = 0;
    foreach ( $case_studies as $cs ) {
        $existing = get_page_by_title( $cs['title'], OBJECT, 'case_study' );
        if ( $existing ) continue;

        $post_id = wp_insert_post( [
            'post_type'    => 'case_study',
            'post_title'   => wp_strip_all_tags( $cs['title'] ),
            'post_excerpt' => $cs['excerpt'],
            'post_content' => '',
            'post_status'  => 'publish',
        ] );

        if ( is_wp_error( $post_id ) || ! $post_id ) continue;

        update_post_meta( $post_id, '_gt_client',            $cs['client'] );
        update_post_meta( $post_id, '_gt_industry',          $cs['industry'] );
        update_post_meta( $post_id, '_gt_challenge',         $cs['challenge'] );
        update_post_meta( $post_id, '_gt_solution',          $cs['solution'] );
        update_post_meta( $post_id, '_gt_results_headline',  $cs['results_headline'] );
        if ( ! empty( $cs['results_stats'] ) ) {
            update_post_meta( $post_id, '_gt_results_stats', wp_json_encode( $cs['results_stats'] ) );
        }

        if ( taxonomy_exists( 'industry' ) ) {
            wp_set_object_terms( $post_id, $cs['industry'], 'industry' );
        }

        $created++;
    }

    // =========================================================
    // BLOG POSTS — genuine expertise content, structured for AEO
    // (H2 questions + direct answers) so AI answer engines can
    // extract and cite them. No fabricated client results here.
    // =========================================================
    $blog_posts = [
        [
            'title'   => 'How to Choose a Digital Marketing Agency in Nepal (2026 Guide)',
            'excerpt' => 'What to actually check before hiring a digital marketing agency in Nepal — beyond the pitch deck.',
            'content' => "<h2>What should you look for in a digital marketing agency in Nepal?</h2>\n<p>Four things matter more than a polished pitch deck: whether the agency reports real numbers (not just \"engagement\"), whether they've worked across more than one industry, whether their own strategy is research-based rather than copy-paste, and whether they treat your account as a long-term partnership rather than a monthly invoice.</p>\n\n<h2>How do you verify an agency's track record in Nepal?</h2>\n<p>Ask for named client work, not anonymized \"case studies.\" A credible agency operating in Nepal for several years should be able to point to real, named campaigns — government bodies, education institutions, healthcare providers, and private businesses — not just screenshots with the client's name blurred out.</p>\n\n<h2>Should the agency specialize or offer everything?</h2>\n<p>Full-service isn't automatically better, but fragmented service (marketing from one vendor, SEO from another, dev from a freelancer) creates coordination overhead that slows everything down. Agencies that run social media, content production, SEO, and web/app development under one roof can move faster because there's no handoff friction between strategy and execution.</p>\n\n<h2>What's a reasonable question to ask about reporting?</h2>\n<p>Ask exactly what a monthly report will contain before signing anything. \"Direct, analyzed, and decisive\" reporting — real stats, trend comparisons against your own past performance and industry benchmarks, and a recommendation for what to do next — is the baseline, not a premium add-on.</p>",
            'category' => 'Digital Marketing',
        ],
        [
            'title'   => 'Website Development Cost in Nepal: What Actually Goes Into the Price',
            'excerpt' => 'A breakdown of what drives website and web app pricing in Nepal, beyond a flat quote.',
            'content' => "<h2>Why do website quotes vary so much in Nepal?</h2>\n<p>The spread usually comes down to three variables: whether the site is templated or custom-built, whether it needs backend functionality (booking systems, payment integration, user accounts) versus a static brochure site, and whether ongoing maintenance is included or billed separately after launch.</p>\n\n<h2>What's the difference between a template site and a custom build?</h2>\n<p>A template site reuses an existing design/theme with your content dropped in — faster and cheaper, but limited in what it can do. A custom build, like a flight-search travel platform or a booking system, is architected around your specific business logic from the ground up, which costs more upfront but avoids hitting a wall later when you need a feature the template can't support.</p>\n\n<h2>Does app development cost more than a website?</h2>\n<p>Generally yes, and it depends heavily on type: utility-based apps (a tool that does one job well), information-based apps (content/catalog-driven), and requirement-based apps (built around a specific business workflow) all carry different complexity and cost profiles. A simple utility app can cost less than a complex custom website with a booking engine — it's about scope, not the website-vs-app label.</p>\n\n<h2>What should be included in a website maintenance agreement?</h2>\n<p>At minimum: security updates, uptime monitoring, backups, and a response window for fixing anything that breaks. A site that's \"launched and forgotten\" degrades — plugins go out of date, security patches get missed, and small bugs compound.</p>",
            'category' => 'Web Development',
        ],
        [
            'title'   => 'SEO for Nepali Businesses: A Practical, No-Fluff Guide',
            'excerpt' => 'The concrete SEO steps that actually move rankings for businesses operating in Nepal.',
            'content' => "<h2>What does SEO actually involve, in practice?</h2>\n<p>Three layers: technical SEO (making sure Google can crawl and understand your site — fast load times, proper site structure, no broken links), on-page SEO (matching your content to what people actually search for), and off-page SEO (backlinks and mentions from other credible sites, which signal trust to search engines).</p>\n\n<h2>How important is keyword research specifically for the Nepali market?</h2>\n<p>Very. Search behavior in Nepal often mixes English and Nepali terms, and local intent matters — someone searching \"digital marketing agency near me\" from Kathmandu has different intent than someone searching a generic global term. Research targeted at Nepal-specific search patterns finds opportunities that generic global keyword tools miss.</p>\n\n<h2>How long does SEO take to show results?</h2>\n<p>Realistically, 3–6 months for meaningful organic ranking movement on competitive terms. Anyone promising first-page rankings in two weeks is either targeting zero-competition long-tail terms or overselling. Backlink building and content authority compound over time — there's no shortcut that doesn't risk a Google penalty.</p>\n\n<h2>What should an SEO report actually contain?</h2>\n<p>Keyword ranking positions over time, organic traffic trends, backlink growth, and — critically — a comparison against where you started, not just a snapshot. Numbers without a baseline don't tell you if the work is actually moving anything.</p>",
            'category' => 'SEO',
        ],
        [
            'title'   => 'What Is AEO (Answer Engine Optimization) — and Why Nepali Brands Need It Now',
            'excerpt' => 'SEO gets you found on Google. AEO gets you cited by ChatGPT, Perplexity, and Google AI Overviews. Here\'s the difference.',
            'content' => "<h2>What is Answer Engine Optimization (AEO)?</h2>\n<p>AEO is the practice of structuring content so AI systems — ChatGPT, Perplexity, Google AI Overviews, Claude — can directly extract, understand, and cite it when answering a user's question. Where SEO optimizes for a ranked list of blue links, AEO optimizes for being the actual sentence an AI assistant reads back to someone.</p>\n\n<h2>How is AEO different from traditional SEO?</h2>\n<p>Traditional SEO rewards keyword relevance and backlink authority to rank in a list a human then clicks through. AEO rewards content that answers a specific question clearly and completely in a self-contained block — a direct answer, a defined term, a short list — because that's the format AI systems extract and quote. A page can rank #1 on Google and still never get cited by an AI answer engine if its content isn't structured to be lifted cleanly.</p>\n\n<h2>What is GEO (Generative Engine Optimization)?</h2>\n<p>GEO is closely related to AEO — it's the broader discipline of optimizing content specifically for generative AI systems, including how those systems discover, trust, and synthesize information from a site into a generated response, not just a single extracted answer.</p>\n\n<h2>Why does this matter for a business in Nepal specifically?</h2>\n<p>As more people ask AI assistants \"best digital marketing agency in Nepal\" or \"how much does a website cost in Nepal\" instead of typing that into Google, businesses that haven't structured their content for extraction simply don't exist in that answer — regardless of how good their Google ranking is. Early movers in a market like Nepal, where AEO-specific content is still rare, have an outsized advantage.</p>\n\n<h2>How do you actually optimize for AEO?</h2>\n<p>Structure content as direct question-and-answer pairs, keep answers self-contained (a reader — or an AI — shouldn't need the rest of the page to understand one answer), use structured data (FAQ schema, Article schema) so machines can parse intent, and answer the actual question a real person would type, not a keyword-stuffed variant of it.</p>",
            'category' => 'SEO',
        ],
    ];

    $blog_created = 0;
    foreach ( $blog_posts as $bp ) {
        if ( get_page_by_title( $bp['title'], OBJECT, 'post' ) ) continue;

        $post_id = wp_insert_post( [
            'post_type'    => 'post',
            'post_title'   => wp_strip_all_tags( $bp['title'] ),
            'post_excerpt' => $bp['excerpt'],
            'post_content' => $bp['content'],
            'post_status'  => 'publish',
        ] );

        if ( is_wp_error( $post_id ) || ! $post_id ) continue;

        wp_set_post_categories( $post_id, [ get_cat_ID( $bp['category'] ) ?: wp_create_category( $bp['category'] ) ] );
        $blog_created++;
    }

    update_option( 'gt_seed_content_done', 1 );
    wp_die( "Seed complete. Created {$created} case studies and {$blog_created} blog posts. You can now delete inc/seed-content.php." );
} );
