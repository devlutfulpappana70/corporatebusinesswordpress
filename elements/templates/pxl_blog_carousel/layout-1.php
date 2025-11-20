<?php
$col_xs = $widget->get_setting('col_xs', '');
$col_sm = $widget->get_setting('col_sm', '');
$col_md = $widget->get_setting('col_md', '');
$col_lg = $widget->get_setting('col_lg', '');
$col_xl = $widget->get_setting('col_xl', '');
$col_xxl = $widget->get_setting('col_xxl', '');
if($col_xxl == 'inherit') {
    $col_xxl = $col_xl;
}
$slides_to_scroll = $widget->get_setting('slides_to_scroll', '');
$arrows = $widget->get_setting('arrows','false');  
$pagination = $widget->get_setting('pagination','false');
$pagination_type = $widget->get_setting('pagination_type','bullets');
$pause_on_hover = $widget->get_setting('pause_on_hover');
$autoplay = $widget->get_setting('autoplay', '');
$autoplay_speed = $widget->get_setting('autoplay_speed', '5000');
$infinite = $widget->get_setting('infinite','false');  
$speed = $widget->get_setting('speed', '500');
$opts = [
    'slide_direction'               => 'horizontal',
    'slide_percolumn'               => '1', 
    'slide_mode'                    => 'slide', 
    'slides_to_show'                => $col_xl,
    'slides_to_show_xxl'             => $col_xxl, 
    'slides_to_show_lg'             => $col_lg, 
    'slides_to_show_md'             => $col_md, 
    'slides_to_show_sm'             => $col_sm, 
    'slides_to_show_xs'             => $col_xs, 
    'slides_to_scroll'              => $slides_to_scroll,
    'arrow'                         => $arrows,
    'pagination'                    => $pagination,
    'pagination_type'               => $pagination_type,
    'autoplay'                      => $autoplay,
    'pause_on_hover'                => $pause_on_hover,
    'pause_on_interaction'          => 'true',
    'delay'                         => $autoplay_speed,
    'loop'                          => $infinite,
    'speed'                         => $speed,
];
$widget->add_render_attribute( 'carousel', [
    'class'         => 'pxl-swiper-container',
    'dir'           => is_rtl() ? 'rtl' : 'ltr',
    'data-settings' => wp_json_encode($opts)
]);
?>
<?php if(isset($settings['blog']) && !empty($settings['blog']) && count($settings['blog'])): 
    $image_size = !empty($settings['img_size']) ? $settings['img_size'] : '600x435'; ?>
    <div class="pxl-swiper-sliders pxl-blog-carousel pxl-blog-carousel1" <?php if($settings['drap']) : ?>data-cursor-drap="<?php echo esc_html('DRAG', 'americ'); ?>"<?php endif; ?>>
        <div class="pxl-carousel-inner">
            <div <?php pxl_print_html($widget->get_render_attribute_string( 'carousel' )); ?>>
                <div class="pxl-swiper-wrapper">
                    <?php foreach ($settings['blog'] as $key => $value):
                        $sub_title = isset($value['sub_title']) ? $value['sub_title'] : '';
                        $title = isset($value['title']) ? $value['title'] : '';
                        $image = isset($value['image']) ? $value['image'] : '';
                        $counter_number = isset($value['counter_number']) ? $value['counter_number'] : '';
                        $counter_suffix = isset($value['counter_suffix']) ? $value['counter_suffix'] : '';
                        $link_key = $widget->get_repeater_setting_key( 'item_link', 'value', $key );
                        ?>
                        <div class="pxl-swiper-slide">
                            <div class="pxl-item--inner <?php echo esc_attr($settings['pxl_animate']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">
                                <?php if(!empty($image['id'])) { 
                                    $img = pxl_get_image_by_size( array(
                                        'attach_id'  => $image['id'],
                                        'thumb_size' => $image_size,
                                        'class' => 'no-lazyload',
                                    ));
                                    $thumbnail = $img['thumbnail'];
                                    ?>
                                    <div class="pxl-item--image">
                                        <?php echo wp_kses_post($thumbnail); ?>
                                        <?php if ( ! empty( $value['item_link']['url'] ) ) {
                                            $widget->add_render_attribute( $link_key, 'href', $value['item_link']['url'] );

                                            if ( $value['item_link']['is_external'] ) {
                                                $widget->add_render_attribute( $link_key, 'target', '_blank' );
                                            }

                                            if ( $value['item_link']['nofollow'] ) {
                                                $widget->add_render_attribute( $link_key, 'rel', 'nofollow' );
                                            }
                                            $link_attributes = $widget->get_render_attribute_string( $link_key ); ?>
                                        <?php } ?>
                                    </div>
                                <?php } ?>
                                <div class="pxl-item-content">
                                    <div class="pxl-item--holder">
                                        <?php if(!empty($value['counter_number'])) : ?>
                                            <div class="pxl--counter-number pxl-counter pxl-mr-27">
                                                <span class="pxl--counter-value" data-duration="2000" data-to-value="<?php echo esc_attr($value['counter_number']); ?>" data-delimiter="">1</span>
                                                <span class="pxl--counter-suffix"><?php echo esc_attr($value['counter_suffix']); ?></span>
                                            </div>
                                        <?php endif; ?>
                                        <div class="pxl-sub-title">    
                                            <?php echo pxl_print_html($sub_title); ?>
                                        </div>
                                    </div>
                                    <div class="pxl-item--title">
                                        <a <?php echo implode( ' ', [ $link_attributes ] ); ?>>
                                            <?php echo pxl_print_html($title); ?>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <?php if($pagination !== 'false'): ?>
                <div class="pxl-swiper-dots style-1"></div>
            <?php endif; ?>

            <?php if($arrows !== 'false'): ?>
                <div class="pxl-swiper-arrow-wrap">
                    <div class="pxl-swiper-arrow pxl-swiper-arrow-prev"><i class="caseicon-angle-arrow-left rtl-icon"></i></div>
                    <div class="pxl-swiper-arrow pxl-swiper-arrow-next"><i class="caseicon-angle-arrow-right rtl-icon"></i></div>
                </div>
            <?php endif; ?>
            
        </div>
    </div>
<?php endif; ?>
