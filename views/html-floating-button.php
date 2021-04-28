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
                    * <?php _e('If you enable the chat button you make it visible on all pages of the site', "spoki") ?>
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
                    * <?php _e('Preset message in chat that the customer can send via button to start a conversation', "spoki") ?>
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
                    * <?php _e('Select where to display the button on the screen', "spoki") ?>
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
                    * <?php _e('Set the background color of the button (Suggested: <i>#23D366</i> - <i>rgb(35, 211, 102)</i>)', "spoki") ?>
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
                    * <?php _e('Choose the button border type', "spoki"); ?>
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
                           value="<?php echo (isset($this->options['buttons']['fixed_support_button_side_space']) && $this->options['buttons']['fixed_support_button_side_space'] !== '') ? $this->options['buttons']['fixed_support_button_side_space'] : '12' ?>">
                    px
                </label>
                <p class="description">
                    * <?php _e('Set the space from the left/right side of the screen', "spoki") ?>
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
                           value="<?php echo (isset($this->options['buttons']['fixed_support_button_bottom_space']) && $this->options['buttons']['fixed_support_button_bottom_space'] !== '') ? $this->options['buttons']['fixed_support_button_bottom_space'] : '12' ?>">
                    px
                </label>
                <p class="description">
                    * <?php _e('Set the space from the bottom of the screen', "spoki") ?>
                </p>
            </td>
        </tr>
    </table>
	<?php submit_button(); ?>
</div>