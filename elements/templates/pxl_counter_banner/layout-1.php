<?php
$widget->add_render_attribute( 'counter', [
    'class' => 'pxl--counter-value '.$settings['effect'].'',
    'data-duration' => $settings['duration'],
    'data-startnumber' => $settings['starting_number'],
    'data-endnumber' => $settings['ending_number'],
    'data-to-value' => $settings['ending_number'],
    'data-delimiter' => $settings['thousand_separator_char'],
] );
?>
<div class="pxl-couner-banner pxl-couner-banner1 <?php echo esc_attr($settings['thousand_separator_char']); ?>">
	<div class="pxl-couner-inner <?php echo esc_attr($settings['pxl_animate']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">
		<div class="pxl-content">
			<?php if(!empty($settings['image']['id'])) : 
	            $image_size = !empty($settings['img_size']) ? $settings['img_size'] : 'full'; 
	            $img = pxl_get_image_by_size( array(
	                'attach_id'  => $settings['image']['id'],
	                'thumb_size' => $image_size,
	            ));
	            $thumbnail = $img['thumbnail'];
	            ?>
	            <div class="pxl-item--image">
	                <?php echo pxl_print_html($thumbnail); ?>
	            </div>
	        <?php endif; ?>
			<div class="pxl-item--title">
	            <?php echo esc_attr($settings['title']); ?>
	        </div>
	        <div class="pxl-item-counter">
	        	<span class="pxl-prefix">
	        		$
	        	</span>
	        	<span <?php pxl_print_html($widget->get_render_attribute_string( 'counter' )); ?>><?php echo esc_html($settings['starting_number']); ?></span>
	        </div>
	        <div class="pxl-item--desc">
	            <?php echo esc_attr($settings['desc']); ?>
	        </div>
		</div>
		<div class="pxl-inner-list">
			<?php if(isset($settings['lists']) && !empty($settings['lists']) && count($settings['lists'])):
	        $is_new = \Elementor\Icons_Manager::is_migration_allowed();?>
	    		<?php foreach ($settings['lists'] as $key => $value):
	    			$icon_image = isset($value['icon_image']) ? $value['icon_image'] : '';
		            $icon_type = isset($value['icon_type']) ? $value['icon_type'] : '';
		            $icon_key = $widget->get_repeater_setting_key( 'pxl_icon', 'icons', $key );
		            $widget->add_render_attribute( $icon_key, [
		                'class' => $value['pxl_icon'],
		                'aria-hidden' => 'true',
		            ] );
	    			?>
		            <div class="pxl-item <?php echo esc_attr($settings['pxl_animate2']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay2']); ?>ms">
		            	<?php if ( $icon_type == 'icon' && ! empty( $value['pxl_icon'] ) ) : ?>
		                    <div class="pxl-item--icon">
		                        <?php if ( $is_new ):
		                            \Elementor\Icons_Manager::render_icon( $value['pxl_icon'], [ 'aria-hidden' => 'true' ] );
		                        elseif(!empty($value['pxl_icon'])): ?>
		                            <i class="<?php echo esc_attr( $value['pxl_icon'] ); ?>" aria-hidden="true"></i>
		                        <?php endif; ?>
		                    </div>
		                <?php endif; ?>
		                <?php if ( $icon_type == 'image' && !empty($icon_image['id']) ) : 
		                    $img_icon  = pxl_get_image_by_size( array(
		                        'attach_id'  => $icon_image['id'],
		                        'thumb_size' => 'full',
		                    ) );
		                    $thumbnail_icon    = $img_icon['thumbnail']; ?>
		                    <div class="pxl-item--icon">
		                        <?php echo pxl_print_html($thumbnail_icon); ?>
		                    </div>
		                <?php endif; ?>
		                <div class="pxl-list-content">
		                	<div class="pxl-item--text">
			                    <?php echo pxl_print_html($value['text'])?>
			                </div>
			                <div class="pxl-item-sub">
			                	<div class="pxl-sub-title">
				                    <?php echo pxl_print_html($value['sub_title'])?>
				                </div>
			                </div>
		                </div>
		            </div>
		        <?php endforeach; ?>
	        <?php endif; ?>
		</div>
	</div>
</div>