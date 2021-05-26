<?php
$has_wc = is_plugin_active('woocommerce/woocommerce.php');
$is_current_tab = $GLOBALS['current_tab'] == 'Abandoned Carts';
?>
<div <?php if (!$is_current_tab) echo 'style="display:none"' ?>>
    <div style="display: flex; align-items: center">
        <h2><?php _e('Abandoned Carts', "spoki") ?></h2>
        <div class="spoki-badge">Coming Soon</div>
    </div>
    <img class="cover-image" src="<?php echo plugins_url() . '/' . SPOKI_PLUGIN_NAME . '/assets/images/abandoned-carts.png' ?>"/>
    <p>
		<?php _e('Would you be happy to have the abandoned carts feature?', "spoki") ?>
        <a href="https://api.whatsapp.com/send/?phone=447782375016&text=Hi%20Spoki,%20I%20would%20like%20to%20have%20the%20Abandoned%20Cart%20feature" target="_blank">
			<?php _e("Let us know!", "spoki") ?>
        </a>
    </p>
</div>
