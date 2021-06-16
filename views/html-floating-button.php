<?php
$has_wc = is_plugin_active('woocommerce/woocommerce.php');
?>
<div <?php if ($GLOBALS['current_tab'] != 'Floating Button') echo 'style="display:none"' ?>>
    <h2 class="title"><?php _e('Floating Button', "spoki") ?></h2>
    <p class="description">
		<?php _e("Insert the fixed WhatsApp chat button on your website and receive information requests from your customers, to your number.", "spoki") ?>
    </p>
    <img class="cover-image" src="<?php echo plugins_url() . '/' . SPOKI_PLUGIN_NAME . '/assets/images/home-page-button.png' ?>"/>
    <table class="form-table" role="presentation">
        <tr>
            <th scope="row">
                <label for="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_check]">
					<?php _e('Enable', "spoki") ?>
                </label>
            </th>
            <td>
                <input type="checkbox" id="fixed_support_button_check"
                       name="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_check]"
                       value="1" <?php if (isset($this->options['buttons']['fixed_support_button_check'])) echo checked(1, $this->options['buttons']['fixed_support_button_check'], false) ?>>

                <label for="fixed_support_button_check"><?php _e('Enable the button', "spoki") ?></label>
                <p class="description">
                    <b><?php _e("Note", "spoki") ?></b>: <?php _e('If you enable the chat button you make it visible on all pages of the site', "spoki") ?>
                </p>
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_text]">
					<?php _e('Customer Message', "spoki") ?>
                </label>
            </th>
            <td>
                <textarea class="regular-text"
                          name="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_text]"
                          cols="50" rows="10"
                          placeholder="<?php _e('Hi, I would like to receive more information about your business', "spoki") ?>"><?php if (isset($this->options['buttons']['fixed_support_button_text']) && $this->options['buttons']['fixed_support_button_text'] !== '') echo $this->options['buttons']['fixed_support_button_text'] ?></textarea>
                <p class="description">
                    <b><?php _e("Note", "spoki") ?></b>: <?php _e('Preset message in chat that the customer can send via button to start a conversation', "spoki") ?>
                </p>
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_position]">
					<?php _e('Position', "spoki") ?>
                </label>
            </th>
            <td>
                <label class="checkbox" for="fixed_support_button_position_left" style="margin-right: 8px">
                    <input type="radio" id="fixed_support_button_position_left" name="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_position]"
                           value="Left" <?php if (isset($this->options['buttons']['fixed_support_button_position']) && $this->options['buttons']['fixed_support_button_position'] == 'Left') echo 'checked' ?> />
                    <span><?php _e('Left', "spoki"); ?></span>
                </label>
                <label class="checkbox" for="fixed_support_button_position_right">
                    <input type="radio" id="fixed_support_button_position_right" name="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_position]"
                           value="Right" <?php if (isset($this->options['buttons']['fixed_support_button_position']) && $this->options['buttons']['fixed_support_button_position'] == 'Right') echo 'checked' ?> />
                    <span><?php _e('Right', "spoki"); ?></span>
                </label>
                <p class="description">
                    <b><?php _e("Note", "spoki") ?></b>: <?php _e('Select where to display the button on the screen', "spoki") ?>
                </p>
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="fixed_support_button_color">
					<?php _e('Color', "spoki") ?>
                </label>
            </th>
            <td>
                <input type="color"
                       id="fixed_support_button_color"
                       name="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_color]"
                       value="<?php echo (isset($this->options['buttons']['fixed_support_button_color']) && $this->options['buttons']['fixed_support_button_color'] !== '') ? $this->options['buttons']['fixed_support_button_color'] : '#23D366' ?>"
                >
                <p class="description">
                    <b><?php _e("Note", "spoki") ?></b>: <?php _e('Set the background color of the button (Suggested: <i>#23D366</i> - <i>rgb(35, 211, 102)</i>)', "spoki") ?>
                </p>
            </td>
        </tr>
        <tr>
            <th>
                <label for="fixed_support_button_border">
                    <b><?php _e('Border type', "spoki") ?></b>
                </label>
            </th>
            <td>
				<?php $fixed_support_button_border = isset($this->options['buttons']['fixed_support_button_border']) ? $this->options['buttons']['fixed_support_button_border'] : 'circle' ?>
                <select name="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_border]" id="fixed_support_button_border" class="regular-text">
                    <option value="circle" <?php echo $fixed_support_button_border == 'circle' ? 'selected' : '' ?>><?php echo __('Circle', "spoki") ?></option>
                    <option value="squared" <?php echo $fixed_support_button_border == 'squared' ? 'selected' : '' ?>><?php echo __('Squared', "spoki") ?></option>
                    <option value="rounded" <?php echo $fixed_support_button_border == 'rounded' ? 'selected' : '' ?>><?php echo __('Rounded', "spoki") ?></option>
                </select>
                <p class="description">
                    <b><?php _e("Note", "spoki") ?></b>: <?php _e('Choose the button border type', "spoki"); ?>
                </p>
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="fixed_support_button_side_space">
					<?php _e('Space from side', "spoki") ?>
                </label>
            </th>
            <td>
                <label>
                    <input type="number" id="fixed_support_button_side_space"
                           name="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_side_space]"
                           placeholder="12"
                           value="<?php echo (isset($this->options['buttons']['fixed_support_button_side_space']) && $this->options['buttons']['fixed_support_button_side_space'] !== '') ? $this->options['buttons']['fixed_support_button_side_space'] : '12' ?>">
                    px
                </label>
                <p class="description">
                    <b><?php _e("Note", "spoki") ?></b>: <?php _e('Set the space from the left/right side of the screen', "spoki") ?>
                </p>
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="fixed_support_button_bottom_space">
					<?php _e('Space from bottom', "spoki") ?>
                </label>
            </th>
            <td>
                <label>
                    <input type="number" id="fixed_support_button_bottom_space"
                           name="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_bottom_space]"
                           placeholder="12"
                           value="<?php echo (isset($this->options['buttons']['fixed_support_button_bottom_space']) && $this->options['buttons']['fixed_support_button_bottom_space'] !== '') ? $this->options['buttons']['fixed_support_button_bottom_space'] : '12' ?>">
                    px
                </label>
                <p class="description">
                    <b><?php _e("Note", "spoki") ?></b>: <?php _e('Set the space from the bottom of the screen', "spoki") ?>
                </p>
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="fixed_support_button_size">
					<?php _e('Size', "spoki") ?>
                </label>
            </th>
            <td>
                <label>
                    <input type="number" id="fixed_support_button_size"
                           name="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_size]"
                           placeholder="50"
                           value="<?php echo (isset($this->options['buttons']['fixed_support_button_size']) && $this->options['buttons']['fixed_support_button_size'] !== '') ? $this->options['buttons']['fixed_support_button_size'] : '50' ?>">
                    px
                </label>
                <p class="description">
                    <b><?php _e("Note", "spoki") ?></b>: <?php _e('Set the size of the button', "spoki") ?>
                </p>
            </td>
        </tr>
    </table>
    <br/>
    <hr/>
    <h3><?php _e('Label', "spoki") ?></h3>
    <p class="description">
		<?php _e("Display a label for your floating button to entice the user to click on the button.", "spoki") ?>
    </p>
    <table class="form-table" role="presentation">
        <tr>
            <th scope="row">
                <label for="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_show_label]">
					<?php _e('Enable label', "spoki") ?>
                </label>
            </th>
            <td>
                <input type="checkbox" id="fixed_support_button_show_label"
                       name="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_show_label]"
                       value="1" <?php if (isset($this->options['buttons']['fixed_support_button_show_label'])) echo checked(1, $this->options['buttons']['fixed_support_button_show_label'], false) ?>>

                <label for="fixed_support_button_show_label"><?php _e('Show label', "spoki") ?></label>
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="fixed_support_button_label_delay">
					<?php _e('Delay', "spoki") ?>
                </label>
            </th>
            <td>
                <label>
                    <input type="number" id="fixed_support_button_label_delay"
                           name="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_label_delay]"
                           min="0"
                           value="<?php echo (isset($this->options['buttons']['fixed_support_button_label_delay']) && $this->options['buttons']['fixed_support_button_label_delay'] !== '') ? $this->options['buttons']['fixed_support_button_label_delay'] : '0' ?>">
					<?php _e('seconds', "spoki") ?>
                </label>
                <p class="description">
                    <b><?php _e("Note", "spoki") ?></b>: <?php _e('Show the label after this delay (0 = immediately)', "spoki") ?>
                </p>
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_show_label_on_hover]">
					<?php _e('Show on hover', "spoki") ?>
                </label>
            </th>
            <td>
                <input type="checkbox" id="fixed_support_button_show_label_on_hover"
                       name="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_show_label_on_hover]"
                       value="1" <?php if (isset($this->options['buttons']['fixed_support_button_show_label_on_hover'])) echo checked(1, $this->options['buttons']['fixed_support_button_show_label_on_hover'], false) ?>>

                <label for="fixed_support_button_show_label_on_hover"><?php _e('Show label only on button hover', "spoki") ?></label>
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_label_content]">
					<?php _e('Customer Message', "spoki") ?>
                </label>
            </th>
            <td>
                <textarea class="regular-text" rows="1"
                          name="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_label_content]"
                          placeholder="<?php _e('Chat with us 👋', "spoki") ?>"><?php if (isset($this->options['buttons']['fixed_support_button_label_content']) && $this->options['buttons']['fixed_support_button_label_content'] !== '') echo $this->options['buttons']['fixed_support_button_label_content'] ?></textarea>
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="fixed_support_button_label_font_size">
					<?php _e('Font size', "spoki") ?>
                </label>
            </th>
            <td>
                <label>
                    <input type="number" id="fixed_support_button_label_font_size"
                           name="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_label_font_size]"
                           placeholder="16"
                           value="<?php echo (isset($this->options['buttons']['fixed_support_button_label_font_size']) && $this->options['buttons']['fixed_support_button_label_font_size'] !== '') ? $this->options['buttons']['fixed_support_button_label_font_size'] : '16' ?>">
                    px
                </label>
                <p class="description">
                    <b><?php _e("Note", "spoki") ?></b>: <?php _e('Set the font size of the label', "spoki") ?>
                </p>
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="fixed_support_button_label_text_color">
					<?php _e('Color', "spoki") ?>
                </label>
            </th>
            <td>
                <input type="color"
                       id="fixed_support_button_label_text_color"
                       name="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_label_text_color]"
                       value="<?php echo (isset($this->options['buttons']['fixed_support_button_label_text_color']) && $this->options['buttons']['fixed_support_button_label_text_color'] !== '') ? $this->options['buttons']['fixed_support_button_label_text_color'] : '#333333' ?>"
                >
                <p class="description">
                    <b><?php _e("Note", "spoki") ?></b>: <?php _e('Set the color of the text of the label (Suggested: <i>#333333</i> - <i>rgb(51, 51, 51)</i>)', "spoki") ?>
                </p>
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="fixed_support_button_label_background_color">
					<?php _e('Background Color', "spoki") ?>
                </label>
            </th>
            <td>
                <input type="color"
                       id="fixed_support_button_label_background_color"
                       name="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_label_background_color]"
                       value="<?php echo (isset($this->options['buttons']['fixed_support_button_label_background_color']) && $this->options['buttons']['fixed_support_button_label_background_color'] !== '') ? $this->options['buttons']['fixed_support_button_label_background_color'] : '#FFFFFF' ?>"
                >
                <p class="description">
                    <b><?php _e("Note", "spoki") ?></b>: <?php _e('Set the background color of the label (Suggested: <i>#FFFFFF</i> - <i>rgb(255, 255, 255)</i>)', "spoki") ?>
                </p>
            </td>
        </tr>
    </table>
    <br/>
    <hr/>
    <h3><?php _e('Pop-up', "spoki") ?></h3>
    <p class="description">
		<?php _e("Show the unread message pop-up to entice the user to click on the button.", "spoki") ?>
    </p>
    <table class="form-table" role="presentation">
        <tr>
            <th scope="row">
                <label for="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_show_popup]">
					<?php _e('Enable pop-up', "spoki") ?>
                </label>
            </th>
            <td>
                <input type="checkbox" id="fixed_support_button_show_popup"
                       name="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_show_popup]"
                       value="1" <?php if (isset($this->options['buttons']['fixed_support_button_show_popup'])) echo checked(1, $this->options['buttons']['fixed_support_button_show_popup'], false) ?>>

                <label for="fixed_support_button_show_label"><?php _e('Show pop-up', "spoki") ?></label>
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="fixed_support_button_popup_delay">
					<?php _e('Delay', "spoki") ?>
                </label>
            </th>
            <td>
                <label>
                    <input type="number" id="fixed_support_button_popup_delay"
                           name="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_popup_delay]"
                           min="0"
                           value="<?php echo (isset($this->options['buttons']['fixed_support_button_popup_delay']) && $this->options['buttons']['fixed_support_button_popup_delay'] !== '') ? $this->options['buttons']['fixed_support_button_popup_delay'] : '0' ?>">
					<?php _e('seconds', "spoki") ?>
                </label>
                <p class="description">
                    <b><?php _e("Note", "spoki") ?></b>: <?php _e('Show the pop-up after this delay (0 = immediately)', "spoki") ?>
                </p>
            </td>
        </tr>
    </table>
    <br/>
    <hr/>
    <h3><?php _e('Visibility rules', "spoki") ?></h3>
    <p class="description">
		<?php _e("Set custom visibility rules for the floating button.", "spoki") ?>
    </p>
    <table class="form-table" role="presentation">
        <tr>
            <th scope="row">
                <label for="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_hide_mobile]">
					<?php _e('Hide on Mobile', "spoki") ?>
                </label>
            </th>
            <td>
                <input type="checkbox" id="fixed_support_button_hide_mobile"
                       name="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_hide_mobile]"
                       value="1" <?php if (isset($this->options['buttons']['fixed_support_button_hide_mobile'])) echo checked(1, $this->options['buttons']['fixed_support_button_hide_mobile'], false) ?>>

                <label for="fixed_support_button_hide_mobile"><?php _e('Hide Floating Button on Mobile', "spoki") ?></label>
                <p class="description">
                    <b><?php _e("Note", "spoki") ?></b>: <?php _e('The floating button will be hidden on mobile resolutions', "spoki") ?> <i>(<576px)</i>
                </p>
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_hide_tablet]">
					<?php _e('Hide on Tablet', "spoki") ?>
                </label>
            </th>
            <td>
                <input type="checkbox" id="fixed_support_button_hide_tablet"
                       name="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_hide_tablet]"
                       value="1" <?php if (isset($this->options['buttons']['fixed_support_button_hide_tablet'])) echo checked(1, $this->options['buttons']['fixed_support_button_hide_tablet'], false) ?>>

                <label for="fixed_support_button_hide_tablet"><?php _e('Hide Floating Button on Tablet', "spoki") ?></label>
                <p class="description">
                    <b><?php _e("Note", "spoki") ?></b>: <?php _e('The floating button will be hidden on tablet resolutions', "spoki") ?> <i>(>575px & <992px)</i>
                </p>
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_hide_desktop]">
					<?php _e('Hide on Desktop', "spoki") ?>
                </label>
            </th>
            <td>
                <input type="checkbox" id="fixed_support_button_hide_desktop"
                       name="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_hide_desktop]"
                       value="1" <?php if (isset($this->options['buttons']['fixed_support_button_hide_desktop'])) echo checked(1, $this->options['buttons']['fixed_support_button_hide_desktop'], false) ?>>

                <label for="fixed_support_button_hide_desktop"><?php _e('Hide Floating Button on Desktop', "spoki") ?></label>
                <p class="description">
                    <b><?php _e("Note", "spoki") ?></b>: <?php _e('The floating button will be hidden on desktop resolutions', "spoki") ?> <i>(>991px)</i>
                </p>
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_hide_post_page]">
					<?php _e('Hide on Post Page', "spoki") ?>
                </label>
            </th>
            <td>
                <input type="checkbox" id="fixed_support_button_hide_post_page"
                       name="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_hide_post_page]"
                       value="1" <?php if (isset($this->options['buttons']['fixed_support_button_hide_post_page'])) echo checked(1, $this->options['buttons']['fixed_support_button_hide_post_page'], false) ?>>
                <label for="fixed_support_button_hide_post_page"><?php _e('Hide Floating Button on all Single Post pages', "spoki") ?></label>
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_hide_single_page]">
					<?php _e('Hide on Single Page', "spoki") ?>
                </label>
            </th>
            <td>
                <input type="checkbox" id="fixed_support_button_hide_single_page"
                       name="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_hide_single_page]"
                       value="1" <?php if (isset($this->options['buttons']['fixed_support_button_hide_single_page'])) echo checked(1, $this->options['buttons']['fixed_support_button_hide_single_page'], false) ?>>
                <label for="fixed_support_button_hide_single_page"><?php _e('Hide Floating Button on all Single pages', "spoki") ?></label>
            </td>
        </tr>
		<?php if ($has_wc): ?>
            <tr>
                <th scope="row">
                    <label for="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_hide_shop_page]">
						<?php _e('Hide on Shop Page', "spoki") ?>
                    </label>
                </th>
                <td>
                    <input type="checkbox" id="fixed_support_button_hide_shop_page"
                           name="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_hide_shop_page]"
                           value="1" <?php if (isset($this->options['buttons']['fixed_support_button_hide_shop_page'])) echo checked(1, $this->options['buttons']['fixed_support_button_hide_shop_page'], false) ?>>
                    <label for="fixed_support_button_hide_shop_page"><?php _e('Hide Floating Button on Shop page', "spoki") ?></label>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label for="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_hide_product_page]">
						<?php _e('Hide on Product Page', "spoki") ?>
                    </label>
                </th>
                <td>
                    <input type="checkbox" id="fixed_support_button_hide_product_page"
                           name="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_hide_product_page]"
                           value="1" <?php if (isset($this->options['buttons']['fixed_support_button_hide_product_page'])) echo checked(1, $this->options['buttons']['fixed_support_button_hide_product_page'], false) ?>>
                    <label for="fixed_support_button_hide_product_page"><?php _e('Hide Floating Button on all Product Detail pages', "spoki") ?></label>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label for="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_hide_cart_page]">
						<?php _e('Hide on Cart Page', "spoki") ?>
                    </label>
                </th>
                <td>
                    <input type="checkbox" id="fixed_support_button_hide_cart_page"
                           name="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_hide_cart_page]"
                           value="1" <?php if (isset($this->options['buttons']['fixed_support_button_hide_cart_page'])) echo checked(1, $this->options['buttons']['fixed_support_button_hide_cart_page'], false) ?>>
                    <label for="fixed_support_button_hide_cart_page"><?php _e('Hide Floating Button on Cart page', "spoki") ?></label>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label for="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_hide_checkout_page]">
						<?php _e('Hide on Checkout', "spoki") ?>
                    </label>
                </th>
                <td>
                    <input type="checkbox" id="fixed_support_button_hide_checkout_page"
                           name="<?php echo SPOKI_OPTIONS ?>[buttons][fixed_support_button_hide_checkout_page]"
                           value="1" <?php if (isset($this->options['buttons']['fixed_support_button_hide_checkout_page'])) echo checked(1, $this->options['buttons']['fixed_support_button_hide_checkout_page'], false) ?>>
                    <label for="fixed_support_button_hide_checkout_page"><?php _e('Hide Floating Button on Checkout pages', "spoki") ?></label>
                </td>
            </tr>
		<?php endif; ?>
    </table>
	<?php submit_button(); ?>
</div>