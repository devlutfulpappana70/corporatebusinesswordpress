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
<div class="pxl-team-single pxl-team-single1">
	<div class="pxl-meta-inner">
		<div class="row pxl-team-lv1">
			<div class="col-7 pxl-item-layout1 <?php echo esc_attr($settings['pxl_animate']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">
				<?php if(!empty($settings['image']['id'])) : 
					$image_size = !empty($settings['img_size']) ? $settings['img_size'] : '960x599'; 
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
			<div class="col-5 pxl-item-layout2 <?php echo esc_attr($settings['pxl_animate2']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay2']); ?>ms">
				<div class="pxl-inner-layout2">
					<div class="pxl-inner-title">
						<h3 class="pxl-item-heading"><?php echo esc_attr($settings['title_heading']); ?></h3>
						<div class="pxl-sub-title">
							<?php echo esc_attr($settings['sub_title']); ?>
						</div>
					</div>

					<?php
					if(isset($settings['progressbar']) && !empty($settings['progressbar'])): ?>
					    <div class="pxl-progressbar pxl-progressbar-1">
					        <?php foreach ($settings['progressbar'] as $key => $progressbar): ?>
					            <div class="pxl--item">
					                <div class="pxl--meta pxl-flex-middle">
					                    <h5 class="pxl--title pxl-flex-grow el-empty pxl-mr-20"><?php echo pxl_print_html($progressbar['title']); ?></h5>
					                    <div class="pxl--percentage"><?php echo esc_attr($progressbar['percent']['size']); ?>%</div>
					                </div>
					                <div class="pxl-progressbar--wrap">
					                    <div class="pxl--progressbar" role="progressbar" data-valuetransitiongoal="<?php echo esc_attr($progressbar['percent']['size']); ?>"></div>
					                </div>
					            </div>
					        <?php endforeach; ?>
					    </div>
					<?php endif; ?>
					<?php if(!empty($settings['button_text'])) : ?>
			            <div class="pxl-item--button">
			                <a class="btn pxl-btn-effect5" <?php pxl_print_html($widget->get_render_attribute_string( 'button' )); ?>><?php echo esc_attr($settings['button_text']); ?></a>
			            </div>
			        <?php endif; ?>
				</div>
			</div>    
		</div>
	</div>
</div>