<?php
$has_wc = spoki_has_woocommerce();
$is_current_tab = $GLOBALS['current_tab'] == 'news';

if ($is_current_tab) : ?>
    <div>
        <h2><?php _e('What\'s New in Spoki', "spoki") ?> <small>v<?php echo Spoki()->version ?></small></h2>
        <img class="cover-image" src="<?php echo plugins_url() . '/' . SPOKI_PLUGIN_NAME . '/assets/images/news.png' ?>"/>
        <h3 style="font-weight: 400">
            <ul style="line-height: 1.5;">
                <li>• Select the Trigger Time for Abandoned Cart Notification</li>
                <li>• Resend "Abandoned Cart" notifications to already contacted users</li>
                <li>• Recontacted and recovered statistics</li>
                <li>• Added "60+ days ago" slot to recontact abandoned carts</li>
            </ul>
        </h3>
        <h4><?php _e('Other changes', "spoki") ?></h4>
        <ul>
            <li>• Improved Abandoned Carts to let it work even with websites with custom checkouts</li>
            <li>• Show "Invite a friend" alert only in dashboard</li>
            <li>• Increased timeout to prevent errors when server is slow</li>
            <li>• Fixed Pro User Onboarding</li>
        </ul>
        <br/>
        <a href="https://wordpress.org/plugins/spoki/#developers" target="_blank">
            <button type="button" class="button button-secondary">
				<?php _e('Complete feature list', "spoki") ?>
            </button>
        </a>
    </div>
<?php endif; ?>