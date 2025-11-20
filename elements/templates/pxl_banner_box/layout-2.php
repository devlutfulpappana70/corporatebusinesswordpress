<div class="pxl-banner-box pxl-banner-box2">
    <div class="pxl-meta-inner <?php echo esc_attr($settings['pxl_animate']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">
        <?php if ( $settings['icon_type'] == 'icon' && !empty($settings['pxl_icon']['value']) ) : ?>
            <div class="pxl-item--icon pxl-mr-20">
                <?php \Elementor\Icons_Manager::render_icon( $settings['pxl_icon'], [ 'aria-hidden' => 'true', 'class' => '' ], 'i' ); ?>
            </div>
        <?php endif; ?>
        <?php if ( $settings['icon_type'] == 'image' && !empty($settings['icon_image']['id']) ) : ?>
            <div class="pxl-item--icon pxl-mr-20">
                <?php $img_icon  = pxl_get_image_by_size( array(
                        'attach_id'  => $settings['icon_image']['id'],
                        'thumb_size' => '35x35',
                    ) );
                    $thumbnail_icon    = $img_icon['thumbnail'];
                ?>
                <?php echo pxl_print_html($thumbnail_icon);?>
            </div>
        <?php endif; ?>
        <div class="pxl-item-heading">
            <?php echo esc_attr($settings['title_heading']); ?>
        </div>
    </div>
</div>