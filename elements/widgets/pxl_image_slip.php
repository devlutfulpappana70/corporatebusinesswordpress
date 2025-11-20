<?php
pxl_add_custom_widget(
    array(
        'name' => 'pxl_image_slip',
        'title' => esc_html__('BR Image Slip', 'americ'),
        'icon' => 'eicon-image',
        'categories' => array('pxltheme-core'),
        'scripts' => array(
            'gsap',
            'pxl-scroll-trigger',
            'pxl-splitText',
            'elementor-waypoints',
            'jquery-numerator',
            'pxl-counter',
            'pxl-counter-slide',
            'americ-counter',
        ),
        'params' => array(
            'sections' => array(
                array(
                    'name' => 'section_content',
                    'label' => esc_html__('Content', 'americ'),
                    'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                    'controls' => array(
                        array(
                            'name' => 'image_slip',
                            'label' => esc_html__('Image Slip', 'americ'),
                            'type' => \Elementor\Controls_Manager::REPEATER,
                            'controls' => array(
                                array(
                                    'name' => 'image',
                                    'label' => esc_html__('Image', 'americ' ),
                                    'type' => \Elementor\Controls_Manager::MEDIA,
                                ),
                                array(
                                    'name' => 'counter_number',
                                    'label' => esc_html__('Counter Number', 'americ'),
                                    'type' => \Elementor\Controls_Manager::NUMBER,
                                    'default' => 100,
                                ),
                                array(
                                    'name' => 'counter_suffix',
                                    'label' => esc_html__('Counter Suffix', 'americ'),
                                    'type' => \Elementor\Controls_Manager::TEXT,
                                    'default' => '',
                                ),
                                array(
                                    'name' => 'title',
                                    'label' => esc_html__('Title', 'americ'),
                                    'type' => \Elementor\Controls_Manager::TEXT,
                                    'label_block' => true,
                                ),
                            ),
                            'title_field' => '{{{ title }}}',
                        ),
                        array(
                            'name' => 'wg_heading',
                            'label' => esc_html__('Widget Heading', 'americ' ),
                            'type' => \Elementor\Controls_Manager::TEXT,
                        ),
                        array(
                            'name' => 'wg_heading_lv2',
                            'label' => esc_html__('Widget Heading Lv2', 'americ' ),
                            'type' => \Elementor\Controls_Manager::TEXT,
                        ),
                        array(
                            'name' => 'wg_desc',
                            'label' => esc_html__('Widget Description', 'americ' ),
                            'type' => \Elementor\Controls_Manager::TEXT,
                        ),
                        array(
                            'name' => 'wg_btn_text',
                            'label' => esc_html__('Widget Button Text', 'americ' ),
                            'type' => \Elementor\Controls_Manager::TEXT,
                        ),
                        array(
                            'name' => 'wg_btn_link',
                            'label' => esc_html__('Widget Button Link', 'americ'),
                            'type' => \Elementor\Controls_Manager::URL,
                            'label_block' => true,
                        ),
                    ),
                ),
                array(
                    'name' => 'section_animate',
                    'label' => esc_html__('Animate', 'americ' ),
                    'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                    'controls' => array(
                        array(
                            'name' => 'pxl_animate',
                            'label' => esc_html__('Animate Meta', 'americ' ),
                            'type' => \Elementor\Controls_Manager::SELECT,
                            'options' => americ_widget_animate(),
                            'default' => '',
                        ),
                        array(
                            'name' => 'pxl_animate_delay',
                            'label' => esc_html__('Animate Delay Meta', 'americ' ),
                            'type' => \Elementor\Controls_Manager::TEXT,
                            'default' => '0',
                            'description' => 'Enter number. Default 0ms',
                        ),
                        array(
                            'name' => 'pxl_animate2',
                            'label' => esc_html__('Animate Meta2', 'americ' ),
                            'type' => \Elementor\Controls_Manager::SELECT,
                            'options' => americ_widget_animate(),
                            'default' => '',
                        ),
                        array(
                            'name' => 'pxl_animate_delay2',
                            'label' => esc_html__('Animate Delay Meta2', 'americ' ),
                            'type' => \Elementor\Controls_Manager::TEXT,
                            'default' => '0',
                            'description' => 'Enter number. Default 0ms',
                        ),
                    ),
                ),
            ),
        ),
    ),
    americ_get_class_widget_path()
);