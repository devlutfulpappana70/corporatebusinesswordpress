<?php
if ( ! empty( $settings['link_box']['url'] ) ) {
    $widget->add_render_attribute( 'link', 'href', $settings['link_box']['url'] );

    if ( $settings['link_box']['is_external'] ) {
        $widget->add_render_attribute( 'link', 'target', '_blank' );
    }

    if ( $settings['link_box']['nofollow'] ) {
        $widget->add_render_attribute( 'link', 'rel', 'nofollow' );
    }
}
?>
<div class="pxl-banner-box pxl-banner-box3">
    <div class="pxl-box-inner <?php echo esc_attr($settings['pxl_animate']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate']); ?>ms">
        <a class="pxl-link" <?php pxl_print_html($widget->get_render_attribute_string( 'link' )); ?>></a>
        <?php if(!empty($settings['image']['id'])) : 
            $image_size = !empty($settings['img_size']) ? $settings['img_size'] : 'full'; 
            $img = pxl_get_image_by_size( array(
                'attach_id'  => $settings['image']['id'],
                'thumb_size' => $image_size,
            ));
            $thumbnail = $img['thumbnail'];
            ?>
            <div class="pxl-item--imgprimary">
                <?php echo pxl_print_html($thumbnail); ?>
            </div>
            <div class="pxl-item-heading">
                <?php echo esc_attr($settings['title_heading']); ?>
            </div>
        <?php endif; ?>
    </div>
</div>