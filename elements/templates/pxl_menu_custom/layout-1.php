<?php if(isset($settings['lists']) && !empty($settings['lists']) && count($settings['lists'])): ?>
    <div class="pxl-menu-custom pxl-menu-custom1 <?php echo esc_attr($settings['pxl_animate']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">
    	<ul class="pxl-menu-inner">
    		<?php foreach ($settings['lists'] as $key => $value):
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
	            <li class="pxl-item">
	                <a <?php echo implode( ' ', [ $link_attributes ] ); ?>>
	                	<span>
	                		<?php echo pxl_print_html($value['title'])?>
	                	</span>
	                </a>
	            </li>
	        <?php endforeach; ?>
    	</ul>
    </div>
<?php endif; ?>