<?php
namespace ElementorPro\License;

use Elementor\Core\Common\Modules\Connect\Module as ConnectModule;
use ElementorPro\Plugin;
use Elementor\Api as Core_API;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class API {

	const PRODUCT_NAME = 'Elementor Pro';

	/**
	 * @deprecated 3.8.0
	 */
	const STORE_URL = 'https://my.elementor.com/api/v1/licenses/';

	const BASE_URL = 'https://my.elementor.com/api/v2/';

	const RENEW_URL = 'https://go.elementor.com/renew/';

	// License Statuses
	const STATUS_EXPIRED = 'expired';
	const STATUS_SITE_INACTIVE = 'site_inactive';
	const STATUS_CANCELLED = 'cancelled';
	const STATUS_REQUEST_LOCKED = 'request_locked';
	const STATUS_MISSING = 'missing';
	const STATUS_HTTP_ERROR = 'http_error';

	/** @deprecated 3.8.0 */
	const STATUS_VALID = 'valid';
	/** @deprecated 3.8.0 */
	const STATUS_INVALID = 'invalid';
	/** @deprecated 3.8.0 */
	const STATUS_DISABLED = 'disabled';
	/** @deprecated 3.8.0 */
	const STATUS_REVOKED = 'revoked';

	// Features
	const FEATURE_PRO_TRIAL = 'pro_trial';

	// Requests lock config.
	const REQUEST_LOCK_TTL = MINUTE_IN_SECONDS;
	const REQUEST_LOCK_OPTION_NAME = '_elementor_pro_api_requests_lock';

	const TRANSIENT_KEY_PREFIX = 'elementor_pro_remote_info_api_data_';

	const LICENCE_TIER_KEY = 'tier';
	const LICENCE_GENERATION_KEY = 'generation';

	// Tiers.
	const TIER_ESSENENTIAL = 'essential';
	const TIER_ADVANCED = 'advanced';
	const TIER_EXPERT = 'expert';
	const TIER_AGENCY = 'agency';

	// Generations.
	const GENERATION_ESSENTIAL_OCT2023 = 'essential-oct2023';
	const GENERATION_EMPTY = 'empty';

	const BC_VALIDATION_CALLBACK = 'should_allow_all_features';

	protected static $transient_data = [];

	private static function get_all_features(): array {
		return [
			'element-manager-permissions',
			'stripe-button',
			'paypal-button',
			'woocommerce-menu-cart',
			'product-single',
			'product-archive',
			'settings-woocommerce-pages',
			'settings-woocommerce-notices',
			'dynamic-tags-wc',
			'activity-log',
			'cf7db',
			'akismet',
			'form',
			'form-submissions',
			'atomic-carousel',
			'custom_code',
			'custom-attributes',
			'global-widget',
			'custom-css',
			'global-css',
			'atomic-custom-icons',
			'atomic-font-awesome-pro',
			'editor_comments',
			'notes',
			'atomic-loop',
			'collection-loop',
			'atomic-form-action-popup',
			'atomic-form-mailchimp',
			'atomic-form-map-fields',
			'atomic-custom-css',
			'atomic-custom-attributes',
			'atomic-components',
			'atomic-nesting',
			'display-conditions',
			'pro-interactions',
			'popup',
			'theme-builder',
			'size-variable',
			'transitions',
			'role-manager',
			'dynamic-tags',
			'dynamic-tags-acf',
			'dynamic-tags-toolset',
			'dynamic-tags-pods',
			'off-canvas',
			'search',
			'template_access_level_20',
			'kit_access_level_20',
			'cloud_library_access_level_20',
		];
	}

	private static function get_local_license_data(): array {
		return [
			'success'          => true,
			'status'           => self::STATUS_VALID,
			'license'          => self::STATUS_VALID,
			'item_name'        => self::PRODUCT_NAME,
			'expires'          => 'lifetime',
			'recurring'        => true,
			'payment_id'       => '0',
			'license_limit'    => '1000',
			'site_count'       => '1',
			'activations_left' => '999',
			'tier'             => self::TIER_AGENCY,
			'generation'       => self::GENERATION_EMPTY,
			'features'         => self::get_all_features(),
			'subscription_id'  => 'agency-lifetime',
			'customer_email'   => 'agency@localhost.local',
			'customer_name'    => 'localhost.local',
		];
	}

	private static function remote_post( $endpoint, $body_args = [] ) {
		return self::get_local_license_data();
	}

	public static function activate_license( $license_key ) {
		$data = self::get_local_license_data();
		self::set_license_data( $data );
		return $data;
	}

	public static function deactivate_license() {
		return [
			'success' => true,
			'license' => 'deactivated',
		];
	}

	public static function set_transient( $cache_key, $value, $expiration = '+12 hours' ) {
		$data = [
			'timeout' => strtotime( $expiration, current_time( 'timestamp' ) ),
			'value'   => json_encode( $value ),
		];

		$updated = update_option( $cache_key, $data, false );
		if ( false === $updated ) {
			self::$transient_data[ $cache_key ] = $data;
		}
	}

	public static function get_transient( $cache_key, $expire_for_all_users = false ) {
		$cache = self::$transient_data[ $cache_key ] ?? get_option( $cache_key );

		if ( empty( $cache['timeout'] ) ) {
			return false;
		}

		if ( current_time( 'timestamp' ) > $cache['timeout'] && is_user_logged_in() ) {
			return false;
		}

		return json_decode( $cache['value'], true );
	}

	public static function set_license_data( $license_data, $expiration = null ) {
		if ( null === $expiration ) {
			$expiration = '+12 hours';
			self::set_transient( Admin::LICENSE_DATA_FALLBACK_OPTION_NAME, $license_data, '+24 hours' );
		}

		self::set_transient( Admin::LICENSE_DATA_OPTION_NAME, $license_data, $expiration );
	}

	public static function is_request_running( $name ) {
		return false;
	}

	public static function get_license_data( $force_request = false ) {
		return self::get_local_license_data();
	}

	public static function get_version( $force_update = true, $additional_status = '' ) {
		$ver = defined( 'ELEMENTOR_PRO_VERSION' ) ? ELEMENTOR_PRO_VERSION : '4.4.3';
		return [
			'new_version'  => $ver,
			'requires'     => '6.8',
			'requires_php' => '7.4',
			'package'      => '',
			'url'          => '',
			'tested'       => get_bloginfo( 'version' ),
		];
	}

	public static function get_plugin_package_url( $version ) {
		return '';
	}

	public static function get_previous_versions() {
		return [];
	}

	public static function get_errors() {
		return [
			'no_activations_left' => esc_html__( 'You have no more activations left.', 'elementor-pro' ),
			'expired'             => esc_html__( 'Your License Has Expired.', 'elementor-pro' ),
			'missing'             => esc_html__( 'Your license is missing.', 'elementor-pro' ),
			'revoked'             => esc_html__( 'Your license key has been cancelled.', 'elementor-pro' ),
			'key_mismatch'        => esc_html__( 'Your license is invalid for this domain.', 'elementor-pro' ),
		];
	}

	public static function get_error_message( $error ) {
		$errors = self::get_errors();
		return $errors[ $error ] ?? ( esc_html__( 'An error occurred.', 'elementor-pro' ) . ' (' . esc_html( (string) $error ) . ')' );
	}

	public static function is_license_active() {
		return true;
	}

	public static function is_license_expired() {
		return false;
	}

	public static function is_licence_pro_trial() {
		return false;
	}

	public static function is_licence_has_feature( $feature_name, $license_check_validator = null ) {
		return self::FEATURE_PRO_TRIAL !== $feature_name;
	}

	private static function custom_licence_validator_passed( $license_check_validator ) {
		return true;
	}

	private static function should_allow_all_features() {
		return true;
	}

	private static function is_frontend() {
		if ( is_admin() ) {
			return false;
		}
		if ( class_exists( Plugin::class ) && Plugin::elementor() && isset( Plugin::elementor()->preview ) && Plugin::elementor()->preview ) {
			return ! Plugin::elementor()->preview->is_preview_mode();
		}
		return true;
	}

	public static function licence_supports_tiers() {
		return true;
	}

	public static function is_need_to_show_upgrade_promotion() {
		return false;
	}

	public static function is_licence_tier( $tier ) {
		return self::TIER_AGENCY === $tier;
	}

	public static function is_licence_generation( $generation ) {
		return self::GENERATION_EMPTY === $generation;
	}

	public static function filter_active_features( $features ) {
		return is_array( $features ) ? array_values( $features ) : [];
	}

	public static function get_promotion_widgets() {
		return [];
	}

	public static function active_licence_has_feature( $feature_name ) {
		return self::FEATURE_PRO_TRIAL !== $feature_name;
	}

	public static function is_license_about_to_expire() {
		return false;
	}

	public static function get_library_access_level( $library_type = 'template' ) {
		return ConnectModule::ACCESS_LEVEL_CORE;
	}

	public static function get_access_tier() {
		return self::TIER_AGENCY;
	}

	public static function get_plan_type() {
		return self::TIER_AGENCY;
	}

	public static function get_subscription_id(): string {
		return 'agency-lifetime';
	}

	public static function get_renew_url( $renew_url = self::RENEW_URL ): string {
		return (string) $renew_url;
	}

	public static function get_subscription_display_name(): string {
		return 'Elementor Pro Agency';
	}
}
