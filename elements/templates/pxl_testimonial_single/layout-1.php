<?php
$html_id = pxl_get_element_id($settings);
$show_star = $widget->get_setting('show_star');
?>
<div class="pxl-testtiminial-single pxl-testtiminial-single1">
	<div class="pxl-item-inner <?php echo esc_attr($settings['style_inner']); ?> <?php echo esc_attr($settings['pxl_animate']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">
		<div class="pxl-testtiminial-meta">
			<div class="pxl-item-layout pxl-mr-40">
				<?php if(!empty($settings['image']['id'])) : 
					$image_size = !empty($settings['img_size']) ? $settings['img_size'] : '120x120'; 
					$img = pxl_get_image_by_size( array(
						'attach_id'  => $settings['image']['id'],
						'thumb_size' => $image_size,
					));
					$thumbnail = $img['thumbnail'];
					?>
					<div class="pxl-item--imgprimary">
						<?php echo pxl_print_html($thumbnail); ?>
					</div>
				<?php endif; ?>
			</div>
			<div class="pxl-inner-title">
				<?php if( $show_star == 'true' ) : ?>
					<div class="pxl-item--star pxl-item--<?php echo esc_attr($settings['star']); ?>-star">
	                    <i class="fa fa-star pxl-mr-10"></i>
	                    <i class="fa fa-star pxl-mr-10"></i>
	                    <i class="fa fa-star pxl-mr-10"></i>
	                    <i class="fa fa-star pxl-mr-10"></i>
	                    <i class="fa fa-star pxl-mr-10"></i>
	                </div>
				<?php endif; ?>
				<h3 class="pxl-item-heading"><?php echo esc_attr($settings['title_heading']); ?></h3>
				<div class="pxl-sub-title">
					<?php echo esc_attr($settings['sub_title']); ?>
				</div>
			</div>
		</div>
		<div class="pxl-item--desc">
            <?php echo pxl_print_html($settings['desc']); ?>
        </div>
	</div>
</div>