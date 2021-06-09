<?php
$has_wc = is_plugin_active('woocommerce/woocommerce.php');
$has_spoki_settings = isset($this->options['secret']) && $this->options['secret'] != '' && isset($this->options['delivery_url']) && $this->options['delivery_url'] != '';

/** Spoki Account Overview */
if ($has_wc && $has_spoki_settings) :
	Spoki()->fetch_account_info();
	$plan_start = isset($this->options['account_info']['plan']['start_datetime']) ? (new DateTime($this->options['account_info']['plan']['start_datetime']))->format('d/m/Y') : null;
	$plan_end = isset($this->options['account_info']['plan']['end_datetime']) ? (new DateTime($this->options['account_info']['plan']['end_datetime']))->format('d/m/Y') : null;
	$available_coins = isset($this->options['account_info']['available_coins']) ? $this->options['account_info']['available_coins'] : 0;
	$coins_status = $available_coins < 3 ? 'expired' : ($available_coins < 6 ? 'expiring' : 'ok');
	$upgrade_url = Spoki()->get_plan_link(true);

	if (isset($available_coins) && $coins_status != 'ok') { ?>
        <div class="notice notice-<?php echo $coins_status == 'expiring' ? 'warning' : 'error' ?>">
            <p>
				<?php echo $available_coins > 0 ?
					_e('<b>Your available contacts are expiring!</b>', "spoki") :
					_e('<b>Your available contacts are expired!</b>', "spoki")
				?>
                <a href="<?php print($upgrade_url) ?>" target="_blank">
                    <button type="button" class="button button-primary bg-spoki" style="border: none;">
						<?php _e('Upgrade plan', "spoki") ?>
                    </button>
                </a>
            </p>
        </div>
	<?php }

	if (isset($this->options['account_info'])) : ?>
        <div class="spoki-account-overview">
            <div class="header">
                <div class="active-contacts-icon">
                <span role="img" aria-label="team" class="anticon anticon-team">
                    <svg viewBox="64 64 896 896" focusable="false" class="" data-icon="team" width="1em" height="1em" fill="currentColor" aria-hidden="true">
                        <path d="M824.2 699.9a301.55 301.55 0 00-86.4-60.4C783.1 602.8 812 546.8 812 484c0-110.8-92.4-201.7-203.2-200-109.1 1.7-197 90.6-197 200 0 62.8 29 118.8 74.2 155.5a300.95 300.95 0 00-86.4 60.4C345 754.6 314 826.8 312 903.8a8 8 0 008 8.2h56c4.3 0 7.9-3.4 8-7.7 1.9-58 25.4-112.3 66.7-153.5A226.62 226.62 0 01612 684c60.9 0 118.2 23.7 161.3 66.8C814.5 792 838 846.3 840 904.3c.1 4.3 3.7 7.7 8 7.7h56a8 8 0 008-8.2c-2-77-33-149.2-87.8-203.9zM612 612c-34.2 0-66.4-13.3-90.5-37.5a126.86 126.86 0 01-37.5-91.8c.3-32.8 13.4-64.5 36.3-88 24-24.6 56.1-38.3 90.4-38.7 33.9-.3 66.8 12.9 91 36.6 24.8 24.3 38.4 56.8 38.4 91.4 0 34.2-13.3 66.3-37.5 90.5A127.3 127.3 0 01612 612zM361.5 510.4c-.9-8.7-1.4-17.5-1.4-26.4 0-15.9 1.5-31.4 4.3-46.5.7-3.6-1.2-7.3-4.5-8.8-13.6-6.1-26.1-14.5-36.9-25.1a127.54 127.54 0 01-38.7-95.4c.9-32.1 13.8-62.6 36.3-85.6 24.7-25.3 57.9-39.1 93.2-38.7 31.9.3 62.7 12.6 86 34.4 7.9 7.4 14.7 15.6 20.4 24.4 2 3.1 5.9 4.4 9.3 3.2 17.6-6.1 36.2-10.4 55.3-12.4 5.6-.6 8.8-6.6 6.3-11.6-32.5-64.3-98.9-108.7-175.7-109.9-110.9-1.7-203.3 89.2-203.3 199.9 0 62.8 28.9 118.8 74.2 155.5-31.8 14.7-61.1 35-86.5 60.4-54.8 54.7-85.8 126.9-87.8 204a8 8 0 008 8.2h56.1c4.3 0 7.9-3.4 8-7.7 1.9-58 25.4-112.3 66.7-153.5 29.4-29.4 65.4-49.8 104.7-59.7 3.9-1 6.5-4.7 6-8.7z"></path>
                    </svg>
                </span>
                    <span role="img" aria-label="message" class="anticon anticon-message">
                    <svg viewBox="64 64 896 896" focusable="false" class="" data-icon="message" width="1em" height="1em" fill="currentColor" aria-hidden="true">
                        <path d="M924.3 338.4a447.57 447.57 0 00-96.1-143.3 443.09 443.09 0 00-143-96.3A443.91 443.91 0 00512 64h-2c-60.5.3-119 12.3-174.1 35.9a444.08 444.08 0 00-141.7 96.5 445 445 0 00-95 142.8A449.89 449.89 0 0065 514.1c.3 69.4 16.9 138.3 47.9 199.9v152c0 25.4 20.6 46 45.9 46h151.8a447.72 447.72 0 00199.5 48h2.1c59.8 0 117.7-11.6 172.3-34.3A443.2 443.2 0 00827 830.5c41.2-40.9 73.6-88.7 96.3-142 23.5-55.2 35.5-113.9 35.8-174.5.2-60.9-11.6-120-34.8-175.6zM312.4 560c-26.4 0-47.9-21.5-47.9-48s21.5-48 47.9-48 47.9 21.5 47.9 48-21.4 48-47.9 48zm199.6 0c-26.4 0-47.9-21.5-47.9-48s21.5-48 47.9-48 47.9 21.5 47.9 48-21.5 48-47.9 48zm199.6 0c-26.4 0-47.9-21.5-47.9-48s21.5-48 47.9-48 47.9 21.5 47.9 48-21.5 48-47.9 48z"></path>
                    </svg>
                </span>
                </div>
                <h1 class="title">
					<?php _e("Contacts overview", "spoki") ?>
                </h1>
            </div>
            <div class="body">
                <div class="statistic">
                    <span class="coins <?php echo $coins_status ?>">
                        <?php echo isset($available_coins) ? $available_coins : '--' ?>
                    </span>
                    <div>
                        <h3 class="label"><?php _e("Available contacts", "spoki") ?></h3>
                        <p class="subtitle">
                            <small>
								<?php _e("New contacts to whom you can send unlimited messages until", "spoki") ?>
								<?php echo (isset($plan_end)) ? $plan_end : __("the current plan expiration date", "spoki") ?>.
                            </small>
                        </p>
						<?php if (isset($available_coins) && $coins_status != 'ok') : ?>
                            <p>
								<?php echo $available_coins > 0 ?
									_e('<b>Your available contacts are expiring!</b>', "spoki") :
									_e('<b>Your available contacts are expired!</b>', "spoki")
								?>
                                <a href="<?php print($upgrade_url) ?>" target="_blank">
                                    <button type="button" class="button button-primary bg-spoki" style="border: none;">
										<?php _e('Upgrade plan', "spoki") ?>
                                    </button>
                                </a>
                            </p>
						<?php endif ?>
                    </div>
                </div>
                <div class="statistic">
                    <span class="coins">
                        <?php echo $this->options['account_info']['active_contacts'] ?>
                    </span>
                    <div>
                        <h3 class="label"><?php _e("Active contacts", "spoki") ?></h3>
                        <p class="subtitle">
                            <small>
								<?php _e("Contacts you have sent at least one message since", "spoki") ?>
								<?php echo (isset($plan_start)) ? $plan_start : __("the activation date", "spoki") ?>.
                            </small>
                        </p>
                    </div>
                </div>
            </div>
            <div class="footer">
                <span>
                    <?php
					if (isset($this->options['account_info']['plan'])) {
						$price = ($this->options['account_info']['plan']['standard_amount'] != $this->options['account_info']['plan']['amount']) ?
							wc_format_sale_price($this->options['account_info']['plan']['standard_amount'] / 100, $this->options['account_info']['plan']['amount'] / 100) :
							wc_price($this->options['account_info']['plan']['amount'] / 100);
						/* translators: %1$s: Plan name. */
						/* translators: %2$s: Renew date. */
						/* translators: %3$s: Plane price. */
						printf(__('Your plan <i>"%1$s"</i> will automatically renew the <i>%2$s</i> for the price of <b>%3$s</b>.', "spoki"), $this->options['account_info']['plan']['name'], $plan_end ? $plan_end : '--', $price);
					} ?>
                </span>
                <br/>
                <a href="<?php print($upgrade_url) ?>" target="_blank">
                    <button type="button" class="button button-primary bg-spoki" style="border: none; margin-top: 0.5rem">
						<?php _e('Upgrade plan', "spoki") ?>
                    </button>
                </a>
                <p class="note">
                    <small>
                        <b><?php _e("Note", "spoki") ?></b>: <?php _e("The contact is a person with whom you can send unlimited notifications during the monthly subscription period.", "spoki") ?>
                    </small>
                </p>
            </div>
        </div>
	<?php
	endif;
endif;
?>
