<?php
if (!defined('ABSPATH')) {
	exit;
}

$is_fixed_button_enabled = isset($this->options['buttons']['fixed_support_button_check']) && $this->options['buttons']['fixed_support_button_check'] == 1;
$has_telephone = isset($this->options['telephone']) && $this->options['telephone'] != '';

if ($is_fixed_button_enabled && !$has_telephone) { ?>
    <div class="notice notice-error is-dismissible">
        <p><?php _e('Please insert a valid telephone number!', "spoki"); ?></p>
    </div>
<?php }
?>
<div class="wrap">
    <h1><?php _e('Spoki', "spoki") ?></h1>
    <form method="post" action="options.php">
		<?php settings_fields('wp-spoki-option'); ?>

        <!-- Chat Widget -->
        <h2 class="title"><?php _e('Fixed Support Button', "spoki") ?></h2>
        <p class="description">
			<?php _e('The fixed support button will always be present on your website. It allows you to receive information requests from your customers.', "spoki") ?>
        </p>
        <table class="form-table" role="presentation">
            <tr>
                <th scope="row">
                    <label for="<?php echo WP_SPOKI_OPTIONS ?>[buttons][fixed_support_button_check]">
						<?php _e('Enable', "spoki") ?>
                    </label>
                </th>
                <td>
                    <ul>
                        <li>
                            <input type="checkbox" id="fixed_support_button_check"
                                   name="<?php echo WP_SPOKI_OPTIONS ?>[buttons][fixed_support_button_check]"
                                   value="1" <?php if (isset($this->options['buttons']['fixed_support_button_check'])) echo checked(1, $this->options['buttons']['fixed_support_button_check'], false) ?>>

                            <label for="fixed_support_button_check"><?php _e('Show in all website pages', "spoki") ?></label>
                        </li>
                    </ul>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label for="<?php echo WP_SPOKI_OPTIONS ?>[telephone]">
						<?php _e('Your Telephone Number', "spoki") ?> <span>*</span>
                    </label>
                </th>
                <td>
                    <ul>
                        <li>
                            <input type="tel" class="regular-text"
                                   name="<?php echo WP_SPOKI_OPTIONS ?>[telephone]"
                                   placeholder="+393331234567"
                                   value="<?php if (isset($this->options['telephone']) && $this->options['telephone'] !== '') echo esc_html($this->options['telephone']) ?>"
                            />
                            <p class="description">
                                <?php _e('When the customer clicks on the button will send the message to this number.',"spoki") ?>
                            </p>
                        </li>
                    </ul>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label for="<?php echo WP_SPOKI_OPTIONS ?>[buttons][fixed_support_button_text]">
						<?php _e('Customer Message', "spoki") ?>
                    </label>
                </th>
                <td>
                    <ul>
                        <li>
                            <textarea class="regular-text"
                                      name="<?php echo WP_SPOKI_OPTIONS ?>[buttons][fixed_support_button_text]"
                                      cols="50" rows="10"
                                      placeholder="<?php _e('Hi, I would like to receive more information about your business.', "spoki") ?>"><?php if (isset($this->options['buttons']['fixed_support_button_text']) && $this->options['buttons']['fixed_support_button_text'] !== '') echo $this->options['buttons']['fixed_support_button_text'] ?></textarea>
                            <p class="description"><?php _e('The customer will send you the following message via WhatsApp whenever press on this button.',"spoki") ?></p>
                        </li>
                    </ul>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label for="<?php echo WP_SPOKI_OPTIONS ?>[buttons][fixed_support_button_position]">
						<?php _e('Position', "spoki") ?>
                    </label>
                </th>
                <td>
                    <ul>
                        <li>
                            <label class="checkbox" for="fixed_support_button_position_left" style="margin-right: 8px">
                                <input type="radio" id="fixed_support_button_position_left" name="<?php echo WP_SPOKI_OPTIONS ?>[buttons][fixed_support_button_position]"
                                       value="Left" <?php if (isset($this->options['buttons']['fixed_support_button_position']) && $this->options['buttons']['fixed_support_button_position'] == 'Left') echo 'checked' ?> />
                                <span><?php _e('Left', "spoki"); ?></span>
                            </label>
                            <label class="checkbox" for="fixed_support_button_position_right">
                                <input type="radio" id="fixed_support_button_position_right" name="<?php echo WP_SPOKI_OPTIONS ?>[buttons][fixed_support_button_position]"
                                       value="Right" <?php if (isset($this->options['buttons']['fixed_support_button_position']) && $this->options['buttons']['fixed_support_button_position'] == 'Right') echo 'checked' ?> />
                                <span><?php _e('Right', "spoki"); ?></span>
                            </label>
                            <p class="description"><?php _e('Select where to attach the button on the screen.', "spoki") ?></p>
                        </li>
                    </ul>
                </td>
            </tr>
        </table>

		<?php submit_button(); ?>
    </form>
</div>
