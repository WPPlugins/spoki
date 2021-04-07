<?php
/**
 * Plugin Name: Spoki
 * Description: Free fixed WhatsApp button for your website.
 * Version:     1.0.0
 * Author:      Reddoak Srl
 * Author URI:  https://reddoak.com
 * License:     GPLv2
 * Text Domain: spoki
 */

include_once dirname(__FILE__) . '/includes/constants.php';

load_plugin_textdomain(WP_SPOKI_PLUGIN_NAME, false, dirname(plugin_basename(__FILE__)) . '/languages/');

$spoki = new wp_spoki();

class wp_spoki
{
	private $version = '';
	private $langs = '';

	public function __construct()
	{
		$data = get_file_data(__FILE__, array('ver' => 'Version', 'langs' => 'Domain Path'));
		$this->version = $data['ver'];
		$this->langs = $data['langs'];
		$this->options = get_option(WP_SPOKI_OPTIONS);

		// add menu
		add_action('admin_menu', array($this, 'add_option_menu'));
		add_filter("plugin_action_links_" . plugin_basename(__FILE__), array($this, 'plugin_settings_link'));

		$this->render_buttons();
	}

	public function plugin_settings_link($links)
	{
		$settings_link = '<a href="options-general.php?page=' . WP_SPOKI_PLUGIN_NAME . '">' . __('Settings', WP_SPOKI_PLUGIN_NAME) . '</a>';
		array_unshift($links, $settings_link);
		return $links;
	}

	public function add_option_menu()
	{
		add_options_page(
			__('Spoki Setting', WP_SPOKI_PLUGIN_NAME),
			__('Spoki', WP_SPOKI_PLUGIN_NAME),
			'administrator', WP_SPOKI_PLUGIN_NAME,
			array($this, 'html_settings_page')
		);

		add_action('admin_init', array($this, 'register_option_var'));
	}

	public function html_settings_page()
	{
		require_once WP_SPOKI_DIR . 'page-setup.php';
	}

	public function register_option_var()
	{
		register_setting('wp-spoki-option', WP_SPOKI_OPTIONS);
	}

	public function render_buttons()
	{
		if (isset($this->options['buttons']) && count($this->options['buttons']) > 0) {

			if (isset($this->options['buttons']['fixed_support_button_check']) && $this->options['buttons']['fixed_support_button_check'] == 1) {
				add_action('wp_footer', array($this, 'fixed_support_button_shortcode'), 1);
			}
		}
	}

	public function fixed_support_button_shortcode()
	{
		if (isset($this->options['telephone']) && $this->options['telephone'] != '') {
			$phone = $this->options['telephone'];
			$text = $this->options['buttons']['fixed_support_button_text'];
			$position = $this->options['buttons']['fixed_support_button_position'] == 'Left' ? 'left' : 'right';
			$wa_link = "https://api.whatsapp.com/send/?phone=" . $phone . "&text=" . urlencode($text);
			$shortcode = "
				(function (w, a, z, y, s) {
					a = w.getElementsByTagName('head')[0];
					y = w.getElementsByTagName('body')[0];
					z = w.createElement('style');
					z.innerText = \"#wazy-fixed-btn{font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', 'Cantarell', 'Fira Sans', 'Droid Sans', 'Helvetica Neue', sans-serif;-webkit-font-smoothing: antialiased;display:flex!important;flex-direction:column;align-items:center;justify-content:center;position: fixed;" . $position . ":12px;bottom:24px;z-index:9999;}#wazy-fixed-btn #wazy-chat-link{display:flex!important;background-color:#23D366;width:50px;height:50px;border-radius:50%;cursor:pointer;align-items:center;justify-content:center;box-shadow: 0 3px 5px -1px rgba(0, 0, 0, 0.2);}#wazy-fixed-btn #wazy-chat-link:hover{opacity:0.9}#wazy-fixed-btn img{width:auto;height:auto;max-width:32px;max-height:32px;}#wazy-fixed-btn #wazy-powered{display:flex!important;align-items:center;justify-content:center;margin-top:5px;text-decoration:none;color:#00000073;}#wazy-fixed-btn #wazy-powered:hover{text-decoration:underline;}#wazy-fixed-btn #wazy-powered span{display:inline-block!important;font-size:8px;line-height:100%;font-weight:500;color:#00000073;width: 59px;text-align:right;}#wazy-fixed-btn #wazy-powered img{display:inline-block!important;height:16px;max-width:unset;width:auto;}\";
					a.appendChild(z);
					s = w.createElement('div');
					s.id = 'wazy-fixed-btn';
					s.style = 'display:none';
					s.innerHTML = '<a id=\"wazy-chat-link\" href=\"" . $wa_link . "\" target=\"_blank\"><img alt=\"WhatsApp logo\" src=\"https://app.spoki.it/static/png/whatsapp-logo-squared.png\"/></a><a id=\"wazy-powered\" href=\"https://spoki.it?so=wd\" target=\"_blank\"><span>Powered by</span><img class=\"wazy-icon\" alt=\"Spoki logo\" src=\"https://app.spoki.it/static/svg/logo.svg\"/></a>';
					y.appendChild(s);
				})(document);
			";
			print('<script>' . $shortcode . '</script>');
		}
	}
}
