<?php

if (!defined('ABSPATH')) {
    exit;
}

class Elementor_ACF_Thumbnail_Gallery_Widget extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'acf_thumbnail_gallery';
    }

    public function get_title()
    {
        return esc_html__('ACF Thumbnail Gallery', 'acf-thumbnail-gallery' );
    }

    public function get_icon()
    {
        return 'eicon-gallery-grid';
    }

    public function get_categories()
    {
        return ['acf-lite-widgets'];
    }

    public function get_keywords()
    {
        return ['acf', 'gallery', 'thumbnail', 'image', 'slider'];
    }

    public function get_script_depends()
    {
        return ['acf-thumbnail-gallery'];
    }

    public function get_style_depends()
    {
        return ['acf-thumbnail-gallery'];
    }


    protected function register_controls()
    {
        $this->start_controls_section(
            'section_gallery',
            [
                'label' => esc_html__('Gallery', 'acf-thumbnail-gallery'),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'gallery_source',
            [
                'label'   => esc_html__('Gallery Source', 'acf-thumbnail-gallery'),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'elementor',
                'options' => [
                    'elementor' => esc_html__('Elementor Gallery', 'acf-thumbnail-gallery'),
                    'acf'       => esc_html__('ACF Custom Gallery', 'acf-thumbnail-gallery'),
                ],
            ]
        );

        $this->add_control(
            'acf_gallery_field',
            [
                'label'       => esc_html__('ACF Gallery Field Name', 'acf-thumbnail-gallery'),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'acf_custom_gallery',
                'placeholder' => 'acf_custom_gallery',
                'condition'   => [
                    'gallery_source' => 'acf',
                ],
            ]
        );

        $this->add_control(
            'gallery',
            [
                'label'       => esc_html__('Images', 'acf-thumbnail-gallery'),
                'type'        => \Elementor\Controls_Manager::GALLERY,
                'default'     => [],
                'condition'   => [
                    'gallery_source' => 'elementor',
                ],
            ]
        );

        $this->add_control(
            'thumb_position',
            [
                'label'   => esc_html__('Thumbnail Position', 'acf-thumbnail-gallery'),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'bottom',
                'options' => [
                    'bottom' => esc_html__('Bottom', 'acf-thumbnail-gallery'),
                    'top'    => esc_html__('Top', 'acf-thumbnail-gallery'),
                    'left'   => esc_html__('Left', 'acf-thumbnail-gallery'),
                    'right'  => esc_html__('Right', 'acf-thumbnail-gallery'),
                ],
            ]
        );

        $this->add_control(
            'image_size',
            [
                'label'   => esc_html__('Main Image Size', 'acf-thumbnail-gallery'),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'large',
                'options' => [
                    'thumbnail' => esc_html__('Thumbnail', 'acf-thumbnail-gallery'),
                    'medium'    => esc_html__('Medium', 'acf-thumbnail-gallery'),
                    'large'     => esc_html__('Large', 'acf-thumbnail-gallery'),
                    'full'      => esc_html__('Full', 'acf-thumbnail-gallery'),
                ],
            ]
        );

        $this->add_control(
            'enable_lightbox',
            [
                'label'         => esc_html__('Enable Lightbox', 'acf-thumbnail-gallery'),
                'type'          => \Elementor\Controls_Manager::SWITCHER,
                'label_on'      => esc_html__('Yes', 'acf-thumbnail-gallery'),
                'label_off'     => esc_html__('No', 'acf-thumbnail-gallery'),
                'return_value'  => 'yes',
                'default'       => 'yes',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_style',
            [
                'label' => esc_html__('Style', 'acf-thumbnail-gallery'),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'main_radius',
            [
                'label'     => esc_html__('Main Image Border Radius', 'acf-thumbnail-gallery'),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .acf-thumbnail-gallery-main-image-img' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'thumb_size',
            [
                'label'     => esc_html__('Thumbnail Size', 'acf-thumbnail-gallery'),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [
                        'min' => 40,
                        'max' => 200,
                    ],
                ],
                'default' => [
                    'size' => 80,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .acf-thumbnail-gallery-thumbnails-thumb' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'active_border_color',
            [
                'label'     => esc_html__('Active Border Color', 'acf-thumbnail-gallery'),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#111111',
                'selectors' => [
                    '{{WRAPPER}} .acf-thumbnail-gallery-thumbnails-thumb.is-active' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'gap',
            [
                'label'     => esc_html__('Gap', 'acf-thumbnail-gallery'),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [
                        'min' => 0,
                        'max' => 40,
                    ],
                ],
                'default' => [
                    'size' => 10,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .acf-thumbnail-gallery-main-image' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .acf-thumbnail-gallery-thumbnails-thumb:not(:last-child)' => 'margin-right: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }


    protected function render()
    {
        wp_enqueue_style('acf-thumbnail-gallery');
        wp_enqueue_script('acf-thumbnail-gallery');

        $settings = $this->get_settings_for_display();

        if (empty($settings['gallery']) || !is_array($settings['gallery'])) {
            // echo '<div class="acf-thumbnail-gallery acf-thumbnail-gallery-empty">' . esc_html__('No images found.', 'acf-thumbnail-gallery') . '</div>';
            // return;
        }

        $position = !empty($settings['thumb_position']) ? $settings['thumb_position'] : 'bottom';
        $size     = !empty($settings['image_size']) ? $settings['image_size'] : 'large';
        $lightbox = (!empty($settings['enable_lightbox']) && 'yes' === $settings['enable_lightbox']);

        $post_id = get_the_ID();

        $raw_gallery = [];

        if (!empty($settings['gallery_source']) && 'acf' === $settings['gallery_source']) {
            $field_name = !empty($settings['acf_gallery_field'])
                ? sanitize_key($settings['acf_gallery_field'])
                : 'acf_custom_gallery';

            $raw_gallery = get_post_meta($post_id, $field_name, true);
        } else {
            $raw_gallery = $settings['gallery'] ?? [];
        }

        $images = $this->normalize_gallery_images($raw_gallery, $size);

        if (empty($images)) {
            // echo '<div class="acf-thumbnail-gallery acf-thumbnail-gallery-empty">' . esc_html__('No images found.', 'acf-thumbnail-gallery') . '</div>';
            return;
        }

        $first = $images[0];
        ?>
        <div class="acf-thumbnail-gallery acf-thumbnail-gallery-<?php echo esc_attr($position); ?>">
            <div class="acf-thumbnail-gallery-main-image">
                <?php if ($lightbox): ?>
                    <a href="<?php echo esc_url($first['full']); ?>" target="_blank" rel="noopener">
                        <img src="<?php echo esc_url($first['main']); ?>" alt="<?php echo esc_attr($first['alt']); ?>" class="acf-thumbnail-gallery-main-image-img">
                    </a>
                <?php else: ?>
                    <img src="<?php echo esc_url($first['main']); ?>" alt="<?php echo esc_attr($first['alt']); ?>" class="acf-thumbnail-gallery-main-image-img">
                <?php endif; ?>
            </div>
            <div class="acf-thumbnail-gallery-thumbnails">
                <?php foreach ($images as $index => $image): ?>
                    <div class="acf-thumbnail-gallery-thumbnails-thumb<?php echo $index === 0 ? ' is-active' : ''; ?>" data-full="<?php echo esc_url($image['full']); ?>" data-main="<?php echo esc_url($image['main']); ?>">
                        <img src="<?php echo esc_url($image['thumb']); ?>" alt="<?php echo esc_attr($image['alt']); ?>">
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php
    }


    private function normalize_gallery_images($raw_gallery, $size = 'large')
    {
        $images = [];

        if (empty($raw_gallery)) {
            return $images;
        }

        $items = [];

        if (is_string($raw_gallery)) {
            if (false !== strpos($raw_gallery, ',')) {
                $items = array_map('trim', explode(',', $raw_gallery));
            } else {
                $maybe_unserialized = maybe_unserialize($raw_gallery);
                $items = is_array($maybe_unserialized) ? $maybe_unserialized : [$raw_gallery];
            }
        } elseif (is_array($raw_gallery)) {
            $items = $raw_gallery;
        }

        foreach ($items as $item)
        {
            $image_id = 0;
            $url      = '';

            if (is_array($item)) {
                if (!empty($item['id'])) {
                    $image_id = absint($item['id']);
                } elseif (!empty($item['ID'])) {
                    $image_id = absint($item['ID']);
                } elseif (!empty($item['url'])) {
                    $url = esc_url_raw($item['url']);
                }
            }
            elseif (is_numeric($item)) {
                $image_id = absint($item);
            }
            elseif (is_string($item) && filter_var($item, FILTER_VALIDATE_URL)) {
                $url = esc_url_raw($item);
            }

            if ($image_id) {
                $main   = wp_get_attachment_image_src($image_id, $size);
                $thumb  = wp_get_attachment_image_src($image_id, 'thumbnail');
                $full   = wp_get_attachment_image_src($image_id, 'full');
                $alt    = get_post_meta($image_id, '_wp_attachment_image_alt', true);

                if (!$main || !$thumb || !$full) {
                    continue;
                }

                $images[] = [
                    'id'    => $image_id,
                    'main'  => $main[0],
                    'thumb' => $thumb[0],
                    'full'  => $full[0],
                    'alt'   => $alt ? $alt : get_the_title($image_id),
                ];
            }
            elseif ($url) {
                $images[] = [
                    'id'    => 0,
                    'main'  => $url,
                    'thumb' => $url,
                    'full'  => $url,
                    'alt'   => '',
                ];
            }
        }

        return $images;
    }
}
