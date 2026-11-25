<?php
/**
 * The framework heading fields file.
 *
 * @package Reno_Product_Slider.
 * @subpackage Reno_Product_Slider/models.
 */

if ( ! defined( 'ABSPATH' ) ) {
	die;
} // Cannot access directly.

if ( ! class_exists( 'SPF_WPSP_Field_heading' ) ) {
	/**
	 * SPF_WPSP_Fields_heading
	 */
	class SPF_WPSP_Field_heading extends SPF_WPSP_Fields {

		/**
		 * Field constructor.
		 *
		 * @param array  $field The field type.
		 * @param string $value The values of the field.
		 * @param string $unique The unique ID for the field.
		 * @param string $where To where show the output CSS.
		 * @param string $parent The parent args.
		 */
		public function __construct( $field, $value = '', $unique = '', $where = '', $parent = '' ) {
			parent::__construct( $field, $value, $unique, $where, $parent );
		}

		/**
		 * The render method.
		 *
		 * @return void
		 */
		public function render() {

			echo ( ! empty( $this->field['content'] ) ) ? wp_kses_post( $this->field['content'] ) : '';
			echo ( ! empty( $this->field['image'] ) ) ? '<img src="' . esc_url( $this->field['image'] ) . '">' : '';

			echo ( ! empty( $this->field['after'] ) && ! empty( $this->field['link'] ) ) ? '<span class="spwps-support-area"><span class="support">' . $this->field['after'] . '</span><div class="spwps-help-text  spwps-support"><div class="spwps-info-label">' . esc_html__( 'Documentation', 'woo-product-slider' ) . '</div>' . esc_html__( 'Check out our documentation and more information about what you can do with the Reno Product Slider.', 'woo-product-slider' ) . '<a class="spwps-open-docs browser-docs" href="https://docs.renoproductslider.com/guide/getting-started/introduction" target="_blank">' . esc_html__( 'Browse Docs', 'woo-product-slider' ) . '</a><div class="spwps-info-label">' . esc_html__( 'Need Help or Missing a Feature?', 'woo-product-slider' ) . '</div>' . esc_html__( 'Feel free to get help from our friendly support team or request a new feature if needed. We appreciate your suggestions to make the plugin better.', 'woo-product-slider' ) . '<a class="spwps-open-docs support" href="https://shapedplugin.com/create-new-ticket/" target="_blank">' . esc_html__( 'Get Help', 'woo-product-slider' ) . '</a><a class="spwps-open-docs feature-request" href="https://shapedplugin.com/contact-us/" target="_blank">' . esc_html__( 'Request a Feature', 'woo-product-slider' ) . '</a></div></span>' : '';//phpcs:ignore
		}
	}
}
