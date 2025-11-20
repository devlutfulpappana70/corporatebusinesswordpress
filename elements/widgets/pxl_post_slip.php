<?php
$pt_supports = ['portfolio'];
pxl_add_custom_widget(
    array(
        'name' => 'pxl_post_slip',
        'title' => esc_html__('BR Post Slip', 'americ' ),
        'icon' => 'eicon-posts-grid',
        'categories' => array('pxltheme-core'),
        'scripts'    => array(
            'gsap',
            'pxl-scroll-trigger',
            'pxl-splitText',
        ),
        'params' => array(
            'sections' => array(
                array(
                    'name'     => 'layout_section',
                    'label'    => esc_html__( 'Layout', 'americ' ),
                    'tab'      => 'layout',
                    'controls' => array_merge(
                        array(
                            array(
                                'name'     => 'post_type',
                                'label'    => esc_html__( 'Select Post Type', 'americ' ),
                                'type'     => 'select',
                                'multiple' => true,
                                'options'  => americ_get_post_type_options($pt_supports),
                                'default'  => 'portfolio'
                            ) 
                        ),
                        americ_get_post_slip_layout($pt_supports)
                    ),
                ),
                array(
                    'name' => 'section_source',
                    'label' => esc_html__('Source', 'americ' ),
                    'tab' => \Elementor\Controls_Manager::TAB_SETTINGS,
                    'controls' => array_merge(
                        array(
                            array(
                                'name'     => 'select_post_by',
                                'label'    => esc_html__( 'Select posts by', 'americ' ),
                                'type'     => 'select',
                                'multiple' => true,
                                'options'  => [
                                    'term_selected' => esc_html__( 'Terms selected', 'americ' ),
                                    'post_selected' => esc_html__( 'Posts selected ', 'americ' ),
                                ],
                                'default'  => 'term_selected'
                            ) 
                        ),
                        americ_get_grid_term_by_post_type($pt_supports, ['custom_condition' => ['select_post_by' => 'term_selected']]),
                        americ_get_grid_ids_by_post_type($pt_supports, ['custom_condition' => ['select_post_by' => 'post_selected']]),
                        array(
                            array(
                                'name' => 'orderby',
                                'label' => esc_html__('Order By', 'americ' ),
                                'type' => \Elementor\Controls_Manager::SELECT,
                                'default' => 'date',
                                'options' => [
                                    'date' => esc_html__('Date', 'americ' ),
                                    'ID' => esc_html__('ID', 'americ' ),
                                    'author' => esc_html__('Author', 'americ' ),
                                    'title' => esc_html__('Title', 'americ' ),
                                    'rand' => esc_html__('Random', 'americ' ),
                                ],
                            ),
                            array(
                                'name' => 'order',
                                'label' => esc_html__('Sort Order', 'americ' ),
                                'type' => \Elementor\Controls_Manager::SELECT,
                                'default' => 'desc',
                                'options' => [
                                    'desc' => esc_html__('Descending', 'americ' ),
                                    'asc' => esc_html__('Ascending', 'americ' ),
                                ],
                            ),
                            array(
                                'name' => 'limit',
                                'label' => esc_html__('Total items', 'americ' ),
                                'type' => \Elementor\Controls_Manager::NUMBER,
                                'default' => '6',
                            ),
                            array(
                                'name' => 'wg_heading',
                                'label' => esc_html__('Widget Heading', 'americ' ),
                                'type' => \Elementor\Controls_Manager::TEXT,
                            ),
                            array(
                                'name' => 'pxl_animate_h',
                                'label' => esc_html__('Heading Animate', 'americ' ),
                                'type' => \Elementor\Controls_Manager::SELECT,
                                'options' => americ_widget_animate_v2(),
                                'default' => '',
                            ),
                            array(
                                'name' => 'h_color',
                                'label' => esc_html__('Heading Color', 'americ' ),
                                'type' => \Elementor\Controls_Manager::COLOR,
                                'selectors' => [
                                    '{{WRAPPER}} .pxl-post-slip1 .pxl-post-content .pxl-widget--title' => 'color: {{VALUE}};',
                                ],
                            ),
                            array(
                                'name' => 'h_typography',
                                'label' => esc_html__('Heading Typography', 'americ' ),
                                'type' => \Elementor\Group_Control_Typography::get_type(),
                                'control_type' => 'group',
                                'selector' => '{{WRAPPER}} .pxl-post-slip1 .pxl-post-content .pxl-widget--title',
                            ),
                            array(
                                'name' => 'wg_desc',
                                'label' => esc_html__('Widget Description', 'americ' ),
                                'type' => \Elementor\Controls_Manager::TEXT,
                            ),
                            array(
                                'name' => 'd_color',
                                'label' => esc_html__('Description Color', 'americ' ),
                                'type' => \Elementor\Controls_Manager::COLOR,
                                'selectors' => [
                                    '{{WRAPPER}} .pxl-post-slip1 .pxl-post-content .pxl-widget--desc' => 'color: {{VALUE}};',
                                ],
                            ),
                            array(
                                'name' => 'd_typography',
                                'label' => esc_html__('Description Typography', 'americ' ),
                                'type' => \Elementor\Group_Control_Typography::get_type(),
                                'control_type' => 'group',
                                'selector' => '{{WRAPPER}} .pxl-post-slip1 .pxl-post-content .pxl-widget--desc',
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
                        )
                    ),
                ),
                array(
                    'name' => 'section_display',
                    'label' => esc_html__('Display', 'americ' ),
                    'tab' => \Elementor\Controls_Manager::TAB_SETTINGS,
                    'controls' => array(
                        array(
                            'name' => 'img_size',
                            'label' => esc_html__('Image Size', 'americ' ),
                            'type' => \Elementor\Controls_Manager::TEXT,
                            'description' => 'Enter image size (Example: "thumbnail", "medium", "large", "full" or other sizes defined by theme). Alternatively enter size in pixels (Default: 370x300 (Width x Height)).',
                        ),
                    ),
                ),

                array(
                    'name' => 'section_style',
                    'label' => esc_html__('Style', 'americ' ),
                    'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                    'controls' => array(
                        array(
                            'name' => 'title_color',
                            'label' => esc_html__('Title Color', 'americ' ),
                            'type' => \Elementor\Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}} .pxl-post-slip1 .pxl-post-image-slip .pxl-post-block--min .pxl-post--title' => 'color: {{VALUE}};',
                            ],
                        ),
                        array(
                            'name' => 'title_box_color',
                            'label' => esc_html__('Title Box Color From', 'americ' ),
                            'type' => \Elementor\Controls_Manager::COLOR,
                        ),
                        array(
                            'name' => 'title_box_color_to',
                            'label' => esc_html__('Title Box Color To', 'americ' ),
                            'type' => \Elementor\Controls_Manager::COLOR,
                        ),
                    ),
                ),

            ),
        ),
    ),
    americ_get_class_widget_path()
);