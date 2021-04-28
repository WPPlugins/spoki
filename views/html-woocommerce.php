<?php
$has_wc = is_plugin_active('woocommerce/woocommerce.php');
$sections = ['order_status', 'single_product', 'product_item', 'cart'];
$current_section = isset($_GET['section']) && in_array($_GET['section'], $sections) ? $_GET['section'] : $sections[0];

if (false == $has_wc) : ?>
    <div class="notice notice-error">
        <p>
			<?php _e("Install and activate the <strong>WooCommerce</strong> plugin to enable the Spoki features for WooCommerce.", "spoki") ?>
        </p>
    </div>
<?php endif ?>


<div <?php if ($GLOBALS['current_tab'] != 'WooCommerce') echo 'style="display:none"' ?>>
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
        <p><?php _e('Send order notifications via WhatsApp to your customer.<br/>Select the order statuses to send to your customer.', "spoki") ?></p>
        <p class="description">
            * <?php _e('The Custom fields, eg: [FIRST_NAME] present within the templates, are fields that Spoki will automatically fill with information relating to the store.', "spoki") ?>
        </p>
        <fieldset <?php if (false == $has_wc) : ?>disabled<?php endif ?>>
            <table class="form-table">
                <tr>
                    <td>
                        <input type="checkbox" id="check_order_created"
                               name="<?php echo SPOKI_OPTIONS ?>[woocommerce][order_created]"
                               value="1" <?php if (isset($this->options['woocommerce']['order_created'])) echo checked(1, $this->options['woocommerce']['order_created'], false) ?>>
                        <label for="check_order_created"><?php _e('Order created', "spoki") ?></label>
                        <blockquote>
                            <code>
								<?php _e("👋 Hi [FIRST_NAME], your order n° \"[ORDER_NUMBER]\" 🛍 for the store [SHOP_NAME] has been created! 👍 Need support? ➡️➡️➡️ [CONTACT_LINK]", "spoki") ?>
                            </code>
                        </blockquote>
                    </td>
                </tr>
                <tr>
                    <td>
                        <input type="checkbox" id="check_order_updated"
                               name="<?php echo SPOKI_OPTIONS ?>[woocommerce][order_updated]"
                               value="1" <?php if (isset($this->options['woocommerce']['order_updated'])) echo checked(1, $this->options['woocommerce']['order_updated'], false) ?>>
                        <label for="check_order_updated"><?php _e('Order updated', "spoki") ?></label>
                        <blockquote>
                            <code>
								<?php _e("👋 Hi [FIRST_NAME], your order n° \"[ORDER_NUMBER]\" 🛍 for the store [SHOP_NAME] has been updated and its status is \"[ORDER_STATUS]\". Need support? ➡️➡️➡️ [CONTACT_LINK]", "spoki") ?>
                            </code>
                        </blockquote>
                    </td>
                </tr>
                <tr>
                    <td>
                        <input type="checkbox" id="check_order_deleted"
                               name="<?php echo SPOKI_OPTIONS ?>[woocommerce][order_deleted]"
                               value="1" <?php if (isset($this->options['woocommerce']['order_deleted'])) echo checked(1, $this->options['woocommerce']['order_deleted'], false) ?>>
                        <label for="check_order_deleted"><?php _e('Order deleted', "spoki") ?></label>
                        <blockquote>
                            <code>
								<?php _e("👋 Hi [FIRST_NAME], your order n° \"[ORDER_NUMBER]\" 🛍 for the store [SHOP_NAME] has been updated and its status is CANCELED. Need support? ➡️➡️➡️ [CONTACT_LINK]", "spoki") ?>
                            </code>
                        </blockquote>
                    </td>
                </tr>
                <tr>
                    <td>
                        <input type="checkbox" id="check_order_note_added"
                               name="<?php echo SPOKI_OPTIONS ?>[woocommerce][order_note_added]"
                               value="1" <?php if (isset($this->options['woocommerce']['order_note_added'])) echo checked(1, $this->options['woocommerce']['order_note_added'], false) ?>>
                        <label for="check_order_note_added"><?php _e('Tracking number added', "spoki") ?></label>
                        <blockquote>
                            <code>
								<?php _e("👋 Hi [FIRST_NAME], your order n° \"[ORDER_NUMBER]\" 🛍 for the store [SHOP_NAME] has been shipped! 🚀 Here the shipping info: [SHIPPING_INFO] Need support? ➡️➡️➡️ [CONTACT_LINK]", "spoki") ?>
                            </code>
                        </blockquote>
                        <p class="description">
                            * <?php _e("All the fields relating to the Tracking Number are automatic except for the [SHIPPING_INFO] field that you will have to fill in by inserting in the note: “[tracking] followed by the tracking number” that you want to insert in the note. GLS integrates automatically!", "spoki") ?></p>
                        <img class="example" src="<?php echo plugins_url() . '/' . SPOKI_PLUGIN_NAME . '/assets/images/tracking_example.png' ?>"/>
                    </td>
                </tr>
				<?php /*
                <tr>
                    <td>
                        <input type="checkbox" id="check_cart_abandoned"
                               name="<?php echo SPOKI_OPTIONS ?>[woocommerce][cart_abandoned]"
                               value="1" <?php if (isset($this->options['woocommerce']['cart_abandoned'])) echo checked(1, $this->options['woocommerce']['cart_abandoned'], false) ?>>
                        <label for="check_cart_abandoned"><?php _e('Cart abandoned', "spoki") ?></label>
                        <blockquote>
                            <code>message here</code>
                        </blockquote>
                    </td>
                </tr>
                */ ?>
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
                            * <?php _e('If you enable the chat button, you make it visible in the product list', "spoki") ?>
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
                            * <?php _e('Enter the text visible on the button', "spoki") ?>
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
                            * <?php _e('Preset message in chat that the customer can send via a button to request product information', "spoki") ?>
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
                            * <?php _e('Set the background color of the button (Suggested: <i>#23D366</i> - <i>rgb(35, 211, 102)</i>)', "spoki") ?>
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
                            * <?php _e('Choose the button border type', "spoki"); ?>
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
                                   value="<?php echo (isset($this->options['woocommerce']['product_item_listing_button_margin_top']) && $this->options['woocommerce']['product_item_listing_button_margin_top'] !== '') ? $this->options['woocommerce']['product_item_listing_button_margin_top'] : '4' ?>">
                            px
                        </label>
                        <p class="description">
                            * <?php _e('Set the margin top value of the button', "spoki") ?>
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
                                   value="<?php echo (isset($this->options['woocommerce']['product_item_listing_button_margin_bottom']) && $this->options['woocommerce']['product_item_listing_button_margin_bottom'] !== '') ? $this->options['woocommerce']['product_item_listing_button_margin_bottom'] : '4' ?>">
                            px
                        </label>
                        <p class="description">
                            * <?php _e('Set the margin bottom value of the button', "spoki") ?>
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
                            * <?php _e('If you enable the chat button you make it visible in the product detail', "spoki") ?>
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
                            * <?php _e('Choose where to insert the chat button', "spoki"); ?>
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
                            * <?php _e('Enter the text visible on the button', "spoki") ?>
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
                            * <?php _e('The customer will send you the following message via WhatsApp whenever press on this button', "spoki") ?>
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
                            * <?php _e('Set the background color of the button (Suggested: <i>#23D366</i> - <i>rgb(35, 211, 102)</i>)', "spoki") ?>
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
                            * <?php _e('Choose the button border type', "spoki"); ?>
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
                                   value="<?php echo (isset($this->options['woocommerce']['single_product_button_margin_top']) && $this->options['woocommerce']['single_product_button_margin_top'] !== '') ? $this->options['woocommerce']['single_product_button_margin_top'] : '4' ?>">
                            px
                        </label>
                        <p class="description">
                            * <?php _e('Set the margin top value of the button', "spoki") ?>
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
                                   value="<?php echo (isset($this->options['woocommerce']['single_product_button_margin_bottom']) && $this->options['woocommerce']['single_product_button_margin_bottom'] !== '') ? $this->options['woocommerce']['single_product_button_margin_bottom'] : '4' ?>">
                            px
                        </label>
                        <p class="description">
                            * <?php _e('Set the margin bottom value of the button', "spoki") ?>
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
                            * <?php _e('If you enable the chat button you make it visible in the cart page', "spoki") ?>
                        </p>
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
                            * <?php _e('Enter the text visible on the button', "spoki") ?>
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
                            * <?php _e('The customer will send you the following message via WhatsApp whenever press on this button', "spoki") ?>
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
                            * <?php _e('Set the background color of the button (Suggested: <i>#23D366</i> - <i>rgb(35, 211, 102)</i>)', "spoki") ?>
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
                            * <?php _e('Choose the button border type', "spoki"); ?>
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
                                   value="<?php echo (isset($this->options['woocommerce']['cart_button_margin_top']) && $this->options['woocommerce']['cart_button_margin_top'] !== '') ? $this->options['woocommerce']['cart_button_margin_top'] : '4' ?>">
                            px
                        </label>
                        <p class="description">
                            * <?php _e('Set the margin top value of the button', "spoki") ?>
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
                                   value="<?php echo (isset($this->options['woocommerce']['cart_button_margin_bottom']) && $this->options['woocommerce']['cart_button_margin_bottom'] !== '') ? $this->options['woocommerce']['cart_button_margin_bottom'] : '4' ?>">
                            px
                        </label>
                        <p class="description">
                            * <?php _e('Set the margin bottom value of the button', "spoki") ?>
                        </p>
                    </td>
                </tr>
            </table>
        </fieldset>
    </div>

	<?php if (true == $has_wc) : submit_button(); else : ?>
        <p>
			<?php _e("Install and activate the <strong>WooCommerce</strong> plugin to enable the Spoki features for WooCommerce.", "spoki") ?>
        </p>
	<?php endif ?>
</div>