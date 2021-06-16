<?php
$has_wc = is_plugin_active('woocommerce/woocommerce.php');
$sections = ['order_status', 'single_product', 'product_item', 'cart'];
$current_section = isset($_GET['section']) && in_array($_GET['section'], $sections) ? $_GET['section'] : $sections[0];
$is_current_tab = $GLOBALS['current_tab'] == 'WooCommerce';

if (false == $has_wc) : ?>
    <div class="notice notice-error">
        <p>
			<?php _e("Install and activate the <strong>WooCommerce</strong> plugin to enable the Spoki features for WooCommerce.", "spoki") ?>
        </p>
    </div>
<?php endif ?>


    <div <?php if (!$is_current_tab) echo 'style="display:none"' ?>>
        <ul class="subsubsub">
            <li><a href="<?php echo "?page=" . urlencode(SPOKI_PLUGIN_NAME) . "&tab=" . urlencode($GLOBALS['current_tab']) ?>&section=order_status" <?php if ($current_section == 'order_status') echo "class='current'" ?>><?php _e('Order status', "spoki") ?></a> |</li>
            <li><a href="<?php echo "?page=" . urlencode(SPOKI_PLUGIN_NAME) . "&tab=" . urlencode($GLOBALS['current_tab']) ?>&section=product_item" <?php if ($current_section == 'product_item') echo "class='current'" ?>><?php _e('Shop page', "spoki") ?></a> |</li>
            <li><a href="<?php echo "?page=" . urlencode(SPOKI_PLUGIN_NAME) . "&tab=" . urlencode($GLOBALS['current_tab']) ?>&section=single_product" <?php if ($current_section == 'single_product') echo "class='current'" ?>><?php _e('Product page', "spoki") ?></a> |</li>
            <li><a href="<?php echo "?page=" . urlencode(SPOKI_PLUGIN_NAME) . "&tab=" . urlencode($GLOBALS['current_tab']) ?>&section=cart" <?php if ($current_section == 'cart') echo "class='current'" ?>><?php _e('Cart page', "spoki") ?></a></li>
        </ul>

        <div <?php if ($current_section != 'order_status') echo "style='display:none'" ?>>
            <br/>
            <br/>
            <h2><?php _e('Order status', "spoki") ?></h2>
            <p>
				<?php _e('Send order notifications via WhatsApp to your customer. Select the order statuses to send to your customer.', "spoki") ?><br/>
				<?php _e('The Custom fields, eg: <code>[FIRST_NAME]</code> present within the templates, are fields that Spoki will automatically fill with information relating to the store.', "spoki") ?>
            </p>
            <img class="cover-image" src="<?php echo plugins_url() . '/' . SPOKI_PLUGIN_NAME . '/assets/images/order-status.png' ?>"/>

            <fieldset <?php if (false == $has_wc) : ?>disabled<?php endif ?>>
                <div id="notifications-success" class="notifications-status-message" style="display: none">
                    <p><?php _e("Notifications activated succesfully!", "spoki") ?> 🎉</p>
                    <!--                    <a>--><?php //_e("Disable all", "spoki") ?><!--</a>-->
                </div>

                <div id="notifications-warning" class="notifications-status-message bg-danger" style="display: none">
                    <p>⚠️ <?php _e("There are not active notifications.", "spoki") ?></p>
                    <a><?php _e("Enable all", "spoki") ?></a>
                </div>

				<?php if ($is_current_tab): ?>
                    <table class="form-table">
                        <tr>
                            <th>
                                <label for="single_product_button_position">
                                    <b><?php _e('Notifications language', "spoki") ?></b>
                                </label>
                            </th>
                            <td>
								<?php
								$language = Spoki()->shop['language'];
								$is_spanish = spoki_starts_with($language, 'es');
								$is_italian = spoki_starts_with($language, 'it');
								$is_portoguese = spoki_starts_with($language, 'pt');
								$is_french = spoki_starts_with($language, 'fr');
								$is_english = !$is_italian && !$is_spanish && !$is_portoguese && !$is_french;
								?>
                                <select name="<?php echo SPOKI_OPTIONS ?>[language]" id="language" class="regular-text">
                                    <option value="en-EN" <?php echo $is_english ? 'selected' : '' ?>><?php echo __('English', "spoki") ?></option>
                                    <option value="it-IT" <?php echo $is_italian ? 'selected' : '' ?>><?php echo __('Italian', "spoki") ?></option>
                                    <option value="es-ES" <?php echo $is_spanish ? 'selected' : '' ?>><?php echo __('Spanish', "spoki") ?></option>
                                    <option value="pt-PT" <?php echo $is_portoguese ? 'selected' : '' ?>><?php echo __('Portuguese', "spoki") ?></option>
                                    <option value="fr-FR" <?php echo $is_french ? 'selected' : '' ?>><?php echo __('French', "spoki") ?></option>
                                </select>
                                <a id="test-notifications-btn" href="https://app.spoki.it/wd/0f03408d-c637-44ce-975a-c919b6d844c8/" target="_blank">
                                    <button class="button button-secondary" type="button"><?php _e("Test notifications", "spoki") ?></button>
                                </a>
                                <p class="description">
									<?php _e('Your language is not in list?', "spoki") ?> <a target="_blank" href="<?php echo SPOKI_SUGGEST_TEMPLATES_URL ?>"><?php _e('Suggest messages', "spoki") ?></a>
                                </p>
                            </td>
                        </tr>
                    </table>
				<?php endif; ?>

                <table class="form-table">
                    <tr>
                        <th>
                            <label for="check_order_created">
                                <b><?php _e('Order created', "spoki") ?></b>
                            </label>
                        </th>
                        <td>
                            <input class="notification-check" type="checkbox" id="check_order_created"
                                   name="<?php echo SPOKI_OPTIONS ?>[woocommerce][order_created]"
                                   value="1" <?php if (isset($this->options['woocommerce']['order_created'])) echo checked(1, $this->options['woocommerce']['order_created'], false) ?>>
                            <label for="check_order_created"><?php _e('Enable notification', "spoki") ?></label>
                            <blockquote>
                                <code id="order_created_template">
									<?php _e("👋 Hi [FIRST_NAME], your order n° \"[ORDER_NUMBER]\" 🛍 for the store [SHOP_NAME] has been created! 👍 Need support? ➡️➡️➡️ [CONTACT_LINK]", "spoki") ?>
                                </code>
                            </blockquote>
                        </td>
                    </tr>
                    <tr>
                        <th>
                            <label for="check_order_updated">
                                <b><?php _e('Order updated', "spoki") ?></b>
                            </label>
                        </th>
                        <td>
                            <input class="notification-check" type="checkbox" id="check_order_updated"
                                   name="<?php echo SPOKI_OPTIONS ?>[woocommerce][order_updated]"
                                   value="1" <?php if (isset($this->options['woocommerce']['order_updated'])) echo checked(1, $this->options['woocommerce']['order_updated'], false) ?>>
                            <label for="check_order_updated"><?php _e('Enable notification', "spoki") ?></label>
                            <blockquote>
                                <code id="order_updated_template">
									<?php _e("👋 Hi [FIRST_NAME], your order n° \"[ORDER_NUMBER]\" 🛍 for the store [SHOP_NAME] has been updated and its status is \"[ORDER_STATUS]\". Need support? ➡️➡️➡️ [CONTACT_LINK]", "spoki") ?>
                                </code>
                            </blockquote>
                        </td>
                    </tr>
                    <tr>
                        <th>
                            <label for="check_order_deleted">
                                <b><?php _e('Order deleted', "spoki") ?></b>
                            </label>
                        </th>
                        <td>
                            <input class="notification-check" type="checkbox" id="check_order_deleted"
                                   name="<?php echo SPOKI_OPTIONS ?>[woocommerce][order_deleted]"
                                   value="1" <?php if (isset($this->options['woocommerce']['order_deleted'])) echo checked(1, $this->options['woocommerce']['order_deleted'], false) ?>>
                            <label for="check_order_deleted"><?php _e('Enable notification', "spoki") ?></label>
                            <blockquote>
                                <code id="order_deleted_template">
									<?php _e("👋 Hi [FIRST_NAME], your order n° \"[ORDER_NUMBER]\" 🛍 for the store [SHOP_NAME] has been updated and its status is CANCELED. Need support? ➡️➡️➡️ [CONTACT_LINK]", "spoki") ?>
                                </code>
                            </blockquote>
                        </td>
                    </tr>
                    <tr>
                        <th>
                            <label for="leave_review" style="align-items: center;display: inline-flex;">
                                <span><b><?php _e('Leave a review', "spoki") ?></b></span>
								<?php if (!isset($this->options['woocommerce']['leave_review']) || $this->options['woocommerce']['leave_review'] != 1): ?>
                                    <div class="spoki-badge"><?php _e('New', "spoki") ?></div>
								<?php endif ?>
                            </label>
                        </th>
                        <td>
                            <input class="notification-check" type="checkbox" id="leave_review"
                                   name="<?php echo SPOKI_OPTIONS ?>[woocommerce][leave_review]"
                                   value="1" <?php if (isset($this->options['woocommerce']['leave_review'])) echo checked(1, $this->options['woocommerce']['leave_review'], false) ?>>
                            <label for="leave_review">
                                <?php _e('Enable notification', "spoki") ?>
                            </label>
                            <blockquote>
                                <code id="leave_review_template">
									<?php _e("Hi [FIRST_NAME]! Thank you for purchasing from [SHOP_NAME]! How satisfied are you with your purchase? Leave us a review here [REVIEW_LINK]", "spoki") ?>
                                </code>
                            </blockquote>
                            <label><?php _e('Review link', "spoki") ?>:</label>
                            <input type="text" class="regular-text"
                                   name="<?php echo SPOKI_OPTIONS ?>[woocommerce][leave_review_link]"
                                   value="<?php if (isset($this->options['woocommerce']['leave_review_link']) && trim($this->options['woocommerce']['leave_review_link']) != '') echo $this->options['woocommerce']['leave_review_link'] ?>"
                                   placeholder="<?php _e('Leave empty to get review to your WhatsApp telephone', "spoki") ?>"
                            />
                            <p class="description">
                                <b><?php _e("Note", "spoki") ?></b>: <?php _e("After <b>5 days</b> from the completion of the order the customer will receive this message that will allow you to receive public reviews wherever you want.", "spoki") ?>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th>
                            <label for="check_order_note_added">
                                <b><?php _e('Tracking number added', "spoki") ?></b>
                            </label>
                        </th>
                        <td>
                            <input class="notification-check" type="checkbox" id="check_order_note_added"
                                   name="<?php echo SPOKI_OPTIONS ?>[woocommerce][order_note_added]"
                                   value="1" <?php if (isset($this->options['woocommerce']['order_note_added'])) echo checked(1, $this->options['woocommerce']['order_note_added'], false) ?>>
                            <label for="check_order_note_added"><?php _e('Enable notification', "spoki") ?></label>
                            <blockquote>
                                <code id="tracking_template">
									<?php _e("👋 Hi [FIRST_NAME], your order n° \"[ORDER_NUMBER]\" 🛍 for the store [SHOP_NAME] has been shipped! 🚀 Here the shipping info: [SHIPPING_INFO] Need support? ➡️➡️➡️ [CONTACT_LINK]", "spoki") ?>
                                </code>
                            </blockquote>
                            <p class="description">
                                <b><?php _e("Note", "spoki") ?></b>: <?php _e("All the fields relating to the Tracking Number are automatic except for the [SHIPPING_INFO] field that you will have to fill in by inserting in the note: “[tracking] followed by the tracking number” that you want to insert in the note. GLS integrates automatically!", "spoki") ?>
                            </p>
                            <img class="example" src="<?php echo plugins_url() . '/' . SPOKI_PLUGIN_NAME . '/assets/images/tracking_example.png' ?>"/>
                        </td>
                    </tr>
                    <tr>
                        <th>
                            <label>
                                <b><?php _e('Abandoned carts', "spoki") ?></b>
                            </label>
                        </th>
                        <td>
                            <input type="checkbox" disabled >
                            <label>
                                <a href="?page=<?php echo urlencode(SPOKI_PLUGIN_NAME) ?>&tab=<?php echo urlencode('Abandoned Carts') ?>">
									<?php _e('Enable notification', "spoki") ?>
                                </a>
                            </label>
                            <p class="description">
                                <b><?php _e("Note", "spoki") ?></b>: <?php _e("Send abandoned cart WhatsApp messages to customers and reduce dropout rates.", "spoki") ?>
                            </p>
                        </td>
                    </tr>
                </table>
            </fieldset>
        </div>

        <div <?php if ($current_section != 'product_item') echo "style='display:none'" ?> >
            <br/>
            <br/>
            <h2><?php _e('Shop page', "spoki") ?></h2>
            <p><?php _e('Add a WhatsApp button for every product in the shop page.', "spoki") ?></p>
            <img class="cover-image" src="<?php echo plugins_url() . '/' . SPOKI_PLUGIN_NAME . '/assets/images/shop-page-button.png' ?>"/>

            <fieldset <?php if (false == $has_wc) : ?>disabled<?php endif ?>>
                <table class="form-table">
                    <tr>
                        <th>
                            <label for="product_item_listing_button_check">
                                <b><?php _e('Enable', "spoki") ?></b>
                            </label>
                        </th>
                        <td>
                            <input type="checkbox" id="product_item_listing_button_check"
                                   name="<?php echo SPOKI_OPTIONS ?>[woocommerce][product_item_listing_button_check]"
                                   value="1" <?php if (isset($this->options['woocommerce']['product_item_listing_button_check'])) echo checked(1, $this->options['woocommerce']['product_item_listing_button_check'], false) ?>
                            />
                            <label for="product_item_listing_button_check">
								<?php _e('Enable the button', "spoki") ?>
                            </label>
                            <p class="description">
                                <b><?php _e("Note", "spoki") ?></b>: <?php _e('If you enable the chat button, you make it visible in the product list', "spoki") ?>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th>
                            <label for="<?php echo SPOKI_OPTIONS ?>[woocommerce][product_item_listing_button_cta]">
                                <b><?php _e('Button text (CTA)', "spoki") ?></b>
                            </label>
                        </th>
                        <td>
                            <input type="text"
                                   id="product_item_listing_button_cta"
                                   class="regular-text"
                                   name="<?php echo SPOKI_OPTIONS ?>[woocommerce][product_item_listing_button_cta]"
                                   value="<?php if (isset($this->options['woocommerce']['product_item_listing_button_cta'])) echo $this->options['woocommerce']['product_item_listing_button_cta'] ?>"
                                   placeholder="<?php _e("Request support on WhatsApp", "spoki") ?>"
                            />
                            <p class="description">
                                <b><?php _e("Note", "spoki") ?></b>: <?php _e('Enter the text visible on the button', "spoki") ?>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th>
                            <label for="<?php echo SPOKI_OPTIONS ?>[woocommerce][product_item_listing_button_text]">
                                <b><?php _e('Customer Message', "spoki") ?></b>
                            </label>
                        </th>
                        <td>
                            <textarea class="regular-text"
                                  name="<?php echo SPOKI_OPTIONS ?>[woocommerce][product_item_listing_button_text]"
                                  id="<?php echo SPOKI_OPTIONS ?>[woocommerce][product_item_listing_button_text]"
                                  rows="5"
                                  placeholder="<?php _e('Hi, I want to buy:', "spoki") ?>"><?php if (isset($this->options['woocommerce']['product_item_listing_button_text'])) echo $this->options['woocommerce']['product_item_listing_button_text'] ?></textarea>
                            <p class="description">
                                <b><?php _e("Note", "spoki") ?></b>: <?php _e('Preset message in chat that the customer can send via a button to request product information', "spoki") ?>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="product_item_listing_button_color">
								<?php _e('Color', "spoki") ?>
                            </label>
                        </th>
                        <td>
                            <input type="color"
                                   id="product_item_listing_button_color"
                                   name="<?php echo SPOKI_OPTIONS ?>[woocommerce][product_item_listing_button_color]"
                                   value="<?php echo (isset($this->options['woocommerce']['product_item_listing_button_color']) && $this->options['woocommerce']['product_item_listing_button_color'] !== '') ? $this->options['woocommerce']['product_item_listing_button_color'] : '#23D366' ?>"
                            >
                            <p class="description">
                                <b><?php _e("Note", "spoki") ?></b>: <?php _e('Set the background color of the button (Suggested: <i>#23D366</i> - <i>rgb(35, 211, 102)</i>)', "spoki") ?>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th>
                            <label for="product_item_listing_button_border">
                                <b><?php _e('Border type', "spoki") ?></b>
                            </label>
                        </th>
                        <td>
							<?php $product_item_listing_button_border = isset($this->options['woocommerce']['product_item_listing_button_border']) ? $this->options['woocommerce']['product_item_listing_button_border'] : 'rounded' ?>
                            <select name="<?php echo SPOKI_OPTIONS ?>[woocommerce][product_item_listing_button_border]" id="product_item_listing_button_border" class="regular-text">
                                <option value="rounded" <?php echo $product_item_listing_button_border == 'rounded' ? 'selected' : '' ?>><?php echo __('Rounded', "spoki") ?></option>
                                <option value="squared" <?php echo $product_item_listing_button_border == 'squared' ? 'selected' : '' ?>><?php echo __('Squared', "spoki") ?></option>
                            </select>
                            <p class="description">
                                <b><?php _e("Note", "spoki") ?></b>: <?php _e('Choose the button border type', "spoki"); ?>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="product_item_listing_button_margin_top">
								<?php _e('Spece before button', "spoki") ?>
                            </label>
                        </th>
                        <td>
                            <label>
                                <input type="number" id="product_item_listing_button_margin_top"
                                       name="<?php echo SPOKI_OPTIONS ?>[woocommerce][product_item_listing_button_margin_top]"
                                       placeholder="4"
                                       value="<?php echo (isset($this->options['woocommerce']['product_item_listing_button_margin_top']) && $this->options['woocommerce']['product_item_listing_button_margin_top'] !== '') ? $this->options['woocommerce']['product_item_listing_button_margin_top'] : '4' ?>">
                                px
                            </label>
                            <p class="description">
                                <b><?php _e("Note", "spoki") ?></b>: <?php _e('Set the margin top value of the button', "spoki") ?>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="product_item_listing_button_margin_bottom">
								<?php _e('Space after button', "spoki") ?>
                            </label>
                        </th>
                        <td>
                            <label>
                                <input type="number" id="product_item_listing_button_margin_bottom"
                                       name="<?php echo SPOKI_OPTIONS ?>[woocommerce][product_item_listing_button_margin_bottom]"
                                       placeholder="4"
                                       value="<?php echo (isset($this->options['woocommerce']['product_item_listing_button_margin_bottom']) && $this->options['woocommerce']['product_item_listing_button_margin_bottom'] !== '') ? $this->options['woocommerce']['product_item_listing_button_margin_bottom'] : '4' ?>">
                                px
                            </label>
                            <p class="description">
                                <b><?php _e("Note", "spoki") ?></b>: <?php _e('Set the margin bottom value of the button', "spoki") ?>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="product_item_listing_button_font_size">
								<?php _e('Font size', "spoki") ?>
                            </label>
                        </th>
                        <td>
                            <label>
                                <input type="number" id="product_item_listing_button_font_size"
                                       name="<?php echo SPOKI_OPTIONS ?>[woocommerce][product_item_listing_button_font_size]"
                                       placeholder="12"
                                       value="<?php echo (isset($this->options['woocommerce']['product_item_listing_button_font_size']) && $this->options['woocommerce']['product_item_listing_button_font_size'] !== '') ? $this->options['woocommerce']['product_item_listing_button_font_size'] : '12' ?>">
                                px
                            </label>
                            <p class="description">
                                <b><?php _e("Note", "spoki") ?></b>: <?php _e('Set the font size of the button', "spoki") ?>
                            </p>
                        </td>
                    </tr>
                </table>
            </fieldset>
        </div>

        <div <?php if ($current_section != 'single_product') echo "style='display:none'" ?>>
            <br/>
            <br/>
            <h2><?php _e('Product page', "spoki") ?></h2>
            <p><?php _e('Add the WhatsApp button on the product detail page.', "spoki") ?></p>
            <img class="cover-image" src="<?php echo plugins_url() . '/' . SPOKI_PLUGIN_NAME . '/assets/images/product-page-button.png' ?>"/>

            <fieldset <?php if (false == $has_wc) : ?>disabled<?php endif ?>>
                <table class="form-table">
                    <tr>
                        <th>
                            <label for="single_product_button_check">
                                <b><?php _e('Enable', "spoki") ?></b>
                            </label>
                        </th>
                        <td>
                            <input type="checkbox" id="single_product_button_check"
                                   name="<?php echo SPOKI_OPTIONS ?>[woocommerce][single_product_button_check]"
                                   value="1" <?php if (isset($this->options['woocommerce']['single_product_button_check'])) echo checked(1, $this->options['woocommerce']['single_product_button_check'], false) ?>
                            />
                            <label for="single_product_button_check">
								<?php _e('Enable the button', "spoki") ?>
                            </label>
                            <p class="description">
                                <b><?php _e("Note", "spoki") ?></b>: <?php _e('If you enable the chat button you make it visible in the product detail', "spoki") ?>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th>
                            <label for="single_product_button_position">
                                <b><?php _e('Button position', "spoki") ?></b>
                            </label>
                        </th>
                        <td>
							<?php $single_product_button_position = isset($this->options['woocommerce']['single_product_button_position']) ? $this->options['woocommerce']['single_product_button_position'] : 'after_atc' ?>
                            <select name="<?php echo SPOKI_OPTIONS ?>[woocommerce][single_product_button_position]" id="single_product_button_position" class="regular-text">
                                <option value="after_atc" <?php echo $single_product_button_position == 'after_atc' ? 'selected' : '' ?>><?php echo __('After Add to Cart Button', "spoki") ?></option>
                                <option value="after_shortdesc" <?php echo $single_product_button_position == 'after_shortdesc' ? 'selected' : '' ?>><?php echo __('After Short Description', "spoki") ?></option>
                            </select>
                            <p class="description">
                                <b><?php _e("Note", "spoki") ?></b>: <?php _e('Choose where to insert the chat button', "spoki"); ?>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th>
                            <label for="<?php echo SPOKI_OPTIONS ?>[woocommerce][single_product_button_cta]">
                                <b><?php _e('Button text (CTA)', "spoki") ?></b>
                            </label>
                        </th>
                        <td>
                            <input type="text"
                                   id="single_product_button_cta"
                                   class="regular-text"
                                   name="<?php echo SPOKI_OPTIONS ?>[woocommerce][single_product_button_cta]"
                                   value="<?php if (isset($this->options['woocommerce']['single_product_button_cta'])) echo $this->options['woocommerce']['single_product_button_cta'] ?>"
                                   placeholder="<?php _e("Request support on WhatsApp", "spoki") ?>"
                            />
                            <p class="description">
                                <b><?php _e("Note", "spoki") ?></b>: <?php _e('Enter the text visible on the button', "spoki") ?>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th>
                            <label for="<?php echo SPOKI_OPTIONS ?>[woocommerce][single_product_button_text]">
                                <b><?php _e('Customer Message', "spoki") ?></b>
                            </label>
                        </th>
                        <td>
                        <textarea class="regular-text"
                                  name="<?php echo SPOKI_OPTIONS ?>[woocommerce][single_product_button_text]"
                                  id="<?php echo SPOKI_OPTIONS ?>[woocommerce][single_product_button_text]"
                                  rows="5"
                                  placeholder="<?php _e('Hi, I want to buy:', "spoki") ?>"
                        ><?php if (isset($this->options['woocommerce']['single_product_button_text'])) echo $this->options['woocommerce']['single_product_button_text'] ?></textarea>
                            <p class="description">
                                <b><?php _e("Note", "spoki") ?></b>: <?php _e('The customer will send you the following message via WhatsApp whenever press on this button', "spoki") ?>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="single_product_button_color">
								<?php _e('Color', "spoki") ?>
                            </label>
                        </th>
                        <td>
                            <input type="color"
                                   id="single_product_button_color"
                                   name="<?php echo SPOKI_OPTIONS ?>[woocommerce][single_product_button_color]"
                                   value="<?php echo (isset($this->options['woocommerce']['single_product_button_color']) && $this->options['woocommerce']['single_product_button_color'] !== '') ? $this->options['woocommerce']['single_product_button_color'] : '#23D366' ?>"
                            >
                            <p class="description">
                                <b><?php _e("Note", "spoki") ?></b>: <?php _e('Set the background color of the button (Suggested: <i>#23D366</i> - <i>rgb(35, 211, 102)</i>)', "spoki") ?>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th>
                            <label for="single_product_button_border">
                                <b><?php _e('Border type', "spoki") ?></b>
                            </label>
                        </th>
                        <td>
							<?php $single_product_button_border = isset($this->options['woocommerce']['single_product_button_border']) ? $this->options['woocommerce']['single_product_button_border'] : 'rounded' ?>
                            <select name="<?php echo SPOKI_OPTIONS ?>[woocommerce][single_product_button_border]" id="single_product_button_border" class="regular-text">
                                <option value="rounded" <?php echo $single_product_button_border == 'rounded' ? 'selected' : '' ?>><?php echo __('Rounded', "spoki") ?></option>
                                <option value="squared" <?php echo $single_product_button_border == 'squared' ? 'selected' : '' ?>><?php echo __('Squared', "spoki") ?></option>
                            </select>
                            <p class="description">
                                <b><?php _e("Note", "spoki") ?></b>: <?php _e('Choose the button border type', "spoki"); ?>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="single_product_button_margin_top">
								<?php _e('Spece before button', "spoki") ?>
                            </label>
                        </th>
                        <td>
                            <label>
                                <input type="number" id="single_product_button_margin_top"
                                       name="<?php echo SPOKI_OPTIONS ?>[woocommerce][single_product_button_margin_top]"
                                       placeholder="4"
                                       value="<?php echo (isset($this->options['woocommerce']['single_product_button_margin_top']) && $this->options['woocommerce']['single_product_button_margin_top'] !== '') ? $this->options['woocommerce']['single_product_button_margin_top'] : '4' ?>">
                                px
                            </label>
                            <p class="description">
                                <b><?php _e("Note", "spoki") ?></b>: <?php _e('Set the margin top value of the button', "spoki") ?>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="single_product_button_margin_bottom">
								<?php _e('Space after button', "spoki") ?>
                            </label>
                        </th>
                        <td>
                            <label>
                                <input type="number" id="single_product_button_margin_bottom"
                                       name="<?php echo SPOKI_OPTIONS ?>[woocommerce][single_product_button_margin_bottom]"
                                       placeholder="4"
                                       value="<?php echo (isset($this->options['woocommerce']['single_product_button_margin_bottom']) && $this->options['woocommerce']['single_product_button_margin_bottom'] !== '') ? $this->options['woocommerce']['single_product_button_margin_bottom'] : '4' ?>">
                                px
                            </label>
                            <p class="description">
                                <b><?php _e("Note", "spoki") ?></b>: <?php _e('Set the margin bottom value of the button', "spoki") ?>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="single_product_button_font_size">
								<?php _e('Font size', "spoki") ?>
                            </label>
                        </th>
                        <td>
                            <label>
                                <input type="number" id="single_product_button_font_size"
                                       name="<?php echo SPOKI_OPTIONS ?>[woocommerce][single_product_button_font_size]"
                                       placeholder="12"
                                       value="<?php echo (isset($this->options['woocommerce']['single_product_button_font_size']) && $this->options['woocommerce']['single_product_button_font_size'] !== '') ? $this->options['woocommerce']['single_product_button_font_size'] : '12' ?>">
                                px
                            </label>
                            <p class="description">
                                <b><?php _e("Note", "spoki") ?></b>: <?php _e('Set the font size of the button', "spoki") ?>
                            </p>
                        </td>
                    </tr>
                </table>
            </fieldset>
        </div>

        <div <?php if ($current_section != 'cart') echo "style='display:none'" ?> >
            <br/>
            <br/>
            <h2><?php _e('Cart page', "spoki") ?></h2>
            <p><?php _e('Add a WhatsApp button in the cart page.', "spoki") ?></p>
            <img class="cover-image" src="<?php echo plugins_url() . '/' . SPOKI_PLUGIN_NAME . '/assets/images/cart-page-button.png' ?>"/>

            <fieldset <?php if (false == $has_wc) : ?>disabled<?php endif ?>>
                <table class="form-table">
                    <tr>
                        <th>
                            <label for="cart_button_check">
                                <b><?php _e('Enable', "spoki") ?></b>
                            </label>
                        </th>
                        <td>
                            <input type="checkbox" id="cart_button_check"
                                   name="<?php echo SPOKI_OPTIONS ?>[woocommerce][cart_button_check]"
                                   value="1" <?php if (isset($this->options['woocommerce']['cart_button_check'])) echo checked(1, $this->options['woocommerce']['cart_button_check'], false) ?>
                            />
                            <label for="cart_button_check">
								<?php _e('Enable the button', "spoki") ?>
                            </label>
                            <p class="description">
                                <b><?php _e("Note", "spoki") ?></b>: <?php _e('If you enable the chat button you make it visible in the cart page', "spoki") ?>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th>
                            <label for="cart_button_hide_checkout_button_check">
                                <b><?php _e('Hide "Proceed to Checkout" button', "spoki") ?></b>
                            </label>
                        </th>
                        <td>
                            <input type="checkbox" id="cart_button_hide_checkout_button_check"
                                   name="<?php echo SPOKI_OPTIONS ?>[woocommerce][cart_button_hide_checkout_button_check]"
                                   value="1" <?php if (isset($this->options['woocommerce']['cart_button_hide_checkout_button_check'])) echo checked(1, $this->options['woocommerce']['cart_button_hide_checkout_button_check'], false) ?>
                            />
                            <label for="cart_button_hide_checkout_button_check">
								<?php _e('Hide "Proceed to Checkout" button and show the WhatsApp button only in the cart page', "spoki") ?>
                            </label>
                        </td>
                    </tr>
                    <tr>
                        <th>
                            <label for="<?php echo SPOKI_OPTIONS ?>[woocommerce][cart_button_cta]">
                                <b><?php _e('Button text (CTA)', "spoki") ?></b>
                            </label>
                        </th>
                        <td>
                            <input type="text"
                                   id="cart_button_cta"
                                   class="regular-text"
                                   name="<?php echo SPOKI_OPTIONS ?>[woocommerce][cart_button_cta]"
                                   value="<?php if (isset($this->options['woocommerce']['cart_button_cta'])) echo $this->options['woocommerce']['cart_button_cta'] ?>"
                                   placeholder="<?php _e("Order via WhatsApp", "spoki") ?>"
                            />
                            <p class="description">
                                <b><?php _e("Note", "spoki") ?></b>: <?php _e('Enter the text visible on the button', "spoki") ?>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th>
                            <label for="<?php echo SPOKI_OPTIONS ?>[woocommerce][cart_button_text]">
                                <b><?php _e('Customer Message', "spoki") ?></b>
                            </label>
                        </th>
                        <td>
                        <textarea class="regular-text"
                                  name="<?php echo SPOKI_OPTIONS ?>[woocommerce][cart_button_text]"
                                  id="<?php echo SPOKI_OPTIONS ?>[woocommerce][cart_button_text]"
                                  rows="5"
                                  placeholder="<?php _e('Hi, I want to buy:', "spoki") ?>"><?php if (isset($this->options['woocommerce']['cart_button_text'])) echo $this->options['woocommerce']['cart_button_text'] ?></textarea>
                            <p class="description">
                                <b><?php _e("Note", "spoki") ?></b>: <?php _e('The customer will send you the following message via WhatsApp whenever press on this button', "spoki") ?>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="cart_button_color">
								<?php _e('Color', "spoki") ?>
                            </label>
                        </th>
                        <td>
                            <input type="color"
                                   id="cart_button_color"
                                   name="<?php echo SPOKI_OPTIONS ?>[woocommerce][cart_button_color]"
                                   value="<?php echo (isset($this->options['woocommerce']['cart_button_color']) && $this->options['woocommerce']['cart_button_color'] !== '') ? $this->options['woocommerce']['cart_button_color'] : '#23D366' ?>"
                            >
                            <p class="description">
                                <b><?php _e("Note", "spoki") ?></b>: <?php _e('Set the background color of the button (Suggested: <i>#23D366</i> - <i>rgb(35, 211, 102)</i>)', "spoki") ?>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th>
                            <label for="cart_button_border">
                                <b><?php _e('Border type', "spoki") ?></b>
                            </label>
                        </th>
                        <td>
							<?php $cart_button_border = isset($this->options['woocommerce']['cart_button_border']) ? $this->options['woocommerce']['cart_button_border'] : 'rounded' ?>
                            <select name="<?php echo SPOKI_OPTIONS ?>[woocommerce][cart_button_border]" id="cart_button_border" class="regular-text">
                                <option value="rounded" <?php echo $cart_button_border == 'rounded' ? 'selected' : '' ?>><?php echo __('Rounded', "spoki") ?></option>
                                <option value="squared" <?php echo $cart_button_border == 'squared' ? 'selected' : '' ?>><?php echo __('Squared', "spoki") ?></option>
                            </select>
                            <p class="description">
                                <b><?php _e("Note", "spoki") ?></b>: <?php _e('Choose the button border type', "spoki"); ?>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="cart_button_margin_top">
								<?php _e('Spece before button', "spoki") ?>
                            </label>
                        </th>
                        <td>
                            <label>
                                <input type="number" id="cart_button_margin_top"
                                       name="<?php echo SPOKI_OPTIONS ?>[woocommerce][cart_button_margin_top]"
                                       placeholder="4"
                                       value="<?php echo (isset($this->options['woocommerce']['cart_button_margin_top']) && $this->options['woocommerce']['cart_button_margin_top'] !== '') ? $this->options['woocommerce']['cart_button_margin_top'] : '4' ?>">
                                px
                            </label>
                            <p class="description">
                                <b><?php _e("Note", "spoki") ?></b>: <?php _e('Set the margin top value of the button', "spoki") ?>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="cart_button_margin_bottom">
								<?php _e('Space after button', "spoki") ?>
                            </label>
                        </th>
                        <td>
                            <label>
                                <input type="number" id="cart_button_margin_bottom"
                                       name="<?php echo SPOKI_OPTIONS ?>[woocommerce][cart_button_margin_bottom]"
                                       placeholder="4"
                                       value="<?php echo (isset($this->options['woocommerce']['cart_button_margin_bottom']) && $this->options['woocommerce']['cart_button_margin_bottom'] !== '') ? $this->options['woocommerce']['cart_button_margin_bottom'] : '4' ?>">
                                px
                            </label>
                            <p class="description">
                                <b><?php _e("Note", "spoki") ?></b>: <?php _e('Set the margin bottom value of the button', "spoki") ?>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="cart_button_font_size">
								<?php _e('Font size', "spoki") ?>
                            </label>
                        </th>
                        <td>
                            <label>
                                <input type="number" id="cart_button_font_size"
                                       name="<?php echo SPOKI_OPTIONS ?>[woocommerce][cart_button_font_size]"
                                       placeholder="12"
                                       value="<?php echo (isset($this->options['woocommerce']['cart_button_font_size']) && $this->options['woocommerce']['cart_button_font_size'] !== '') ? $this->options['woocommerce']['cart_button_font_size'] : '12' ?>">
                                px
                            </label>
                            <p class="description">
                                <b><?php _e("Note", "spoki") ?></b>: <?php _e('Set the font size of the button', "spoki") ?>
                            </p>
                        </td>
                    </tr>
                </table>
            </fieldset>
        </div>

		<?php if (true == $has_wc) : submit_button(null, 'primary', 'submit-templates'); else : ?>
            <p>
				<?php _e("Install and activate the <strong>WooCommerce</strong> plugin to enable the Spoki features for WooCommerce.", "spoki") ?>
            </p>
		<?php endif ?>
    </div>

<?php if ($is_current_tab): ?>
    <script>
        document.addEventListener("DOMContentLoaded", function () {

            // Handle templates
            const templates = {
                "order_created": {
                    "en": "👋 Hi [FIRST_NAME], your order n° [ORDER_NUMBER] 🛍 for the store [SHOP_NAME] has been created! 👍 Do you need support? ➡️➡️➡️ [CONTACT_LINK] <i>do not reply to this message</i>",
                    "it": "👋 Ciao [FIRST_NAME], il tuo ordine n°[ORDER_NUMBER] 🛍 del negozio [SHOP_NAME] è stato creato! 👍 Hai bisogno di aiuto? ➡️➡️➡️ [CONTACT_LINK] <i>non rispondere a questo messaggio</i>",
                    "es": "👋 Hola [FIRST_NAME], tu número de pedido [ORDER_NUMBER] 🛍 de la tienda [SHOP_NAME] se ha creado 👍 ¿Necesitas ayuda? ➡️➡️➡️ [CONTACT_LINK] <i>no contestes a este mensaje</i>",
                    "pt": "👋 Olá [FIRST_NAME], o  número do pedido [ORDER_NUMBER] 🛍 da loja [SHOP_NAME] foi criado 👍 Precisa de ajuda? ➡️➡️➡️ [CONTACT_LINK] <i>não responda a essa mensagem</i>",
                    "fr": "👋 Salut [FIRST_NAME], votre commande n°[ORDER_NUMBER] 🛍 de votre compte [SHOP_NAME] a été créée!👍  Vous avez besoin d’aide? ➡️➡️➡️ [CONTACT_LINK] <i>ne pas répondre</i>",
                },
                "order_updated": {
                    "en": "👋 Hi [FIRST_NAME], your order n° [ORDER_NUMBER] 🛍 for the store [SHOP_NAME] has been updated and its status is [ORDER_STATUS]! 👍 Do you need support? ➡️➡️➡️ [CONTACT_LINK] <i>do not reply to this message</i>",
                    "it": "👋 Ciao [FIRST_NAME], il tuo ordine n°[ORDER_NUMBER] 🛍 del negozio [SHOP_NAME] è stato aggiornato e il suo stato è [ORDER_STATUS]. Hai bisogno di aiuto? ➡️➡️➡️ [CONTACT_LINK] <i>non rispondere a questo messaggio</i>",
                    "es": "👋 Hola [FIRST_NAME], tu número de pedido [ORDER_NUMBER] 🛍 de la tienda [SHOP_NAME] ha sido actualizado y su estado es [ORDER_STATUS]. 👍 ¿Necesitas ayuda? ➡️➡️➡️ [CONTACT_LINK] <i>no contestes a este mensaje</i>",
                    "pt": "👋 Olá [FIRST_NAME], o número do pedido [ORDER_NUMBER] 🛍 da loja [SHOP_NAME] foi atualizado e seu status é [ORDER_STATUS].👍 Precisa de ajuda? ➡️➡️➡️ [CONTACT_LINK] <i>não responda a essa mensagem</i>",
                    "fr": "👋 Salut [FIRST_NAME], votre commande n°[ORDER_NUMBER] 🛍 de votre compte [SHOP_NAME] a été mise à jour et son état est [ORDER_STATUS]. 👍 Vous avez besoin d’aide? ➡️➡️➡️ [CONTACT_LINK] <i>ne pas répondre</i>",
                },
                "order_deleted": {
                    "en": "👋 Hi [FIRST_NAME], your order n° [ORDER_NUMBER] 🛍 for the store [SHOP_NAME] has been updated and its status is Cancelled! 👍 Do you need support? ➡️➡️➡️ [CONTACT_LINK] <i>do not reply to this message</i>",
                    "it": "👋 Ciao [FIRST_NAME], il tuo ordine n°[ORDER_NUMBER] 🛍 del negozio [SHOP_NAME] è stato aggiornato e il suo stato è Annullato. Hai bisogno di aiuto? ➡️➡️➡️ [CONTACT_LINK] <i>non rispondere a questo messaggio</i>",
                    "es": "👋 Hola [FIRST_NAME], tu número de pedido [ORDER_NUMBER] 🛍 de la tienda [SHOP_NAME] ha sido actualizado y su estado es Cancelado. 👍 ¿Necesitas ayuda? ➡️➡️➡️ [CONTACT_LINK] <i>no contestes a este mensaje</i>",
                    "pt": "👋 Olá [FIRST_NAME], o número do pedido [ORDER_NUMBER] 🛍 da loja [SHOP_NAME] foi atualizado e seu status é Cancelled.👍 Precisa de ajuda? ➡️➡️➡️ [CONTACT_LINK] <i>não responda a essa mensagem</i>",
                    "fr": "👋 Salut [FIRST_NAME], votre commande n°[ORDER_NUMBER] 🛍 de votre compte [SHOP_NAME] a été mise à jour et son état est Annulé. 👍 Vous avez besoin d’aide? ➡️➡️➡️ [CONTACT_LINK] <i>ne pas répondre</i>",
                },
                "leave_review": {
                    "en": "Hi [FIRST_NAME], thank you for purchasing from [SHOP_NAME]! How satisfied are you with your purchase? Leave us a review here [REVIEW_LINK] <i>do not reply to this message</i>",
                    "it": "Ciao [FIRST_NAME], grazie di aver acquistato da [SHOP_NAME]! Quanto sei soddisfatto del tuo acquisto? Lasciaci una recensione qui [REVIEW_LINK] <i>non rispondere a questo messaggio</i>",
                    "es": "Hola [FIRST_NAME], ¡gracias por haber comprado en [SHOP_NAME]! ¿Cuánto estás satisfecho de tu compra? Déjanos una reseña aquí [REVIEW_LINK] <i>no contestes a este mensaje</i>",
                    "pt": "Olá [FIRST_NAME], obrigado por comprar em [SHOP_NAME]! Quão satisfeito você está com sua compra? Deixe-nos um comentário aqui [REVIEW_LINK] <i>não responda a esta mensagem</i>",
                    "fr": "Salut [FIRST_NAME], merci d'avoir acheté chez [SHOP_NAME]! Comment étiez-vous satisfait de votre achat? Laissez un commentaire ici [REVIEW_LINK] <i>ne pas répondre</i>",
                },
                "tracking": {
                    "en": "👋 Hi [FIRST_NAME], we have some news about your order n° [ORDER_NUMBER] 🛍 for the store [SHOP_NAME]! Here the shipping info: [SHIPPING_INFO]👍 Do you need support? ➡️➡️➡️ [CONTACT_LINK] <i>do not reply to this message</i>",
                    "it": "👋 Ciao [FIRST_NAME],abbiamo delle novità sul tracciamento del tuo ordine n°[ORDER_NUMBER] 🛍 del negozio [SHOP_NAME] 🚀 Ecco le informazioni sulla spedizione: [SHIPPING_INFO]. Hai bisogno di aiuto? ➡️➡️➡️ [CONTACT_LINK]  <i>non rispondere a questo messaggio</i>",
                    "es": "👋 Hola [FIRST_NAME], tu número de pedido [ORDER_NUMBER] 🛍 de la tienda [SHOP_NAME] ha sido enviado 🚀  Aquí está la información de envío: [SHIPPING_INFO]. 👍 ¿Necesitas ayuda? ➡️➡️➡️ [CONTACT_LINK] <i>no contestes a este mensaje</i>",
                    "pt": "👋 Olá [FIRST_NAME], temos notícias sobre o rastreamento de seu pedido nº [ORDER_NUMBER] 🛍 da loja [SHOP_NAME] 🚀 Aqui estão as informações de envio: [SHIPPING_INFO]. Precisa de ajuda? ➡️➡️➡️ [CONTACT_LINK] <i>não responda a essa mensagem</i>",
                    "fr": "👋 Salut [FIRST_NAME], il y a des nouvelles des données de poursuite de votre commande n°[ORDER_NUMBER] 🛍 de votre compte [SHOP_NAME] 🚀  Voici les informations: [SHIPPING_INFO]. Vous avez besoin d’aide? ➡️➡️➡️ [CONTACT_LINK] <i>ne pas répondre</i>",
                },
            };

            const test_links = {
                "en": "https://app.spoki.it/wd/0f03408d-c637-44ce-975a-c919b6d844c8/",
                "it": "https://app.spoki.it/wd/2d2bdf73-f868-4b98-8075-fa987b92a1b0/",
                "es": "https://app.spoki.it/wd/74b0985c-fa11-408a-b6f5-378b1313aa95/",
                "pt": "https://app.spoki.it/wd/1f4b05ce-e53b-49fa-a0cf-36612cdc0ffb/",
                "fr": "https://app.spoki.it/wd/0e5c1623-81b0-402d-8e86-8f73d2c69b64/",
            };

            function setTemplates(lan) {
                const language = lan.substr(0, 2);
                Object.keys(templates).forEach(key => {
                    document.getElementById(`${key}_template`).innerHTML = templates[key][language] || templates[key]['en'];
                });
            }

            function setTestLink(lan) {
                const language = lan.substr(0, 2);
                Object.keys(test_links).forEach(key => {
                    document.getElementById('test-notifications-btn').href = test_links[language] || test_links['en'];
                });
            }

            setTemplates("<?php echo Spoki()->shop['language'] ?>");
            setTestLink("<?php echo Spoki()->shop['language'] ?>");
            document.getElementById('language').addEventListener('change', e => {
                setTemplates(e.target.value);
                setTestLink(e.target.value);
            });

            // Check notifications status
            const hasActiveNotification = !!Array.from(document.querySelectorAll('.notification-check[checked]')).length;
            document.getElementById(`notifications-${hasActiveNotification ? 'success' : 'warning'}`).style = '';

            function onCheckTemplates(check) {
                Array.from(document.querySelectorAll('.notification-check')).forEach(el => {
                    if (check) {
                        el.setAttribute('checked', 'checked');
                    } else {
                        el.removeAttribute('checked');
                    }
                });
                document.getElementsByName('submit-templates')[0].click();
            }

            document.querySelector('#notifications-success a').addEventListener('click', () => onCheckTemplates(false));
            document.querySelector('#notifications-warning a').addEventListener('click', () => onCheckTemplates(true));
        });
    </script>
<?php endif; ?>