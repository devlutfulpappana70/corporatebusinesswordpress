<?php
$widget->add_render_attribute( 'counter', [
    'class' => 'pxl--counter-value '.$settings['effect'].'',
    'data-duration' => $settings['duration'],
    'data-startnumber' => $settings['starting_number'],
    'data-endnumber' => $settings['ending_number'],
    'data-to-value' => $settings['ending_number'],
    'data-delimiter' => $settings['thousand_separator_char'],
] );
$html_id = pxl_get_element_id($settings); 
if($settings['counter_effect'] == 'pxl-image-parallax') { wp_enqueue_script( 'pxl-parallax-move-mouse'); }
?>
<div id="<?php echo esc_attr($html_id) ?>" class="pxl-counter pxl-counter3 <?php if(!empty($settings['counter_effect'])) { echo esc_attr($settings['counter_effect']); } ?> <?php echo esc_attr($settings['thousand_separator_char'].' '.$settings['pxl_animate']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms" <?php if($settings['counter_effect'] == 'pxl-image-tilt') : ?>data-maxtilt="<?php echo esc_attr($settings['max_tilt']); ?>" data-speedtilt="<?php echo esc_attr($settings['speed_tilt']); ?>" data-perspectivetilt="<?php echo esc_attr($settings['perspective_tilt']); ?>"<?php endif; ?>>
    <div class="pxl--item-inner">
        <div class="pxl--counter-meta">
            <div class="pxl--counter-number pxl-item--image" data-parallax-value="<?php echo esc_attr($settings['parallax_value']); ?>">
                <div class="pxl-counter-meta">
                    <span <?php pxl_print_html($widget->get_render_attribute_string( 'counter' )); ?>><?php echo esc_html($settings['starting_number']); ?></span>
                    <?php if(!empty($settings['suffix'])) : ?>
                        <span class="pxl--counter-suffix"><?php echo pxl_print_html($settings['suffix']); ?></span>
                    <?php endif; ?>
                </div>
                <div class="pxl-item-content pxl-ml-65">
                    <?php if(!empty($settings['title'])) : ?>
                        <div class="pxl--item-title"><?php echo pxl_print_html($settings['title']); ?></div>
                    <?php endif; ?>
                    <div class="pxl-item--desc">
                        <?php echo esc_attr($settings['desc']); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>