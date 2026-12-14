<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class CBP_Admin {

    public function init() {

        add_action( 'admin_menu', array( $this, 'register_menu' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
        add_action('admin_post_cbp_save_field_settings', array( $this, 'save_field_settings' ));
    }

public function register_menu() {

    add_submenu_page(
        'woocommerce',
        'سفارشی ساز صورت حساب پلاس',
        'صورت حساب پلاس',
        'manage_woocommerce',
        'checkout-builder-plus',
        array( $this, 'render_page' )
    );
    }


public function render_page() {
    ?>

    <div class="wrap cbp-wrap">

        <h1>سفارشی‌ساز صورت‌حساب پلاس</h1>

        <div class="cbp-tabs">

            <button class="cbp-tab active" data-tab="cbp-fields">
                فیلدهای صورت‌حساب
            </button>

            <button class="cbp-tab" data-tab="cbp-design">
                طراحی ظاهری
            </button>

            <button class="cbp-tab" data-tab="cbp-layout">
                چیدمان صفحه
            </button>

            <button class="cbp-tab" data-tab="cbp-settings">
                تنظیمات عمومی
            </button>

        </div>

        <div class="cbp-content">

            <div id="cbp-fields" class="cbp-tab-content">

                <h2>فیلدهای صورت‌حساب</h2>

                <?php
                $fields = CBP_Checkout_Fields::get_billing_fields();
                $saved_settings = get_option( 'cbp_field_settings', array() );
                ?>

                <?php if ( isset( $_GET['cbp-saved'] ) && '1' === $_GET['cbp-saved'] ) : ?>
                    <div class="notice notice-success is-dismissible">
                        <p>تنظیمات با موفقیت ذخیره شد.</p>
                    </div>
                <?php endif; ?>

                <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">

                    <input type="hidden" name="action" value="cbp_save_field_settings">

                    <?php wp_nonce_field( 'cbp_save_fields' ); ?>

                    <table class="widefat striped">

                        <thead>
                            <tr>
                                <th>شناسه</th>
                                <th>عنوان فیلد</th>
                                <th>نمایش</th>
                                <th>اجباری</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ( $fields as $key => $field ) :

                                $saved = $saved_settings[ $key ] ?? array();

                                $label = $saved['label'] ?? ( $field['label'] ?? $key );
                                $enabled = $saved['enabled'] ?? true;
                                $required = $saved['required'] ?? ( $field['required'] ?? false );

                            ?>

                                <tr>

                                    <td><?php echo esc_html( $key ); ?></td>

                                    <td>
                                        <input
                                            type="text"
                                            name="cbp_fields[<?php echo esc_attr( $key ); ?>][label]"
                                            value="<?php echo esc_attr( $label ); ?>"
                                        >
                                    </td>

                                    <td>
                                        <input type="hidden"
                                            name="cbp_fields[<?php echo esc_attr( $key ); ?>][enabled]"
                                            value="0">

                                        <input type="checkbox"
                                            name="cbp_fields[<?php echo esc_attr( $key ); ?>][enabled]"
                                            value="1"
                                            <?php checked( $enabled ); ?>>
                                    </td>

                                    <td>
                                        <input type="hidden"
                                            name="cbp_fields[<?php echo esc_attr( $key ); ?>][required]"
                                            value="0">

                                        <input type="checkbox"
                                            name="cbp_fields[<?php echo esc_attr( $key ); ?>][required]"
                                            value="1"
                                            <?php checked( $required ); ?>>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                    <p>
                        <button type="submit" class="button button-primary">
                            ذخیره تغییرات
                        </button>
                    </p>

                </form>

            </div>

            <div id="cbp-design" class="cbp-tab-content" style="display:none;">
                <h2>طراحی ظاهری</h2>
                <p>تنظیم رنگ‌ها، فونت‌ها و دکمه‌ها.</p>
            </div>

            <div id="cbp-layout" class="cbp-tab-content" style="display:none;">
                <h2>چیدمان صفحه</h2>
                <p>مدیریت ساختار و ستون‌بندی صفحه.</p>
            </div>

            <div id="cbp-settings" class="cbp-tab-content" style="display:none;">
                <h2>تنظیمات عمومی</h2>
                <p>تنظیمات اصلی افزونه.</p>
            </div>

        </div>

    </div>

    <?php
}



    public function enqueue_assets( $hook ) {

        if ( 'woocommerce_page_checkout-builder-plus' !== $hook ) {
        return;
         }

        wp_enqueue_style(
        'cbp-admin',
        plugins_url( 'css/admin.css', __FILE__ ),
        array(),
        '1.0.0'
        );

         wp_enqueue_script(
         'cbp-admin',
         plugins_url( 'js/admin.js', __FILE__ ),
         array(),
         '1.0.0',
         true
         );
    }


public function save_field_settings() {

    if ( ! current_user_can( 'manage_woocommerce' ) ) {
        wp_die( 'دسترسی غیرمجاز' );
    }

    check_admin_referer( 'cbp_save_fields' );

    $fields = CBP_Checkout_Fields::get_billing_fields();
    $submitted = isset( $_POST['cbp_fields'] )
        ? wp_unslash( $_POST['cbp_fields'] )
        : array();

    $settings = array();

    foreach ( $fields as $key => $field ) {

        $data = isset( $submitted[ $key ] ) && is_array( $submitted[ $key ] )
            ? $submitted[ $key ]
            : array();

        $settings[ $key ] = array(
            'label' => isset( $data['label'] )
                ? sanitize_text_field( $data['label'] )
                : ( $field['label'] ?? $key ),

            'enabled' => isset( $data['enabled'] ) && '1' === $data['enabled'],

            'required' => isset( $data['required'] ) && '1' === $data['required'],
        );
    }

    update_option( 'cbp_field_settings', $settings );

    wp_safe_redirect(
        add_query_arg(
            array(
                'page' => 'checkout-builder-plus',
                'cbp-saved' => '1',
            ),
            admin_url( 'admin.php' )
        )
    );

    exit;
}

}