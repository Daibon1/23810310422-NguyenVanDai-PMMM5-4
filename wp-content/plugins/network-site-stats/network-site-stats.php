<?php
/*
Plugin Name: Network Site Stats
Description: Thống kê toàn bộ website trong WordPress Multisite
Version: 1.0
Author: Student
Network: true
*/

if (!defined('ABSPATH')) {
    exit;
}

/*
|--------------------------------------------------------------------------
| Kiểm tra Multisite
|--------------------------------------------------------------------------
*/
if (!is_multisite()) {
    return;
}

/*
|--------------------------------------------------------------------------
| Thêm Menu Network Admin
|--------------------------------------------------------------------------
*/
add_action('network_admin_menu', 'nss_register_menu');

function nss_register_menu()
{
    add_menu_page(
        'Network Site Stats',
        'Site Stats',
        'manage_network',
        'network-site-stats',
        'nss_render_admin_page',
        'dashicons-chart-bar',
        30
    );
}

/*
|--------------------------------------------------------------------------
| Load CSS Admin
|--------------------------------------------------------------------------
*/
add_action('admin_enqueue_scripts', 'nss_admin_styles');

function nss_admin_styles($hook)
{
    if ($hook !== 'toplevel_page_network-site-stats') {
        return;
    }

    wp_add_inline_style(
        'wp-admin',
        '
        .nss-card{
            background:#fff;
            padding:20px;
            border-radius:8px;
            box-shadow:0 2px 6px rgba(0,0,0,.08);
        }
        '
    );
}

/*
|--------------------------------------------------------------------------
| Hàm lấy dữ liệu Site
|--------------------------------------------------------------------------
*/
function nss_get_sites_data()
{
    $sites = get_sites();
    $data = [];

    foreach ($sites as $site) {

        switch_to_blog($site->blog_id);

        $blog_name = get_bloginfo('name');
        $site_url  = get_site_url();

        // Đếm bài viết publish
        $post_count = wp_count_posts()->publish;

        // Lấy bài viết mới nhất
        $latest_post = get_posts([
            'numberposts' => 1,
            'post_status' => 'publish'
        ]);

        $latest_date = 'No posts';

        if (!empty($latest_post)) {
            $latest_date = $latest_post[0]->post_date;
        }

        $data[] = [
            'id' => $site->blog_id,
            'name' => $blog_name,
            'url' => $site_url,
            'posts' => $post_count,
            'latest' => $latest_date
        ];

        restore_current_blog();
    }

    return $data;
}

/*
|--------------------------------------------------------------------------
| Trang Admin hiển thị thống kê
|--------------------------------------------------------------------------
*/
function nss_render_admin_page()
{
    if (!current_user_can('manage_network')) {
        return;
    }

    $sites = nss_get_sites_data();
?>

<div class="wrap">

    <h1>📊 Network Site Statistics</h1>

    <div class="nss-card">

        <table class="widefat striped">
            <thead>
                <tr>
                    <th>Site ID</th>
                    <th>Site Name</th>
                    <th>URL</th>
                    <th>Post Count</th>
                    <th>Latest Post</th>
                </tr>
            </thead>

            <tbody>

            <?php foreach ($sites as $site): ?>

                <tr>
                    <td><?php echo esc_html($site['id']); ?></td>

                    <td>
                        <strong><?php echo esc_html($site['name']); ?></strong>
                    </td>

                    <td>
                        <a href="<?php echo esc_url($site['url']); ?>" target="_blank">
                            <?php echo esc_html($site['url']); ?>
                        </a>
                    </td>

                    <td><?php echo esc_html($site['posts']); ?></td>

                    <td><?php echo esc_html($site['latest']); ?></td>
                </tr>

            <?php endforeach; ?>

            </tbody>
        </table>

    </div>

</div>

<?php
}