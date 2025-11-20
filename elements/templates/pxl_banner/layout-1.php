<?php
$widget->add_render_attribute( 'pxl_banner_parallax', 'id', pxl_get_element_id($settings));
$widget->add_render_attribute( 'pxl_banner_parallax', 'class', 'pxl-image-wg');
$widget->add_render_attribute( 'pxl_banner_parallax', 'duration', '1');
if(!empty($settings['custom_style']))
    $widget->add_render_attribute( 'pxl_banner_parallax', 'class', $settings['custom_style']);

if(!empty($settings['pxl_parallax'])){
    $parallax_settings = json_encode([
        $settings['pxl_parallax'] => $settings['parallax_value']
    ]);
    $widget->add_render_attribute( 'pxl_banner_parallax', 'data-parallax', $parallax_settings );
}
?>
<div class="pxl-banner pxl-banner1">
	<div <?php pxl_print_html($widget->get_render_attribute_string( 'pxl_banner_parallax' )); ?>>
		<div class="pxl-box-inner <?php echo esc_attr($settings['pxl_animate_img1']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay_img1']); ?>ms">
			<?php if(!empty($settings['banner_image']['id'])) : 
				$image_size = !empty($settings['img_size']) ? $settings['img_size'] : '600x600'; 
				$img = pxl_get_image_by_size( array(
					'attach_id'  => $settings['banner_image']['id'],
					'thumb_size' => $image_size,
				));
				$thumbnail = $img['thumbnail'];
				?>
				<div class="pxl-item--imgprimary">
					<?php echo pxl_print_html($thumbnail); ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</div>