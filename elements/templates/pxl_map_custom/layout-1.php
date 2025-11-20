<div class="pxl-map-custom pxl-map-custom1">
	<div class="pxl-box-inner">
		<?php if(!empty($settings['map_image']['id'])) : 
			$image_size = !empty($settings['img_size']) ? $settings['img_size'] : 'full'; 
			$img = pxl_get_image_by_size( array(
				'attach_id'  => $settings['map_image']['id'],
				'thumb_size' => $image_size,
			));
			$thumbnail = $img['thumbnail'];
			?>
			<div class="pxl-item--img-map">
				<?php echo pxl_print_html($thumbnail); ?>
			</div>
		<?php endif; ?>
		<?php if(isset($settings['lists_map']) && !empty($settings['lists_map']) && count($settings['lists_map'])): ?>
		    <div class="pxl-list-map">
		    	<div class="pxl-item-list">
		    		<?php foreach ($settings['lists_map'] as $key => $value): 
			            $link_key = $widget->get_repeater_setting_key( 'link', 'value', $key );
			            if ( ! empty( $value['link']['url'] ) ) {
			                $widget->add_render_attribute( $link_key, 'href', $value['link']['url'] );

			                if ( $value['link']['is_external'] ) {
			                    $widget->add_render_attribute( $link_key, 'target', '_blank' );
			                }

			                if ( $value['link']['nofollow'] ) {
			                    $widget->add_render_attribute( $link_key, 'rel', 'nofollow' );
			                }
			            }
			            $link_attributes = $widget->get_render_attribute_string( $link_key ); ?>
			            <div class="pxl--item <?php echo esc_attr($settings['pxl_animate']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">
			                <a class="pxl-item--text" <?php echo implode( ' ', [ $link_attributes ] ); ?>>
	                            <span><?php echo pxl_print_html($value['text'])?></span>
	                        </a>
			            </div>
			        <?php endforeach; ?>
		    	</div>
		    </div>
		<?php endif; ?>
	</div>
</div>