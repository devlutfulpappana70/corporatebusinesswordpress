<?php 
if ( ! empty( $settings['video_link']['url'] ) ) {
    $widget->add_render_attribute( 'video_link', 'href', $settings['video_link']['url'] );

    if ( $settings['video_link']['is_external'] ) {
        $widget->add_render_attribute( 'video_link', 'target', '_blank' );
    }

    if ( $settings['video_link']['nofollow'] ) {
        $widget->add_render_attribute( 'video_link', 'rel', 'nofollow' );
    }
}
$html_id = pxl_get_element_id($settings); 
if($settings['button_effect'] == 'pxl-image-parallax') { wp_enqueue_script( 'pxl-parallax-move-mouse'); }
?>
<div id="<?php echo esc_attr($html_id) ?>" class="pxl-button-video pxl-button-video2 <?php if(!empty($settings['button_effect'])) { echo esc_attr($settings['button_effect']); } ?> <?php echo esc_attr($settings['style'].' '.$settings['pxl_animate']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms" <?php if($settings['button_effect'] == 'pxl-image-tilt') : ?>data-maxtilt="<?php echo esc_attr($settings['max_tilt']); ?>" data-speedtilt="<?php echo esc_attr($settings['speed_tilt']); ?>" data-perspectivetilt="<?php echo esc_attr($settings['perspective_tilt']); ?>"<?php endif; ?>>
    <div class="pxl-item--inner <?php if($settings['style'] == 'style-divider') : ?>wow<?php endif;?>" data-wow-delay="120ms">
        <div class="pxl-item--video pxl-item--image" data-parallax-value="<?php echo esc_attr($settings['parallax_value']); ?>">
            <?php if ( ! empty( $settings['video_link']['url'] ) ) { ?><a class="btn-video pxl-mr-38" <?php pxl_print_html($widget->get_render_attribute_string( 'video_link' )); ?>><?php } ?>
                <i class="caseicon-play1"></i>
                <svg class="pxl-scroll-progress-circle" viewBox="-1 -1 102 102">
                    <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" style="transition: stroke-dashoffset 300ms linear 0s; stroke-dasharray: 0, 1000; stroke-dashoffset: 0;"></path>
                </svg>
            <?php if ( ! empty( $settings['video_link']['url'] ) ) { ?></a><?php } ?>
            <div class="pxl-button-text"><?php echo esc_attr($settings['title']); ?></div>
        </div>
    </div>
</div>