<?php
$html_id = pxl_get_element_id($settings);
$button_text = $widget->get_setting('button_text');

if ( ! empty( $settings['wg_btn_link']['url'] ) ) {
    $widget->add_render_attribute( 'button', 'href', $settings['wg_btn_link']['url'] );

    if ( $settings['wg_btn_link']['is_external'] ) {
        $widget->add_render_attribute( 'button', 'target', '_blank' );
    }

    if ( $settings['wg_btn_link']['nofollow'] ) {
        $widget->add_render_attribute( 'button', 'rel', 'nofollow' );
    }
}
if(isset($settings['image_slip']) && !empty($settings['image_slip']) && count($settings['image_slip'])):
$image_size = !empty($settings['img_size']) ? $settings['img_size'] : 'full'; ?>
    <div class="pxl-image-slip pxl-image-slip1">
        <div class="pxl-post-image-slip">
            <div class="pxl-post-image--track">
                <?php foreach ($settings['image_slip'] as $key => $value):
                    $title = isset($value['title']) ? $value['title'] : '';
                    $sub_title = isset($value['sub_title']) ? $value['sub_title'] : '';
                    $image = isset($value['image']) ? $value['image'] : '';
                    $counter_number = isset($value['counter_number']) ? $value['counter_number'] : '';
                    $counter_suffix = isset($value['counter_suffix']) ? $value['counter_suffix'] : '';
                    ?>
                    <div class="pxl-post-image--block pxl-post-block_<?php echo esc_attr($key+1); ?>">
                        <div class="pxl-post--image <?php echo esc_attr($settings['pxl_animate']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">
                            <?php if(!empty($image['id'])) { 
                                $img = pxl_get_image_by_size( array(
                                    'attach_id'  => $image['id'],
                                    'thumb_size' => $image_size,
                                    'class' => 'no-lazyload',
                                ));
                                $thumbnail = $img['thumbnail'];
                                ?>
                                <div class="pxl-item--imgprimary">
                                    <?php echo wp_kses_post($thumbnail); ?>
                                </div>
                            <?php } ?>
                            <div class="pxl-post-block--min pxl-post-min_<?php echo esc_attr($key+1); ?> pxl-inner-title <?php echo esc_attr($settings['pxl_animate2']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay2']); ?>ms">
                                <?php if(!empty($value['counter_number'])) : ?>
                                    <div class="pxl--counter-number pxl-counter pxl-mr-37">
                                        <span class="pxl--counter-value" data-duration="2000" data-to-value="<?php echo esc_attr($value['counter_number']); ?>" data-delimiter="">1</span>
                                        <span class="pxl--counter-suffix"><?php echo esc_attr($value['counter_suffix']); ?></span>
                                    </div>
                                <?php endif; ?>
                                <div class="pxl-item-heading"><?php echo pxl_print_html($title); ?></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php if(!empty($settings['wg_heading']) || $settings['wg_heading_lv2'] || $settings['wg_desc']) : ?>
            <div class="pxl-post-content">
                <div class="pxl-content--inner">
                    <div class="pxl-widget--title pxl-empty"><?php echo esc_attr($settings['wg_heading']); ?></div>
                    <div class="pxl-widget--title heading-lv2"><?php echo esc_attr($settings['wg_heading_lv2']); ?></div>
                    <div class="pxl-widget--desc pxl-empty"><?php echo esc_attr($settings['wg_desc']); ?></div>
                    <?php if(!empty($settings['wg_btn_text'])) : ?>
                        <div class="pxl-widget--button">
                            <a class="btn btn-text-parallax btn-outline-gradient" <?php pxl_print_html($widget->get_render_attribute_string( 'button' )); ?>>
                                <span class="pxl--btn-text"><?php echo esc_attr($settings['wg_btn_text']); ?></span>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>