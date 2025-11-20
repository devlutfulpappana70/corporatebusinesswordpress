<?php
if ( ! empty( $settings['button_link']['url'] ) ) {
    $widget->add_render_attribute( 'button', 'href', $settings['button_link']['url'] );

    if ( $settings['button_link']['is_external'] ) {
        $widget->add_render_attribute( 'button', 'target', '_blank' );
    }

    if ( $settings['button_link']['nofollow'] ) {
        $widget->add_render_attribute( 'button', 'rel', 'nofollow' );
    }
}
?>
<div class="pxl-pricing pxl-pricing1 <?php echo esc_attr($settings['pxl_animate'].' '.$settings['popular']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">
    <div class="pxl-content">
        <div class="pxl-item--meta">
            <div class="pxl-item-style">
                <div class="pxl-item--price">
                    <div class="pxl-price price-text">
                        <?php echo pxl_print_html($settings['price']); ?>
                    </div>
                    <div class="pxl-item--currency price-text"><?php echo pxl_print_html($settings['currency']); ?></div>
                </div>
                <div class="pxl-item--time el-empty"><?php echo pxl_print_html($settings['time']); ?></div>
            </div>
        </div>

        <div class="pxl-item-inner">
            <?php if(isset($settings['feature']) && !empty($settings['feature']) && count($settings['feature'])): ?>
                <div class="pxl-item--feature">
                    <?php foreach ($settings['feature'] as $key => $value): ?>
                        <div class="pxl-feature-list">
                            <div class="pxl-feature-text">
                                <?php echo pxl_print_html($value['feature_text'])?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <?php if(!empty($settings['button_text'])) : ?>
                <div class="pxl-item--button">
                    <a class="btn-shape-primary btn-flex" <?php pxl_print_html($widget->get_render_attribute_string( 'button' )); ?>>
                        <span class="pxl-mr-15"><?php echo esc_attr($settings['button_text']); ?></span>
                        <i aria-hidden="true" class="fal flaticon-right"></i>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>