<?php
$is_current_tab = $GLOBALS['current_tab'] == 'Welcome';

if ($is_current_tab) : ?>
	<?php Spoki()->check_secret_status(); ?>
	<?php include_once 'html-onboarding.php'; ?>
	<?php include_once 'html-account-overview.php'; ?>
	<?php include_once 'html-spoki-overview.php'; ?>
<?php endif; ?>