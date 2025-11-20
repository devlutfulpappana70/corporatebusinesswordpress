<?php
$widget->add_render_attribute( 'pxl_team_wrap', 'id', pxl_get_element_id($settings));
$widget->add_render_attribute( 'pxl_team_wrap', 'class', 'pxl-image-wg');
$widget->add_render_attribute( 'pxl_team_wrap', 'duration', '1');
if(!empty($settings['custom_style']))
    $widget->add_render_attribute( 'pxl_team_wrap', 'class', $settings['custom_style']);

if(!empty($settings['pxl_parallax'])){
    $parallax_settings = json_encode([
        $settings['pxl_parallax'] => $settings['parallax_value']
    ]);
    $widget->add_render_attribute( 'pxl_team_wrap', 'data-parallax', $parallax_settings );
}

$html_id = pxl_get_element_id($settings);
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
<div class="pxl-banner-box pxl-banner-box1">
    <div class="pxl-meta-inner">
        <div class="pxl-item-layout1 <?php echo esc_attr($settings['pxl_animate']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">
            <?php if(!empty($settings['image']['id'])) : 
                $image_size = !empty($settings['img_size']) ? $settings['img_size'] : '960x784'; 
                $img = pxl_get_image_by_size( array(
                    'attach_id'  => $settings['image']['id'],
                    'thumb_size' => $image_size,
                ));
                $thumbnail = $img['thumbnail'];
                ?>
                <div class="pxl-item--imgprimary">
                    <div <?php pxl_print_html($widget->get_render_attribute_string( 'pxl_team_wrap' )); ?>>
                        <?php echo pxl_print_html($thumbnail); ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <div class="pxl-item-layout2">
            <div class="pxl-divide--group  wow" data-wow-delay="120ms">
                <div class="pxl-item--divider pxl-divider--top"></div>
                <div class="pxl-item--divider pxl-divider--right"></div>
                <div class="pxl-item--divider pxl-divider--bottom"></div>
                <div class="pxl-item--divider pxl-divider--left"></div>
            </div>
            <div class="pxl-inner-layout2">
                <div class="pxl-inner-title">
                    <h3 class="pxl-item-heading <?php echo esc_attr($settings['pxl_animate2']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay2']); ?>ms">
                        <?php echo esc_attr($settings['title_heading']); ?></h3>
                    <div class="pxl-sub-title <?php echo esc_attr($settings['pxl_animate3']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay3']); ?>ms">
                        <?php echo esc_attr($settings['sub_title']); ?>
                    </div>
                </div>
                <?php if(!empty($settings['button_text'])) : ?>
                    <div class="pxl-item--button <?php echo esc_attr($settings['pxl_animate4']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay4']); ?>ms">
                        <a class="btn pxl-btn-effect5" <?php pxl_print_html($widget->get_render_attribute_string( 'button' )); ?>><?php echo esc_attr($settings['button_text']); ?></a>
                    </div>
                <?php endif; ?>
            </div>
        </div>    
    </div>
</div>