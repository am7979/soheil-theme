<?php

namespace SoheilTheme\Includes\Settings;

use Elementor\Plugin;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Typography;
use Elementor\Core\Responsive\Responsive;
use Elementor\Core\Kits\Documents\Tabs\Tab_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class Settings_Header extends Tab_Base {

	public function get_id() {
		return 'soheil-settings-header';
	}

	public function get_title() {
		return esc_html__( 'Header', 'soheil-theme' );
	}

	public function get_icon() {
		return 'eicon-header';
	}

	public function get_help_url() {
		return '';
	}

	public function get_group() {
		return 'theme-style';
	}

	protected function register_tab_controls() {
		$this->start_controls_section(
			'soheil_header_section',
			[
				'tab' => 'soheil-settings-header',
				'label' => esc_html__( 'Header', 'soheil-theme' ),
			]
		);

		$this->add_control(
			'soheil_header_logo_display',
			[
				'type' => Controls_Manager::SWITCHER,
				'label' => esc_html__( 'Site Logo', 'soheil-theme' ),
				'default' => 'yes',
				'label_on' => esc_html__( 'Show', 'soheil-theme' ),
				'label_off' => esc_html__( 'Hide', 'soheil-theme' ),
			]
		);

		$this->add_control(
			'soheil_header_tagline_display',
			[
				'type' => Controls_Manager::SWITCHER,
				'label' => esc_html__( 'Tagline', 'soheil-theme' ),
				'default' => 'yes',
				'label_on' => esc_html__( 'Show', 'soheil-theme' ),
				'label_off' => esc_html__( 'Hide', 'soheil-theme' ),
			]
		);

		$this->add_control(
			'soheil_header_menu_display',
			[
				'type' => Controls_Manager::SWITCHER,
				'label' => esc_html__( 'Menu', 'soheil-theme' ),
				'default' => 'yes',
				'label_on' => esc_html__( 'Show', 'soheil-theme' ),
				'label_off' => esc_html__( 'Hide', 'soheil-theme' ),
			]
		);

		$this->add_control(
			'soheil_header_layout',
			[
				'type' => Controls_Manager::SELECT,
				'label' => esc_html__( 'Layout', 'soheil-theme' ),
				'options' => [
					'default' => esc_html__( 'Default', 'soheil-theme' ),
					'inverted' => esc_html__( 'Inverted', 'soheil-theme' ),
					'stacked' => esc_html__( 'Centered', 'soheil-theme' ),
				],
				'selector' => '.site-header',
				'default' => 'default',
			]
		);

		$this->add_control(
			'soheil_header_width',
			[
				'type' => Controls_Manager::SELECT,
				'label' => esc_html__( 'Width', 'soheil-theme' ),
				'options' => [
					'boxed' => esc_html__( 'Boxed', 'soheil-theme' ),
					'full-width' => esc_html__( 'Full Width', 'soheil-theme' ),
				],
				'selector' => '.site-header',
				'default' => 'boxed',
			]
		);

		$this->add_responsive_control(
			'soheil_header_custom_width',
			[
				'type' => Controls_Manager::SLIDER,
				'label' => esc_html__( 'Content Width', 'soheil-theme' ),
				'size_units' => [ '%', 'px', 'em', 'rem', 'vw', 'custom' ],
				'range' => [
					'px' => [
						'max' => 2000,
					],
					'em' => [
						'max' => 100,
					],
					'rem' => [
						'max' => 100,
					],
				],
				'condition' => [
					'soheil_header_width' => 'boxed',
				],
				'selectors' => [
					'.site-header .header-inner' => 'width: {{SIZE}}{{UNIT}}; max-width: 100%;',
				],
			]
		);

		$this->add_responsive_control(
			'soheil_header_gap',
			[
				'type' => Controls_Manager::SLIDER,
				'label' => esc_html__( 'Gap', 'soheil-theme' ),
				'size_units' => [ '%', 'px', 'em ', 'rem', 'vw', 'custom' ],
				'default' => [
					'size' => '0',
				],
				'range' => [
					'px' => [
						'max' => 100,
					],
					'em' => [
						'max' => 5,
					],
					'rem' => [
						'max' => 5,
					],
				],
				'selectors' => [
					'.site-header' => 'padding-right: {{SIZE}}{{UNIT}}; padding-left: {{SIZE}}{{UNIT}}',
				],
				'conditions' => [
					'relation' => 'and',
					'terms' => [
						[
							'name' => 'soheil_header_layout',
							'operator' => '!=',
							'value' => 'stacked',
						],
					],
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name' => 'soheil_header_background',
				'label' => esc_html__( 'Background', 'soheil-theme' ),
				'types' => [ 'classic', 'gradient' ],
				'selector' => '.site-header',
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'soheil_header_logo_section',
			[
				'tab' => 'soheil-settings-header',
				'label' => esc_html__( 'Site Logo', 'soheil-theme' ),
				'conditions' => [
					'relation' => 'and',
					'terms' => [
						[
							'name' => 'soheil_header_logo_display',
							'operator' => '=',
							'value' => 'yes',
						],
					],
				],
			]
		);

		$this->add_control(
			'soheil_header_logo_type',
			[
				'label' => esc_html__( 'Type', 'soheil-theme' ),
				'type' => Controls_Manager::SELECT,
				'default' => ( has_custom_logo() ? 'logo' : 'title' ),
				'options' => [
					'logo' => esc_html__( 'Logo', 'soheil-theme' ),
					'title' => esc_html__( 'Title', 'soheil-theme' ),
				],
				'frontend_available' => true,
			]
		);

		$this->add_responsive_control(
			'soheil_header_logo_width',
			[
				'type' => Controls_Manager::SLIDER,
				'label' => esc_html__( 'Logo Width', 'soheil-theme' ),
				'description' => sprintf(
					/* translators: %s: Link that opens Elementor's "Site Identity" panel. */
					__( 'Go to <a href="%s">Site Identity</a> to manage your site\'s logo', 'soheil-theme' ),
					"javascript:\$e.route('panel/global/settings-site-identity')"
				),
				'size_units' => [ '%', 'px', 'em', 'rem', 'vw', 'custom' ],
				'range' => [
					'px' => [
						'max' => 1000,
					],
					'em' => [
						'max' => 100,
					],
					'rem' => [
						'max' => 100,
					],
				],
				'condition' => [
					'soheil_header_logo_display' => 'yes',
					'soheil_header_logo_type' => 'logo',
				],
				'selectors' => [
					'.site-header .site-branding .site-logo img' => 'width: {{SIZE}}{{UNIT}}; max-width: {{SIZE}}{{UNIT}}',
				],
			]
		);

		$this->add_control(
			'soheil_header_title_color',
			[
				'label' => esc_html__( 'Text Color', 'soheil-theme' ),
				'type' => Controls_Manager::COLOR,
				'condition' => [
					'soheil_header_logo_display' => 'yes',
					'soheil_header_logo_type' => 'title',
				],
				'selectors' => [
					'.site-header h1.site-title a' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'soheil_header_title_typography',
				'label' => esc_html__( 'Typography', 'soheil-theme' ),
				'description' => sprintf(
					/* translators: %s: Link that opens Elementor's "Site Identity" panel. */
					__( 'Go to <a href="%s">Site Identity</a> to manage your site\'s title', 'soheil-theme' ),
					"javascript:\$e.route('panel/global/settings-site-identity')"
				),
				'condition' => [
					'soheil_header_logo_display' => 'yes',
					'soheil_header_logo_type' => 'title',
				],
				'selector' => '.site-header h1.site-title',
			]
		);

		$this->add_control(
			'soheil_header_title_link',
			[
				'type' => Controls_Manager::RAW_HTML,
				'raw' => sprintf(
					/* translators: %s: Link that opens Elementor's "Site Identity" panel. */
					__( 'Go to <a href="%s">Site Identity</a> to manage your site\'s title', 'soheil-theme' ),
					"javascript:\$e.route('panel/global/settings-site-identity')"
				),
				'content_classes' => 'elementor-control-field-description',
				'condition' => [
					'soheil_header_logo_display' => 'yes',
					'soheil_header_logo_type' => 'title',
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'soheil_header_tagline',
			[
				'tab' => 'soheil-settings-header',
				'label' => esc_html__( 'Tagline', 'soheil-theme' ),
				'conditions' => [
					'relation' => 'and',
					'terms' => [
						[
							'name' => 'soheil_header_tagline_display',
							'operator' => '=',
							'value' => 'yes',
						],
					],
				],
			]
		);

		$this->add_control(
			'soheil_header_tagline_color',
			[
				'label' => esc_html__( 'Text Color', 'soheil-theme' ),
				'type' => Controls_Manager::COLOR,
				'condition' => [
					'soheil_header_tagline_display' => 'yes',
				],
				'selectors' => [
					'.site-header .site-description' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'soheil_header_tagline_typography',
				'label' => esc_html__( 'Typography', 'soheil-theme' ),
				'condition' => [
					'soheil_header_tagline_display' => 'yes',
				],
				'selector' => '.site-header .site-description',
			]
		);

		$this->add_control(
			'soheil_header_tagline_link',
			[
				'type' => Controls_Manager::RAW_HTML,
				'raw' => sprintf(
					/* translators: %s: Link that opens Elementor's "Site Identity" panel. */
					__( 'Go to <a href="%s">Site Identity</a> to manage your site\'s tagline', 'soheil-theme' ),
					"javascript:\$e.route('panel/global/settings-site-identity')"
				),
				'content_classes' => 'elementor-control-field-description',
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'soheil_header_menu_tab',
			[
				'tab' => 'soheil-settings-header',
				'label' => esc_html__( 'Menu', 'soheil-theme' ),
				'conditions' => [
					'relation' => 'and',
					'terms' => [
						[
							'name' => 'soheil_header_menu_display',
							'operator' => '=',
							'value' => 'yes',
						],
					],
				],
			]
		);

		$available_menus = wp_get_nav_menus();

		$menus = [ '0' => esc_html__( '— Select a Menu —', 'soheil-theme' ) ];
		foreach ( $available_menus as $available_menu ) {
			$menus[ $available_menu->term_id ] = $available_menu->name;
		}

		if ( 1 === count( $menus ) ) {
			$this->add_control(
				'soheil_header_menu_notice',
				[
					'type' => Controls_Manager::RAW_HTML,
					'raw' => '<strong>' . esc_html__( 'There are no menus in your site.', 'soheil-theme' ) . '</strong><br>' . sprintf( __( 'Go to <a href="%s" target="_blank">Menus screen</a> to create one.', 'soheil-theme' ), admin_url( 'nav-menus.php?action=edit&menu=0' ) ),
					'separator' => 'after',
					'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
				]
			);
		} else {
			$this->add_control(
				'soheil_header_menu',
				[
					'label' => esc_html__( 'Menu', 'soheil-theme' ),
					'type' => Controls_Manager::SELECT,
					'options' => $menus,
					'default' => array_keys( $menus )[0],
					'description' => sprintf( __( 'Go to the <a href="%s" target="_blank">Menus screen</a> to manage your menus.', 'soheil-theme' ), admin_url( 'nav-menus.php' ) ),
				]
			);

			$this->add_control(
				'soheil_header_menu_warning',
				[
					'type' => Controls_Manager::RAW_HTML,
					'raw' => esc_html__( 'Changes will be reflected in the preview only after the page reloads.', 'soheil-theme' ),
					'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
				]
			);

			$this->add_control(
				'soheil_header_menu_layout',
				[
					'label' => esc_html__( 'Menu Layout', 'soheil-theme' ),
					'type' => Controls_Manager::SELECT,
					'default' => 'horizontal',
					'options' => [
						'horizontal' => esc_html__( 'Horizontal', 'soheil-theme' ),
						'dropdown' => esc_html__( 'Dropdown', 'soheil-theme' ),
					],
					'frontend_available' => true,
				]
			);

			$breakpoints = Responsive::get_breakpoints();

			$this->add_control(
				'soheil_header_menu_dropdown',
				[
					'label' => esc_html__( 'Breakpoint', 'soheil-theme' ),
					'type' => Controls_Manager::SELECT,
					'default' => 'tablet',
					'options' => [
						/* translators: %d: Breakpoint number. */
						'mobile' => sprintf( esc_html__( 'Mobile (< %dpx)', 'soheil-theme' ), $breakpoints['md'] ),
						/* translators: %d: Breakpoint number. */
						'tablet' => sprintf( esc_html__( 'Tablet (< %dpx)', 'soheil-theme' ), $breakpoints['lg'] ),
						'none' => esc_html__( 'None', 'soheil-theme' ),
					],
					'selector' => '.site-header',
					'condition' => [
						'soheil_header_menu_layout!' => 'dropdown',
					],
				]
			);

			$this->add_control(
				'soheil_header_menu_color',
				[
					'label' => esc_html__( 'Color', 'soheil-theme' ),
					'type' => Controls_Manager::COLOR,
					'condition' => [
						'soheil_header_menu_display' => 'yes',
					],
					'selectors' => [
						'.site-header .site-navigation ul.menu li a' => 'color: {{VALUE}};',
					],
				]
			);

			$this->add_control(
				'soheil_header_menu_toggle_color',
				[
					'label' => esc_html__( 'Toggle Color', 'soheil-theme' ),
					'type' => Controls_Manager::COLOR,
					'condition' => [
						'soheil_header_menu_display' => 'yes',
					],
					'selectors' => [
						'.site-header .site-navigation-toggle i' => 'color: {{VALUE}};',
					],
				]
			);

			$this->add_group_control(
				Group_Control_Typography::get_type(),
				[
					'name' => 'soheil_header_menu_typography',
					'label' => esc_html__( 'Typography', 'soheil-theme' ),
					'condition' => [
						'soheil_header_menu_display' => 'yes',
					],
					'selector' => '.site-header .site-navigation .menu li',
				]
			);
		}

		$this->end_controls_section();
	}

	public function on_save( $data ) {
		// Save chosen header menu to the WP settings.
		if ( isset( $data['settings']['soheil_header_menu'] ) ) {
			$menu_id = $data['settings']['soheil_header_menu'];
			$locations = get_theme_mod( 'nav_menu_locations' );
			$locations['menu-1'] = (int) $menu_id;
			set_theme_mod( 'nav_menu_locations', $locations );
		}
	}

	public function get_additional_tab_content() {
		if ( ! defined( 'ELEMENTOR_PRO_VERSION' ) ) {
			return sprintf( '
				<div class="soheil-theme elementor-nerd-box">
					<img src="%4$s" class="elementor-nerd-box-icon">
					<div class="elementor-nerd-box-message">
						<p class="elementor-panel-heading-title elementor-nerd-box-title">%1$s</p>
						<p>%2$s</p>
					</div>
					<a class="elementor-button go-pro" target="_blank" href="https://alimomen.ir/">%3$s</a>
				</div>
				',
				esc_html__( 'Create a custom header with multiple options', 'soheil-theme' ),
				esc_html__( 'Upgrade to Elementor Pro and enjoy free design and many more features', 'soheil-theme' ),
				esc_html__( 'Upgrade', 'soheil-theme' ),
				get_template_directory_uri() . '/assets/images/go-pro.svg'
			);
		} else {
			return sprintf( '
				<div class="soheil-theme elementor-nerd-box">
					<img src="%4$s" class="elementor-nerd-box-icon">
					<div class="elementor-nerd-box-message">
						<p class="elementor-panel-heading-title elementor-nerd-box-title">%1$s</p>
						<p class="elementor-nerd-box-message">%2$s</p>
					</div>
					<a class="elementor-button e-primary" target="_blank" href="%5$s">%3$s</a>
				</div>
				',
				esc_html__( 'Create a custom header with the new Theme Builder', 'soheil-theme' ),
				esc_html__( 'With the new Theme Builder you can jump directly into each part of your site', 'soheil-theme' ),
				esc_html__( 'Create Header', 'soheil-theme' ),
				get_template_directory_uri() . '/assets/images/go-pro.svg',
				get_admin_url( null, 'admin.php?page=elementor-app#/site-editor/templates/header' )
			);
		}
	}
}
