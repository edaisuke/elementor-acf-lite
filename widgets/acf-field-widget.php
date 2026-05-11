<?php

if (!defined('ABSPATH')) {
    exit;
}

class Elementor_ACF_Field_Widget extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'acf_field_lite';
    }

    public function get_title()
    {
        return 'ACF Field';
    }

    public function get_icon()
    {
        return 'eicon-custom';
    }

    public function get_categories()
    {
        return ['acf-lite-widgets'];
    }

    protected function register_controls()
    {
        $this->start_controls_section(
            'content_section',
            [
                'label' => 'ACF設定',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'field_name',
            [
                'label'       => 'ACFフィールド名',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'placeholder' => '例: subtitle',
                'label_block' => true,
            ]
        );

        $this->add_control(
            'output_type',
            [
                'label'   => '表示タイプ',
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'text',
                'options' => [
                    'text'  => 'テキスト',
                    'html'  => 'HTML',
                    'url'   => 'URLリンク',
                    'image' => '画像',
                ],
            ]
        );

        $this->add_control(
            'line_break_to_br',
            [
                'label'     => '改行を反映する',
                'type'      => \Elementor\Controls_Manager::SWITCHER,
                'default'   => '', // OFF
                'condition' => [
                    'output_type' => 'text',
                ],
            ]
        );

        $this->add_control(
            'link_text',
            [
                'label'     => 'リンク文字',
                'type'      => \Elementor\Controls_Manager::TEXT,
                'default'   => 'リンク',
                'condition' => [
                    'output_type' => 'url',
                ],
            ]
        );

        $this->add_control(
            'empty_text',
            [
                'label'       => '空の場合の表示',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'placeholder' => '未入力なら何も表示しません',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'style_section',
            [
                'label' => 'スタイル',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'text_color',
            [
                'label'     => '文字色',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .acf-lite-field' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'font_size',
            [
                'label' => '文字サイズ',
                'type'  => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 80,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .acf-lite-field' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'image_width',
            [
                'label' => '画像幅',
                'type'  => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 50,
                        'max' => 1200,
                    ],
                ],
                'condition' => [
                    'output_type' => 'image',
                ],
                'selectors' => [
                    '{{WRAPPER}} .acf-lite-field img' => 'max-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render()
    {
        if (!function_exists('get_field')) {
            return;
        }

        $settings = $this->get_settings_for_display();

        $field_name = $settings['field_name'] ?? '';
        $output_type = $settings['output_type'] ?? 'text';
        $empty_text = $settings['empty_text'] ?? '';

        if (!$field_name) {
            return;
        }

        $value = get_field($field_name, get_the_ID());

        if (empty($value)) {
            if ($empty_text !== '') {
                echo '<div class="acf-lite-field">' . esc_html($empty_text) . '</div>';
            }
            return;
        }

        echo '<div class="acf-lite-field">';

        switch ($output_type) {
            case 'html':
                echo wp_kses_post($value);
                break;

            case 'url':
                $url = is_array($value) && isset($value['url']) ? $value['url'] : $value;
                $link_text = !empty($settings['link_text']) ? $settings['link_text'] : 'リンク';

                echo '<a href="' . esc_url($url) . '" target="_blank" rel="noopener">';
                echo esc_html($link_text);
                echo '</a>';
                break;

            case 'image':
                $image_url = '';

                if (is_array($value) && isset($value['url'])) {
                    $image_url = $value['url'];
                } elseif (is_numeric($value)) {
                    $image_url = wp_get_attachment_image_url((int) $value, 'large');
                } elseif (is_string($value)) {
                    $image_url = $value;
                }

                if ($image_url) {
                    echo '<img src="' . esc_url($image_url) . '" alt="">';
                }
                break;

            case 'text':
            default:
                if (is_array($value)) {
                    echo esc_html(wp_json_encode($value, JSON_UNESCAPED_UNICODE));
                } else {
                    $text = esc_html($value);
                    if (!empty($settings['line_break_to_br'])) {
                        $text = nl2br($text);
                    }
                    echo $text;
                }
                break;
        }

        echo '</div>';
    }
}
