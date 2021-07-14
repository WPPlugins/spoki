<?php
$has_wc = spoki_has_woocommerce();
$is_current_tab = $GLOBALS['current_tab'] == 'news';

if ($is_current_tab) : ?>
    <div>
        <h2><?php _e('What\'s New in Spoki', "spoki") ?> <small>v<?php echo Spoki()->version ?></small></h2>
        <h3 style="font-weight: 400">
            <ul style="line-height: 1.5;">
                <li>• <?php _e('Enable "Seller Notifications" for FREE', "spoki") ?></li>
                <li>• <?php _e('Hide Floating Button in a specific page', "spoki") ?></li>
            </ul>
        </h3>
        <h4><?php _e('Other changes', "spoki") ?></h4>
        <ul>
            <li>• <?php _e("Added info tooltips", "spoki") ?></li>
            <li>• <?php _e("Admin phone number live validation to prevent bad telephones", "spoki") ?></li>
            <li>• <?php _e("Improved \"Require a review\" communication", "spoki") ?></li>
            <li>• <?php _e("Removed \"new\" badge for abandoned cart", "spoki") ?></li>
            <li>• <?php _e("UI fixes", "spoki") ?></li>
        </ul>
        <br/>
        <a href="https://wordpress.org/plugins/spoki/#developers" target="_blank">
            <button type="button" class="button button-secondary">
				<?php _e('Complete feature list', "spoki") ?>
            </button>
        </a>
    </div>
<?php endif; ?>