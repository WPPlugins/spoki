<?php
$has_wc = spoki_has_woocommerce();
$is_current_tab = $GLOBALS['current_tab'] == 'use-your-phone';

if ($is_current_tab) : ?>
    <h2><?php _e('Do you want to send notifications from your phone number?', "spoki") ?></h2>
    <p>
		<?php _e('Upgrade to <b>Spoki PRO</b>', "spoki") ?>
    </p>
    <ul>
        <li>• <?php _e('Send notifications from <b>your phone number</b>', "spoki") ?></li>
        <li>• <?php _e('Show <b>your company logo</b> and info associated to the number', "spoki") ?></li>
        <li>• <?php _e('Send automatic messages with <b>automations</b>', "spoki") ?></li>
        <li>• <?php _e('Send <b>marketing</b> messages in automations', "spoki") ?></li>
        <li>• <?php _e('<b>Chat</b> with your new customer', "spoki") ?></li>
    </ul>
    <br/>
    <a href="https://app.spoki.it/wd/32d66dbe-36ff-43f5-a670-837b5e2c4904/" target="_blank">
        <button type="button" class="button button-primary bg-spoki" style="border: none; padding: 0.25rem 1rem">
			<?php _e('Contact Us', "spoki") ?>
        </button>
    </a>
<?php endif; ?>