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
<div class="pxl-meta pxl-meta4">
	<div class="pxl-meta-inner <?php echo esc_attr($settings['pxl_animate']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">
		<div class="pxl-item">
            <div class="pxl-item--title <?php echo esc_attr($settings['pxl_animate2']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay2']); ?>ms">
                <?php echo esc_attr($settings['title']); ?>
            </div>
            <div class="pxl-item--desc <?php echo esc_attr($settings['pxl_animate3']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay3']); ?>ms">
                <?php echo esc_attr($settings['desc']); ?>
            </div>
            <?php if(!empty($settings['button_text'])) : ?>
	            <div class="pxl-item-button <?php echo esc_attr($settings['pxl_animate4']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay4']); ?>ms">
	            	<a class="btn-shape-primary btn-flex" <?php pxl_print_html($widget->get_render_attribute_string( 'button' )); ?>>
		            	<?php echo esc_attr($settings['button_text']); ?>
		            </a>
	            </div>
            <?php endif; ?>
        </div>
	</div>
</div>