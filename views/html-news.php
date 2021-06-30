<?php
$has_wc = is_plugin_active('woocommerce/woocommerce.php');
$is_current_tab = $GLOBALS['current_tab'] == 'news';

if ($is_current_tab) : ?>
    <div>
        <h2><?php _e('What\'s New in Spoki', "spoki") ?> <small>v<?php echo Spoki()->version ?></small></h2>
        <h3 style="font-weight: 400">
            <ul style="line-height: 1.5;">
                <li>• <?php _e('Allow Abandoned Carts feature for FREE', "spoki") ?></li>
            </ul>
        </h3>
<!--        <h3>--><?php //_e('Other changes', "spoki") ?><!--</h3>-->
        <ul>
            <li>• <?php _e("Auto enable abandoned carts after wc onboarding", "spoki") ?></li>
            <li>• <?php _e("Minor fixes", "spoki") ?></li>
        </ul>
        <a href="https://wordpress.org/plugins/spoki/#developers" target="_blank">
			<button type="button" class="button button-secondary">
                <?php _e('Complete feature list', "spoki") ?>
            </button>
        </a>
    </div>
<?php endif; ?>