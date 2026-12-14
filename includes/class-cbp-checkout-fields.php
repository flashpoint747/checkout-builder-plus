
<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class CBP_Checkout_Fields {

    public static function init() {

        add_filter('woocommerce_checkout_fields', array( __CLASS__, 'apply_field_settings' ), 9999 );

        add_action('wp_enqueue_scripts', array( __CLASS__, 'enqueue_checkout_script' ));
    }

    public static function get_billing_fields() {

        if ( ! function_exists( 'WC' ) ) {
            return array();
        }

        $checkout = WC()->checkout();

        if ( ! $checkout ) {
            return array();
        }

        return $checkout->get_checkout_fields( 'billing' );
    }

    
public static function apply_field_settings( $fields ) {

    $settings = get_option( 'cbp_field_settings', array() );

    if ( empty( $settings ) || ! isset( $fields['billing'] ) ) {
        return $fields;
    }

    foreach ( $settings as $key => $config ) {

        if ( ! isset( $fields['billing'][ $key ] ) ) {
            continue;
        }

        if ( isset( $config['enabled'] ) && ! $config['enabled'] ) {
            unset( $fields['billing'][ $key ] );
            continue;
        }

        if ( isset( $config['label'] ) ) {
            $fields['billing'][ $key ]['label'] =
                sanitize_text_field( $config['label'] );
        }

        if ( isset( $config['required'] ) ) {
            $fields['billing'][ $key ]['required'] =
                (bool) $config['required'];
        }
    }

    return $fields;
}


public static function enqueue_checkout_script() {

    if ( ! function_exists( 'is_checkout' ) || ! is_checkout() || is_order_received_page() ) {
        return;
    }

    $settings = get_option( 'cbp_field_settings', array() );

    if ( empty( $settings ) ) {
        return;
    }

    wp_register_script(
        'cbp-checkout-fields',
        false,
        array( 'jquery' ),
        '1.0.0',
        true
    );

    wp_enqueue_script( 'cbp-checkout-fields' );

    $script = <<<'JS'
(function($) {

    const settings = __CBP_SETTINGS__;

    function applyFieldSettings() {

        Object.keys(settings).forEach(function(key) {

            const config = settings[key];

            const field = document.getElementById(key + '_field');

            if (!field) {
                return;
            }

            // مخفی کردن فیلد غیرفعال
            if (config.enabled === false) {
                field.style.setProperty('display', 'none', 'important');
                return;
            }

            field.style.removeProperty('display');

            // تغییر عنوان فیلد
            const label = field.querySelector('label[for="' + key + '"]');

            if (label && typeof config.label === 'string') {

                const textNode = Array.from(label.childNodes).find(function(node) {
                    return node.nodeType === Node.TEXT_NODE;
                });

                if (textNode) {
                    textNode.nodeValue = config.label;
                } else {
                    label.insertBefore(
                        document.createTextNode(config.label),
                        label.firstChild
                    );
                }
            }

            // تغییر وضعیت اجباری بودن
            const required = config.required === true;

            const input = field.querySelector('input, select, textarea');

            if (input) {
                input.required = required;
                input.setAttribute('aria-required', required ? 'true' : 'false');
            }

            field.classList.toggle('validate-required', required);
            field.classList.toggle('validate-optional', !required);

            if (label) {

                label.querySelectorAll('.required, .optional').forEach(function(item) {
                    item.remove();
                });

                if (required) {

                    const marker = document.createElement('abbr');
                    marker.className = 'required';
                    marker.title = 'الزامی';
                    marker.textContent = '*';

                    label.appendChild(marker);

                } else {

                    const marker = document.createElement('span');
                    marker.className = 'optional';
                    marker.textContent = ' (اختیاری)';

                    label.appendChild(marker);
                }
            }

        });
    }

    // اجرای اولیه
    $(document).ready(applyFieldSettings);

    // اجرای مجدد بعد از بازسازی فرم توسط ووکامرس
    $(document.body).on('updated_checkout', function() {
        setTimeout(applyFieldSettings, 50);
    });

})(jQuery);
JS;

    $script = str_replace(
        '__CBP_SETTINGS__',
        wp_json_encode( $settings ),
        $script
    );

    wp_add_inline_script(
        'cbp-checkout-fields',
        $script,
        'after'
    );
}

}
