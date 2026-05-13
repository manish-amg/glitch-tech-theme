<?php
/**
 * Glitch Tech — Custom Admin Dashboard & Leads Management
 *
 * @package GlitchTech
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// =========================================================
// DASHBOARD WIDGET
// =========================================================
function gt_register_dashboard_widgets() {
    wp_add_dashboard_widget( 'gt_overview', 'Glitch Tech Overview', 'gt_dashboard_widget' );
}
add_action( 'wp_dashboard_setup', 'gt_register_dashboard_widgets' );

function gt_dashboard_widget() {
    global $wpdb;
    if ( ! current_user_can( 'manage_options' ) ) return;

    $leads_count      = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}gt_leads" );
    $onboarding_count = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}gt_onboarding" );
    $recent_leads     = $wpdb->get_results( "SELECT name, email, service, created_at FROM {$wpdb->prefix}gt_leads ORDER BY created_at DESC LIMIT 5" );
    ?>
    <style>
        #gt_overview .gt-dash-stats{display:flex;gap:16px;margin-bottom:16px;}
        #gt_overview .gt-dash-stat{background:#111;border:1px solid #222;border-radius:6px;padding:12px 16px;flex:1;text-align:center;}
        #gt_overview .gt-dash-stat strong{display:block;font-size:24px;color:#FF3B3B;font-family:monospace;}
        #gt_overview .gt-dash-stat span{font-size:11px;color:#888;text-transform:uppercase;letter-spacing:1px;}
        #gt_overview table{width:100%;border-collapse:collapse;font-size:12px;}
        #gt_overview table th{background:#111;color:#888;padding:6px 8px;text-align:left;border-bottom:1px solid #222;}
        #gt_overview table td{padding:6px 8px;border-bottom:1px solid #1a1a1a;color:#ccc;}
        #gt_overview .gt-dash-links{margin-top:12px;display:flex;gap:8px;flex-wrap:wrap;}
        #gt_overview .gt-dash-links a{background:#FF3B3B;color:#fff;padding:6px 12px;border-radius:4px;text-decoration:none;font-size:12px;font-weight:600;}
        #gt_overview .gt-dash-links a:hover{background:#cc2222;}
    </style>
    <div class="gt-dash-stats">
        <div class="gt-dash-stat"><strong><?php echo esc_html( $leads_count ); ?></strong><span><?php esc_html_e( 'Total Leads', 'glitch-tech' ); ?></span></div>
        <div class="gt-dash-stat"><strong><?php echo esc_html( $onboarding_count ); ?></strong><span><?php esc_html_e( 'Onboarding Briefs', 'glitch-tech' ); ?></span></div>
    </div>
    <?php if ( $recent_leads ) : ?>
    <table>
        <thead><tr>
            <th><?php esc_html_e( 'Name', 'glitch-tech' ); ?></th>
            <th><?php esc_html_e( 'Email', 'glitch-tech' ); ?></th>
            <th><?php esc_html_e( 'Service', 'glitch-tech' ); ?></th>
            <th><?php esc_html_e( 'Date', 'glitch-tech' ); ?></th>
        </tr></thead>
        <tbody>
        <?php foreach ( $recent_leads as $lead ) : ?>
            <tr>
                <td><?php echo esc_html( $lead->name ); ?></td>
                <td><?php echo esc_html( $lead->email ); ?></td>
                <td><?php echo esc_html( $lead->service ); ?></td>
                <td><?php echo esc_html( gmdate( 'M d, Y', strtotime( $lead->created_at ) ) ); ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
    <div class="gt-dash-links">
        <a href="<?php echo esc_url( admin_url( 'admin.php?page=gt-leads' ) ); ?>"><?php esc_html_e( 'View All Leads', 'glitch-tech' ); ?></a>
        <a href="<?php echo esc_url( admin_url( 'admin.php?page=gt-leads&gt_export=1' ) ); ?>"><?php esc_html_e( 'Export CSV', 'glitch-tech' ); ?></a>
        <a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=portfolio' ) ); ?>"><?php esc_html_e( 'Add Portfolio Item', 'glitch-tech' ); ?></a>
        <a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=case_study' ) ); ?>"><?php esc_html_e( 'Add Case Study', 'glitch-tech' ); ?></a>
    </div>
    <?php
}

// =========================================================
// ADMIN MENU PAGES
// =========================================================
function gt_add_admin_pages() {
    add_menu_page(
        __( 'GT Leads', 'glitch-tech' ),
        __( 'GT Leads', 'glitch-tech' ),
        'manage_options',
        'gt-leads',
        'gt_leads_page',
        'dashicons-email-alt',
        30
    );
    add_submenu_page(
        'gt-leads',
        __( 'Onboarding Briefs', 'glitch-tech' ),
        __( 'Onboarding Briefs', 'glitch-tech' ),
        'manage_options',
        'gt-onboarding',
        'gt_onboarding_page'
    );
}
add_action( 'admin_menu', 'gt_add_admin_pages' );

// =========================================================
// ADMIN CSS
// =========================================================
function gt_admin_styles() {
    $screen = get_current_screen();
    if ( ! $screen || strpos( $screen->id, 'gt-leads' ) === false && strpos( $screen->id, 'gt-onboarding' ) === false ) return;
    echo '<style>
        body.toplevel_page_gt-leads,body.gt-leads_page_gt-onboarding{background:#0A0A0A !important;}
        .gt-admin-wrap{max-width:1200px;padding:20px 0;}
        .gt-admin-table{width:100%;border-collapse:collapse;background:#111;border-radius:8px;overflow:hidden;}
        .gt-admin-table th{background:#000;color:#888;padding:10px 14px;text-align:left;font-size:11px;letter-spacing:1px;text-transform:uppercase;font-family:monospace;}
        .gt-admin-table td{padding:10px 14px;border-bottom:1px solid #1a1a1a;color:#ccc;font-size:13px;}
        .gt-admin-table tr:hover td{background:#1a1a1a;}
        .gt-admin-table .gt-lead-delete{color:#FF3B3B;text-decoration:none;font-size:11px;}
        .gt-admin-table .gt-lead-delete:hover{text-decoration:underline;}
        .gt-admin-pagination{margin-top:16px;color:#888;font-size:13px;}
        .gt-admin-export{background:#FF3B3B;color:#fff;padding:6px 14px;border-radius:4px;text-decoration:none;font-size:13px;font-weight:600;display:inline-block;margin-bottom:16px;}
        .gt-admin-export:hover{background:#cc2222;color:#fff;}
    </style>';
}
add_action( 'admin_head', 'gt_admin_styles' );

// =========================================================
// LEADS PAGE
// =========================================================
function gt_leads_page() {
    global $wpdb;
    if ( ! current_user_can( 'manage_options' ) ) wp_die( esc_html__( 'Not allowed.', 'glitch-tech' ) );

    // Handle delete
    if ( isset( $_GET['gt_delete_lead'] ) ) {
        check_admin_referer( 'gt_delete_lead_' . absint( $_GET['gt_delete_lead'] ) );
        $wpdb->delete( $wpdb->prefix . 'gt_leads', [ 'id' => absint( $_GET['gt_delete_lead'] ) ] );
        echo '<div class="notice notice-success"><p>' . esc_html__( 'Lead deleted.', 'glitch-tech' ) . '</p></div>';
    }

    // Handle CSV export
    if ( isset( $_GET['gt_export'] ) ) {
        check_admin_referer( 'gt_export_leads' );
        $rows = $wpdb->get_results( "SELECT * FROM {$wpdb->prefix}gt_leads ORDER BY created_at DESC", ARRAY_A );
        header( 'Content-Type: text/csv' );
        header( 'Content-Disposition: attachment; filename="gt-leads-' . gmdate( 'Y-m-d' ) . '.csv"' );
        $out = fopen( 'php://output', 'w' );
        if ( $rows ) {
            fputcsv( $out, array_keys( $rows[0] ) );
            foreach ( $rows as $row ) fputcsv( $out, $row );
        }
        fclose( $out );
        exit;
    }

    // Pagination
    $per_page    = 20;
    $page        = max( 1, isset( $_GET['paged'] ) ? absint( $_GET['paged'] ) : 1 );
    $offset      = ( $page - 1 ) * $per_page;
    $total       = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}gt_leads" );
    $total_pages = ceil( $total / $per_page );
    $leads       = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}gt_leads ORDER BY created_at DESC LIMIT %d OFFSET %d", $per_page, $offset ) );
    ?>
    <div class="wrap gt-admin-wrap">
        <h1><?php esc_html_e( 'GT Leads', 'glitch-tech' ); ?> <span style="font-size:14px;color:#888;">(<?php echo esc_html( $total ); ?>)</span></h1>
        <a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin.php?page=gt-leads&gt_export=1' ), 'gt_export_leads' ) ); ?>" class="gt-admin-export"><?php esc_html_e( 'Export CSV', 'glitch-tech' ); ?></a>
        <table class="gt-admin-table">
            <thead><tr>
                <th>ID</th><th><?php esc_html_e( 'Name', 'glitch-tech' ); ?></th>
                <th><?php esc_html_e( 'Email', 'glitch-tech' ); ?></th>
                <th><?php esc_html_e( 'Phone', 'glitch-tech' ); ?></th>
                <th><?php esc_html_e( 'Company', 'glitch-tech' ); ?></th>
                <th><?php esc_html_e( 'Service', 'glitch-tech' ); ?></th>
                <th><?php esc_html_e( 'Budget', 'glitch-tech' ); ?></th>
                <th><?php esc_html_e( 'Date', 'glitch-tech' ); ?></th>
                <th></th>
            </tr></thead>
            <tbody>
            <?php if ( $leads ) : foreach ( $leads as $lead ) : ?>
                <tr>
                    <td><?php echo esc_html( $lead->id ); ?></td>
                    <td><?php echo esc_html( $lead->name ); ?></td>
                    <td><?php echo esc_html( $lead->email ); ?></td>
                    <td><?php echo esc_html( $lead->phone ); ?></td>
                    <td><?php echo esc_html( $lead->company ); ?></td>
                    <td><?php echo esc_html( $lead->service ); ?></td>
                    <td><?php echo esc_html( $lead->budget ); ?></td>
                    <td><?php echo esc_html( gmdate( 'M d, Y', strtotime( $lead->created_at ) ) ); ?></td>
                    <td><a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin.php?page=gt-leads&gt_delete_lead=' . $lead->id ), 'gt_delete_lead_' . $lead->id ) ); ?>" class="gt-lead-delete" onclick="return confirm('Delete this lead?')"><?php esc_html_e( 'Delete', 'glitch-tech' ); ?></a></td>
                </tr>
            <?php endforeach; else : ?>
                <tr><td colspan="9" style="text-align:center;color:#888;padding:32px;"><?php esc_html_e( 'No leads yet.', 'glitch-tech' ); ?></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
        <?php if ( $total_pages > 1 ) : ?>
        <div class="gt-admin-pagination">
            <?php
            echo paginate_links( [
                'base'    => add_query_arg( 'paged', '%#%' ),
                'format'  => '',
                'current' => $page,
                'total'   => $total_pages,
            ] );
            ?>
        </div>
        <?php endif; ?>
    </div>
    <?php
}

// =========================================================
// ONBOARDING PAGE
// =========================================================
function gt_onboarding_page() {
    global $wpdb;
    if ( ! current_user_can( 'manage_options' ) ) wp_die( esc_html__( 'Not allowed.', 'glitch-tech' ) );

    $per_page    = 20;
    $page        = max( 1, isset( $_GET['paged'] ) ? absint( $_GET['paged'] ) : 1 );
    $offset      = ( $page - 1 ) * $per_page;
    $total       = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}gt_onboarding" );
    $total_pages = ceil( $total / $per_page );
    $items       = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}gt_onboarding ORDER BY created_at DESC LIMIT %d OFFSET %d", $per_page, $offset ) );
    ?>
    <div class="wrap gt-admin-wrap">
        <h1><?php esc_html_e( 'Onboarding Briefs', 'glitch-tech' ); ?> <span style="font-size:14px;color:#888;">(<?php echo esc_html( $total ); ?>)</span></h1>
        <table class="gt-admin-table">
            <thead><tr>
                <th>ID</th><th><?php esc_html_e( 'Business', 'glitch-tech' ); ?></th>
                <th><?php esc_html_e( 'Industry', 'glitch-tech' ); ?></th>
                <th><?php esc_html_e( 'Service', 'glitch-tech' ); ?></th>
                <th><?php esc_html_e( 'Budget', 'glitch-tech' ); ?></th>
                <th><?php esc_html_e( 'Timeline', 'glitch-tech' ); ?></th>
                <th><?php esc_html_e( 'Status', 'glitch-tech' ); ?></th>
                <th><?php esc_html_e( 'Date', 'glitch-tech' ); ?></th>
            </tr></thead>
            <tbody>
            <?php if ( $items ) : foreach ( $items as $item ) : ?>
                <tr>
                    <td><?php echo esc_html( $item->id ); ?></td>
                    <td><?php echo esc_html( $item->business_name ); ?></td>
                    <td><?php echo esc_html( $item->industry ); ?></td>
                    <td><?php echo esc_html( $item->service_required ); ?></td>
                    <td><?php echo esc_html( $item->budget ); ?></td>
                    <td><?php echo esc_html( $item->timeline ); ?></td>
                    <td><span style="background:#1a1a1a;color:#00E5CC;padding:2px 8px;border-radius:3px;font-size:11px;font-family:monospace;"><?php echo esc_html( $item->status ); ?></span></td>
                    <td><?php echo esc_html( gmdate( 'M d, Y', strtotime( $item->created_at ) ) ); ?></td>
                </tr>
                <tr>
                    <td colspan="8" style="background:#0d0d0d;padding:12px 14px;">
                        <details style="cursor:pointer;">
                            <summary style="color:#888;font-size:12px;"><?php esc_html_e( 'View full details', 'glitch-tech' ); ?></summary>
                            <div style="margin-top:12px;display:grid;grid-template-columns:1fr 1fr;gap:8px;font-size:12px;">
                                <div><strong style="color:#888;"><?php esc_html_e( 'Goals:', 'glitch-tech' ); ?></strong> <span style="color:#ccc;"><?php echo esc_html( $item->goals ); ?></span></div>
                                <div><strong style="color:#888;"><?php esc_html_e( 'Audience:', 'glitch-tech' ); ?></strong> <span style="color:#ccc;"><?php echo esc_html( $item->target_audience ); ?></span></div>
                                <div><strong style="color:#888;"><?php esc_html_e( 'Website:', 'glitch-tech' ); ?></strong> <a href="<?php echo esc_url( $item->website ); ?>" target="_blank" style="color:#00E5CC;"><?php echo esc_html( $item->website ); ?></a></div>
                                <div><strong style="color:#888;"><?php esc_html_e( 'Location:', 'glitch-tech' ); ?></strong> <span style="color:#ccc;"><?php echo esc_html( $item->location ); ?></span></div>
                                <div><strong style="color:#888;"><?php esc_html_e( 'Brand Voice:', 'glitch-tech' ); ?></strong> <span style="color:#ccc;"><?php echo esc_html( $item->brand_voice ); ?></span></div>
                                <div><strong style="color:#888;"><?php esc_html_e( 'How Found:', 'glitch-tech' ); ?></strong> <span style="color:#ccc;"><?php echo esc_html( $item->how_found ); ?></span></div>
                            </div>
                        </details>
                    </td>
                </tr>
            <?php endforeach; else : ?>
                <tr><td colspan="8" style="text-align:center;color:#888;padding:32px;"><?php esc_html_e( 'No onboarding submissions yet.', 'glitch-tech' ); ?></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php
}
