<?php
$has_wc = is_plugin_active('woocommerce/woocommerce.php');

/** Spoki Account Overview */
if ($has_wc) :
	Spoki()->fetch_account_info();
	$is_current_tab = $GLOBALS['current_tab'] == 'welcome';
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
                        ⇡ <?php _e('Upgrade Plan', "spoki") ?>
                    </button>
                </a>
            </p>
        </div>
	<?php }

	if (isset($this->options['account_info'])) :
		$has_notifications = Spoki()->shop['has_notifications'];
		$has_order_created_to_seller_notification = Spoki()->shop['has_order_created_to_seller_notification'];
		$has_leave_review_notification = Spoki()->shop['has_leave_review_notification'];
		$has_order_note_added_notification = Spoki()->shop['has_order_note_added_notification'];
		$has_order_status_notifications = Spoki()->shop['has_order_created_notification'] || Spoki()->shop['has_order_updated_notification'] || Spoki()->shop['has_order_deleted_notification'];
		$has_abandoned_carts = Spoki()->shop['has_abandoned_carts'];
		$has_fixed_support_button = Spoki()->shop['has_fixed_support_button'];
		$has_product_item_listing_button = Spoki()->shop['has_product_item_listing_button'];
		$has_single_product_button = Spoki()->shop['has_single_product_button'];
		$has_cart_button = Spoki()->shop['has_cart_button'];
		?>
        <div class="spoki-dashboard">
            <!-- Contacts Overview -->
            <div class="spoki-account-overview spoki-card">
                <div class="spoki-card-header header">
                    <div class="d-flex align-items-center">

                        <h2 class="title">
							<?php _e("Contacts overview", "spoki") ?>
                        </h2>
                    </div>
                    <a href="<?php print($upgrade_url) ?>" target="_blank">
                        <button type="button" class="button button-primary bg-spoki" style="border: none">
                            ⇡ <?php _e('Upgrade Plan', "spoki") ?>
                        </button>
                    </a>
                </div>
                <div class="body spoki-card-body">
                    <div class="spoki-statistic">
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
                                            ⇡ <?php _e('Upgrade Plan', "spoki") ?>
                                        </button>
                                    </a>
                                </p>
							<?php endif ?>
                        </div>
                    </div>
                    <div class="spoki-statistic">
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
                <div class="footer spoki-card-footer">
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
                    <p class="note">
                        <small>
                            <b><?php _e("Note", "spoki") ?></b>: <?php _e("The contact is a person with whom you can send unlimited notifications during the monthly subscription period.", "spoki") ?>
                        </small>
                    </p>
                </div>
            </div>

            <!-- Abandoned Carts Overview -->
			<?php
			$conversion_rate = 0;
			$abandoned_report = ["no_of_orders" => 0, "revenue" => 0];
            $recovered_report = ["no_of_orders" => 0, "revenue" => 0];
            if ($has_abandoned_carts) {
				$spoki_abandoned_carts = Spoki_Abandoned_Carts::instance();
				$abandoned_report = $spoki_abandoned_carts->get_report_by_type(SPOKI_CART_ABANDONED_ORDER);
				$recovered_report = $spoki_abandoned_carts->get_report_by_type(SPOKI_CART_COMPLETED_ORDER);
				$conversion_rate = 0;
				$total_orders    = ( $recovered_report['no_of_orders'] + $abandoned_report['no_of_orders'] );
				if ( $total_orders ) {
					$conversion_rate = ( $recovered_report['no_of_orders'] / $total_orders ) * 100;
				}
				global  $woocommerce;
            }
			$conversion_rate = number_format_i18n( $conversion_rate, 2 );
			?>
            <div class="spoki-card">
                <div class="spoki-card-header">
                    <div class="d-flex align-items-center">
                        <h2 class="title">
							<?php _e("Abandoned Carts", "spoki") ?>
                        </h2>
                    </div>
					<?php if (!$has_abandoned_carts): ?>
                        <a href="?page=<?php echo urlencode(SPOKI_PLUGIN_NAME) ?>&tab=abandoned-carts">
                            <button type="button" class="button button-primary">
								<?php _e('Enable tracking', "spoki") ?>
                            </button>
                        </a>
					<?php else: ?>
                        <a href="?page=<?php echo urlencode(SPOKI_PLUGIN_NAME) ?>&tab=abandoned-carts">
                            <button type="button" class="button">
								<?php _e('Settings', "spoki") ?>
                            </button>
                        </a>
					<?php endif; ?>
                </div>
                <div class="spoki-card-body d-flex flex-direction-xs-column">
                    <div class="spoki-statistic <?php if (!$has_abandoned_carts) echo 'disabled' ?>">
                        <span class="coins">
                            <?php echo $abandoned_report['no_of_orders'] ?>
                        </span>
                        <div>
                            <h3 class="label"><?php _e("Recoverable Orders", "spoki") ?></h3>
                            <p class="subtitle">
                                <small>
									<?php _e("Total recoverable orders", "spoki") ?>.
                                </small>
                            </p>
							<?php if (!$has_abandoned_carts): ?>
                                <a href="?page=<?php echo urlencode(SPOKI_PLUGIN_NAME) ?>&tab=abandoned-carts">
                                    <button type="button" class="button button-link">
										<?php _e('Enable tracking', "spoki") ?>
                                    </button>
                                </a>
							<?php endif; ?>
                        </div>
                    </div>
                    <div class="spoki-statistic <?php if (!$has_abandoned_carts) echo 'disabled' ?>">
                        <span class="coins">
                            <?php echo $recovered_report['no_of_orders'] ?>
                        </span>
                        <div>
                            <h3 class="label"><?php _e("Recovered Orders", "spoki") ?></h3>
                            <p class="subtitle">
                                <small>
									<?php _e("Total recovered orders", "spoki") ?>.
                                </small>
                            </p>
							<?php if (!$has_abandoned_carts): ?>
                                <a href="?page=<?php echo urlencode(SPOKI_PLUGIN_NAME) ?>&tab=abandoned-carts">
                                    <button type="button" class="button button-link">
										<?php _e('Enable tracking', "spoki") ?>
                                    </button>
                                </a>
							<?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="spoki-card-body d-flex flex-direction-xs-column">
                    <div class="spoki-statistic <?php if (!$has_abandoned_carts) echo 'disabled' ?>">
                        <span class="coins small">
                            <?php echo esc_attr(get_woocommerce_currency_symbol()) . esc_attr(number_format_i18n($abandoned_report['revenue'], 2)); ?>
                        </span>
                        <div>
                            <h3 class="label"><?php _e("Recoverable Revenue", "spoki") ?></h3>
                            <p class="subtitle">
                                <small>
									<?php _e("Total recoverable revenue", "spoki") ?>.
                                </small>
                            </p>
							<?php if (!$has_abandoned_carts): ?>
                                <a href="?page=<?php echo urlencode(SPOKI_PLUGIN_NAME) ?>&tab=abandoned-carts">
                                    <button type="button" class="button button-link">
										<?php _e('Enable tracking', "spoki") ?>
                                    </button>
                                </a>
							<?php endif; ?>
                        </div>
                    </div>
                    <div class="spoki-statistic <?php if (!$has_abandoned_carts) echo 'disabled' ?>">
                        <span class="coins small">
                            <?php echo esc_attr(get_woocommerce_currency_symbol()) . esc_attr(number_format_i18n($recovered_report['revenue'], 2)); ?>
                        </span>
                        <div>
                            <h3 class="label"><?php _e("Recovered Revenue", "spoki") ?></h3>
                            <p class="subtitle">
                                <small>
									<?php _e("Total recovered revenue", "spoki") ?>.
                                </small>
                            </p>
							<?php if (!$has_abandoned_carts): ?>
                                <a href="?page=<?php echo urlencode(SPOKI_PLUGIN_NAME) ?>&tab=abandoned-carts">
                                    <button type="button" class="button button-link">
										<?php _e('Enable tracking', "spoki") ?>
                                    </button>
                                </a>
							<?php endif; ?>
                        </div>
                    </div>
                    <div class="spoki-statistic <?php if (!$has_abandoned_carts) echo 'disabled' ?>">
                        <span class="coins small">
                            <?php echo esc_attr( $conversion_rate ) . '%'; ?>
                        </span>
                        <div>
                            <h3 class="label"><?php _e("Recovery Rate", "spoki") ?></h3>
                            <p class="subtitle">
                                <small>
									<?php _e("Total recovery rate", "spoki") ?>.
                                </small>
                            </p>
							<?php if (!$has_abandoned_carts): ?>
                                <a href="?page=<?php echo urlencode(SPOKI_PLUGIN_NAME) ?>&tab=abandoned-carts">
                                    <button type="button" class="button button-link">
										<?php _e('Enable tracking', "spoki") ?>
                                    </button>
                                </a>
							<?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

			<?php if (isset($this->options['account_info']['statistics']['notifications'])) : ?>
                <!-- Customer Notifications Overview -->
                <div class="spoki-card">
                    <div class="spoki-card-header">
                        <div class="d-flex align-items-center">
                            <h2 class="title">
								<?php _e("Customer Notifications", "spoki") ?>
                            </h2>
                        </div>
						<?php if (!$has_notifications): ?>
                            <input id="enable_notifications_input" type="hidden" name="<?php echo SPOKI_OPTIONS ?>[enable_notifications]">
                            <button type="button" class="button button-primary" onclick="document.getElementById('enable_notifications_input').value = '1';document.getElementsByName('submit-statistics')[0].click()">
								<?php _e('Enable notifications', "spoki") ?>
                            </button>
						<?php else: ?>
                            <a href="<?php echo "?page=" . urlencode(SPOKI_PLUGIN_NAME) ?>&tab=customer-notifications">
                                <button type="button" class="button">
									<?php _e('Settings', "spoki") ?>
                                </button>
                            </a>
						<?php endif; ?>
                    </div>
                    <div class="spoki-card-body d-flex flex-direction-xs-column">
                        <div class="spoki-statistic <?php if (!$has_leave_review_notification) echo 'disabled' ?>">
                            <span class="coins">
                                <?php echo $this->options['account_info']['statistics']['notifications']['leave_review'] ?? '0' ?>
                            </span>
                            <div>
                                <h3 class="label">
									<?php _e("Leave a review", "spoki") ?>
                                </h3>
                                <p class="subtitle">
                                    <small>
										<?php _e("Total review request notifications sent", "spoki") ?>.
                                    </small>
                                </p>
								<?php if (!$has_leave_review_notification): ?>
                                    <input id="enable_leave_review_notification_input" type="hidden" name="<?php echo SPOKI_OPTIONS ?>[enable_leave_review_notification]">
                                    <button type="button" class="button button-link" onclick="document.getElementById('enable_leave_review_notification_input').value = '1';document.getElementsByName('submit-statistics')[0].click()">
										<?php _e('Enable', "spoki") ?>
                                    </button>
								<?php endif; ?>
                            </div>
                        </div>
                        <div class="spoki-statistic <?php if (!$has_order_status_notifications) echo 'disabled' ?>">
                            <span class="coins">
                                <?php echo $this->options['account_info']['statistics']['notifications']['order_status'] ?? '0' ?>
                            </span>
                            <div>
                                <h3 class="label"><?php _e("Order status", "spoki") ?></h3>
                                <p class="subtitle">
                                    <small>
										<?php _e("Total order status notifications sent (created, updated, deleted)", "spoki") ?>.
                                    </small>
                                </p>
								<?php if (!$has_order_status_notifications): ?>
                                    <input id="enable_order_status_notifications_input" type="hidden" name="<?php echo SPOKI_OPTIONS ?>[enable_order_status_notifications]">
                                    <button type="button" class="button button-link" onclick="document.getElementById('enable_order_status_notifications_input').value = '1';document.getElementsByName('submit-statistics')[0].click()">
										<?php _e('Enable', "spoki") ?>
                                    </button>
								<?php endif; ?>
                            </div>
                        </div>
                        <div class="spoki-statistic <?php if (!$has_order_note_added_notification) echo 'disabled' ?>">
                                <span class="coins">
                                    <?php echo $this->options['account_info']['statistics']['notifications']['tracking_info'] ?? '0' ?>
                                </span>
                            <div>
                                <h3 class="label"><?php _e("Tracking number added", "spoki") ?></h3>
                                <p class="subtitle">
                                    <small>
										<?php _e("Total tracking info notifications sent", "spoki") ?>.
                                    </small>
                                </p>
								<?php if (!$has_order_note_added_notification): ?>
                                    <input id="enable_order_note_added_notification_input" type="hidden" name="<?php echo SPOKI_OPTIONS ?>[enable_order_note_added_notification]">
                                    <button type="button" class="button button-link" onclick="document.getElementById('enable_order_note_added_notification_input').value = '1';document.getElementsByName('submit-statistics')[0].click()">
										<?php _e('Enable', "spoki") ?>
                                    </button>
								<?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Seller Notifications Overview -->
                <div class="spoki-card">
                    <div class="spoki-card-header">
                        <div class="d-flex align-items-center">
                            <h2 class="title">
								<?php _e("Seller Notifications", "spoki") ?>
                            </h2>
                        </div>
						<?php if (!$has_order_created_to_seller_notification): ?>
                            <a href="<?php echo "?page=" . urlencode(SPOKI_PLUGIN_NAME) ?>&tab=seller-notifications">
                                <button type="button" class="button button-primary">
									<?php _e('Enable notifications', "spoki") ?>
                                </button>
                            </a>
						<?php else: ?>
                            <a href="<?php echo "?page=" . urlencode(SPOKI_PLUGIN_NAME) ?>&tab=seller-notifications">
                                <button type="button" class="button">
									<?php _e('Settings', "spoki") ?>
                                </button>
                            </a>
						<?php endif; ?>
                    </div>
                    <div class="spoki-card-body d-flex flex-direction-xs-column">
                        <div class="spoki-statistic <?php if (!$has_order_created_to_seller_notification) echo 'disabled' ?>">
                            <span class="coins">
                                <?php echo $this->options['account_info']['statistics']['notifications']['order_created_to_seller'] ?? '0' ?>
                            </span>
                            <div>
                                <h3 class="label">
									<?php _e("Order created", "spoki") ?>
                                </h3>
                                <p class="subtitle">
                                    <small>
										<?php _e("Total order created notifications sent", "spoki") ?>.
                                    </small>
                                </p>
								<?php if (!$has_order_created_to_seller_notification): ?>
                                    <a href="<?php echo "?page=" . urlencode(SPOKI_PLUGIN_NAME) ?>&tab=seller-notifications">
                                        <button type="button" class="button button-link">
											<?php _e('Enable', "spoki") ?>
                                        </button>
                                    </a>
								<?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
			<?php endif; ?>

            <!-- Buttons Overview -->
            <div class="d-flex flex-direction-xs-column">
                <div class="spoki-card w-50 w-xs-100">
                    <div class="spoki-card-header">
                        <div class="d-flex align-items-center">
                            <h2 class="title">
								<?php _e("Floating Button", "spoki") ?>
                            </h2>
                        </div>
						<?php if (!$has_fixed_support_button): ?>
                            <a href="?page=<?php echo urlencode(SPOKI_PLUGIN_NAME) ?>&tab=buttons">
                                <button type="button" class="button button-primary">
									<?php _e('Customize', "spoki") ?>
                                </button>
                            </a>
						<?php else: ?>
                            <a href="?page=<?php echo urlencode(SPOKI_PLUGIN_NAME) ?>&tab=buttons">
                                <button type="button" class="button">
									<?php _e('Settings', "spoki") ?>
                                </button>
                            </a>
						<?php endif; ?>
                    </div>
                    <div class="spoki-card-body">
                        <div class="spoki-statistic <?php if (!$has_fixed_support_button) echo 'disabled' ?>">
                            <span class="coins">
                                <?php echo $this->options['account_info']['statistics']['widget_fixed'] ?? '0' ?>
                            </span>
                            <div>
                                <h3 class="label"><?php _e("Clicks", "spoki") ?></h3>
                                <p class="subtitle">
                                    <small>
										<?php _e("Total clicks since the activation date", "spoki") ?>.
                                    </small>
                                </p>
								<?php if (!$has_fixed_support_button): ?>
                                    <a href="?page=<?php echo urlencode(SPOKI_PLUGIN_NAME) ?>&tab=buttons">
                                        <button type="button" class="button button-link">
											<?php _e('Customize', "spoki") ?>
                                        </button>
                                    </a>
								<?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="spoki-card w-50 w-xs-100">
                    <div class="spoki-card-header">
                        <div class="d-flex align-items-center">
                            <h2 class="title">
								<?php _e("Shop Page Button", "spoki") ?>
                            </h2>
                        </div>
						<?php if (!$has_product_item_listing_button): ?>
                            <a href="<?php echo "?page=" . urlencode(SPOKI_PLUGIN_NAME) ?>&tab=buttons&section=product_item">
                                <button type="button" class="button button-primary">
									<?php _e('Customize', "spoki") ?>
                                </button>
                            </a>
						<?php else: ?>
                            <a href="<?php echo "?page=" . urlencode(SPOKI_PLUGIN_NAME) ?>&tab=buttons&section=product_item">
                                <button type="button" class="button">
									<?php _e('Settings', "spoki") ?>
                                </button>
                            </a>
						<?php endif; ?>
                    </div>
                    <div class="spoki-card-body">
                        <div class="spoki-statistic <?php if (!$has_product_item_listing_button) echo 'disabled' ?>">
                            <span class="coins">
                                <?php echo $this->options['account_info']['statistics']['widget_woo_shop'] ?? '0' ?>
                            </span>
                            <div>
                                <h3 class="label"><?php _e("Clicks", "spoki") ?></h3>
                                <p class="subtitle">
                                    <small>
										<?php _e("Total clicks since the activation date", "spoki") ?>.
                                    </small>
                                </p>
								<?php if (!$has_product_item_listing_button): ?>
                                    <a href="<?php echo "?page=" . urlencode(SPOKI_PLUGIN_NAME) ?>&tab=buttons&section=product_item">
                                        <button type="button" class="button button-link">
											<?php _e('Customize', "spoki") ?>
                                        </button>
                                    </a>
								<?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-flex flex-direction-xs-column">
                <div class="spoki-card w-50 w-xs-100">
                    <div class="spoki-card-header">
                        <div class="d-flex align-items-center">
                            <h2 class="title">
								<?php _e("Product Page Button", "spoki") ?>
                            </h2>
                        </div>
						<?php if (!$has_single_product_button): ?>
                            <a href="<?php echo "?page=" . urlencode(SPOKI_PLUGIN_NAME) ?>&tab=buttons&section=single_product">
                                <button type="button" class="button button-primary">
									<?php _e('Customize', "spoki") ?>
                                </button>
                            </a>
						<?php else: ?>
                            <a href="<?php echo "?page=" . urlencode(SPOKI_PLUGIN_NAME) ?>&tab=buttons&section=single_product">
                                <button type="button" class="button">
									<?php _e('Settings', "spoki") ?>
                                </button>
                            </a>
						<?php endif; ?>
                    </div>
                    <div class="spoki-card-body">
                        <div class="spoki-statistic <?php if (!$has_single_product_button) echo 'disabled' ?>">
                            <span class="coins">
                                <?php echo $this->options['account_info']['statistics']['widget_woo_item'] ?? '0' ?>
                            </span>
                            <div>
                                <h3 class="label"><?php _e("Clicks", "spoki") ?></h3>
                                <p class="subtitle">
                                    <small>
										<?php _e("Total clicks since the activation date", "spoki") ?>.
                                    </small>
                                </p>
								<?php if (!$has_single_product_button): ?>
                                    <a href="<?php echo "?page=" . urlencode(SPOKI_PLUGIN_NAME) ?>&tab=buttons&section=single_product">
                                        <button type="button" class="button button-link">
											<?php _e('Customize', "spoki") ?>
                                        </button>
                                    </a>
								<?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="spoki-card w-50 w-xs-100">
                    <div class="spoki-card-header">
                        <div class="d-flex align-items-center">
                            <h2 class="title">
								<?php _e("Cart Page Button", "spoki") ?>
                            </h2>
                        </div>
						<?php if (!$has_cart_button): ?>
                            <a href="<?php echo "?page=" . urlencode(SPOKI_PLUGIN_NAME) ?>&tab=buttons&section=cart">
                                <button type="button" class="button button-primary">
									<?php _e('Customize', "spoki") ?>
                                </button>
                            </a>
						<?php else: ?>
                            <a href="<?php echo "?page=" . urlencode(SPOKI_PLUGIN_NAME) ?>&tab=buttons&section=cart">
                                <button type="button" class="button">
									<?php _e('Settings', "spoki") ?>
                                </button>
                            </a>
						<?php endif; ?>
                    </div>
                    <div class="spoki-card-body">
                        <div class="spoki-statistic <?php if (!$has_cart_button) echo 'disabled' ?>">
                            <span class="coins">
                                <?php echo $this->options['account_info']['statistics']['widget_woo_cart'] ?? '0' ?>
                            </span>
                            <div>
                                <h3 class="label"><?php _e("Clicks", "spoki") ?></h3>
                                <p class="subtitle">
                                    <small>
										<?php _e("Total clicks since the activation date", "spoki") ?>.
                                    </small>
                                </p>
								<?php if (!$has_cart_button): ?>
                                    <a href="<?php echo "?page=" . urlencode(SPOKI_PLUGIN_NAME) ?>&tab=buttons&section=cart">
                                        <button type="button" class="button button-link">
											<?php _e('Customize', "spoki") ?>
                                        </button>
                                    </a>
								<?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div style="display: none">
			<?php submit_button(null, 'primary', 'submit-statistics') ?>
        </div>
	<?php
	endif;
endif;
?>
