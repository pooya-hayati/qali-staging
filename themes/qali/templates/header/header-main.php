<?php
$settings = get_option('settings');

$current_lang  = get_bloginfo('language');
$network_url   = network_site_url('/');
$lang_list = [
	'en-US' => [
		'id' => 1,
		'title' => 'En',
		'link'  => get_home_url(1),
	],
	'ar' => [
		'id' => 2,
		'title' => 'Ar',
		'link'  => get_home_url(2),
	],
];
//$featured = get_posts(['post_type' => 'post', 'meta_key' => '_is_featured', 'meta_value' => '1', 'fields' => 'ids', 'posts_per_page' => 1])[0];
$featured = get_posts(['post_type' => 'post', 'fields' => 'ids', 'posts_per_page' => 1])[0];
?>
<?php
// Sina design (Dec 2026): links for the new header. Pages are looked up by slug, then by
// template, so a renamed page still resolves; a link is hidden rather than guessed if missing.
$qali_page_link = function ($slug, $template) {
	$page = get_page_by_path($slug);
	if (!$page) {
		$found = get_pages(['meta_key' => '_wp_page_template', 'meta_value' => $template, 'number' => 1]);
		$page  = $found[0] ?? null;
	}
	return $page ? get_permalink($page) : '';
};
$link_art     = $qali_page_link('rug-is-art', 'page-art.php');
$link_contact = $qali_page_link('contact', 'page-contact.php');
$icon = [
	'menu'    => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 7h18M3 15h18"/></svg>',
	'close'   => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m5 5 14 14M19 5 5 19"/></svg>',
	'search'  => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10" cy="10" r="6.8"/><path d="m15 15 6 6"/></svg>',
	'heart'   => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.7 4.9a5.2 5.2 0 0 0-7.4 0L12 6.2l-1.3-1.3a5.2 5.2 0 0 0-7.4 7.4L12 21l8.7-8.7a5.2 5.2 0 0 0 0-7.4Z"/></svg>',
	'cart'    => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4.5 8h15l1 13h-17zM8.5 9V6a3.5 3.5 0 0 1 7 0v3"/></svg>',
	'account' => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>',
];
?>
<header id="header">
	<div class="header-top">
		<span><?= esc_html(SITE_NAME) ?> &nbsp;/&nbsp; <?php if ($link_art) { ?><a href="<?= esc_url($link_art) ?>"><?= __('Rug is Art', LANG_STRING) ?></a><?php } else { _e('Rug is Art', LANG_STRING); } ?></span>
		<span class="header-top-places"><?= __('London', LANG_STRING) ?> <i></i> <?= __('Dubai', LANG_STRING) ?></span>
	</div>
	<div class="header-main">
		<nav class="header-nav" aria-label="<?= esc_attr__('Primary', LANG_STRING) ?>">
			<ul class="user-nav user-nav-start">
				<li class="nav-toggle">
					<button type="button" aria-label="<?= esc_attr__('Menu', LANG_STRING) ?>"><?= $icon['menu'] ?><span><?= __('Menu', LANG_STRING) ?></span></button>
					<button type="button" aria-label="<?= esc_attr__('Close', LANG_STRING) ?>"><?= $icon['close'] ?><span><?= __('Close', LANG_STRING) ?></span></button>
				</li>
				<li class="shop-toggle">
					<a href="<?= get_post_type_archive_link('product') ?>"><span><?= __('Shop rugs', LANG_STRING) ?></span></a>
				</li>
				<li class="collections-link">
					<a href="<?= esc_url(home_url('/#collections')) ?>"><span><?= __('Collections', LANG_STRING) ?></span></a>
				</li>
				<?php if ($link_art) { ?>
					<li class="art-link">
						<a href="<?= esc_url($link_art) ?>"><span><?= __('Rug is Art', LANG_STRING) ?></span></a>
					</li>
				<?php } ?>
			</ul>
		</nav>
		<a href="<?= get_bloginfo('url') ?>" title="<?= SITE_NAME ?>" class="logo">
			<img src="<?= isset($settings['general']['logo']) ? file_link($settings['general']['logo']) : '' ?>" alt="<?= SITE_NAME ?>">
		</a>
		<ul class="user-nav user-nav-end">
			<?php if ($link_contact) { ?>
				<li class="contact-link">
					<a href="<?= esc_url($link_contact) ?>"><span><?= __('Contact us', LANG_STRING) ?></span></a>
				</li>
			<?php } ?>
			<li class="search-toggle">
				<a href="<?= get_post_type_archive_link('product') ?>" aria-label="<?= esc_attr__('Search', LANG_STRING) ?>"><?= $icon['search'] ?></a>
			</li>
			<li class="wishlist-toggle">
				<a href="<?= get_permalink(get_page_by_path('wishlist')) ?>" aria-label="<?= esc_attr__('Wishlist', LANG_STRING) ?>">
					<?= $icon['heart'] ?>
					<strong></strong>
				</a>
			</li>
			<li class="cart-toggle">
				<a href="<?= get_the_permalink(get_option('woocommerce_cart_page_id')) ?>" aria-label="<?= esc_attr__('Cart', LANG_STRING) ?>">
					<?= $icon['cart'] ?>
					<strong></strong>
				</a>
			</li>
			<li class="account-toggle">
				<a href="<?= get_the_permalink(get_option('woocommerce_myaccount_page_id')) ?>" aria-label="<?= esc_attr__('Account', LANG_STRING) ?>"><?= $icon['account'] ?></a>
			</li>
		</ul>
	</div>
</header>
<aside id="sidebar">
	<div class="container-fluid">
		<div class="row g-3">
			<div class="col-sm-6 col-lg-4">
				<div class="sblock">
					<div class="sblock-header">
						<h4 class="sblock-title"><?= __('Shop', LANG_STRING) ?></h4>
					</div>
					<div class="sblock-body">
						<?php get_template_part('templates/navigation/nav', 'shop') ?>
					</div>
				</div>
			</div>
			<div class="col-sm-6 col-lg-4">
				<div class="sblock">
					<div class="sblock-header">
						<h4 class="sblock-title"><?= __('Content', LANG_STRING) ?></h4>
					</div>
					<div class="sblock-body">
						<?php get_template_part('templates/navigation/nav', 'primary') ?>
					</div>
				</div>
			</div>
			<div class="col-sm-12 col-lg-4">
				<?php if (isset($featured)) { ?>
					<div class="sblock">
						<div class="sblock-header">
							<h4 class="sblock-title"><?= __('Latest News', LANG_STRING) ?></h4>
						</div>
						<div class="sblock-body">
							<div class="sblock-card" data-animate="fadeInUp">
								<div class="sblock-card-header">
									<a href="<?= get_the_permalink($featured) ?>" title="<?= get_the_title($featured) ?>">
										<?php $featured_thumb_id = get_post_thumbnail_id($featured); ?>
										<?php if ($featured_thumb_id) : ?>
											<?= wp_get_attachment_image($featured_thumb_id, 'qali-featured-card', false, [
												'class'   => 'sblock-card-img',
												'alt'     => get_the_title($featured),
												'loading' => 'lazy',
											]) ?>
										<?php else : ?>
											<img src="<?= post_image($featured, 'full') ?>" alt="<?= get_the_title($featured) ?>" class="sblock-card-img" loading="lazy">
										<?php endif; ?>
									</a>
								</div>
								<div class="sblock-card-body">
									<h3 class="sblock-title"><?= get_the_title($featured) ?></h3>
								</div>
								<div class="sblock-card-footer">
									<a href="<?= get_the_permalink($featured) ?>" title="<?= get_the_title($featured) ?>" class="sblock-card-btn"><?= __('Read now', LANG_STRING) ?></a>
								</div>
							</div>
						</div>
					</div>
				<?php } ?>
			</div>
		</div>
	</div>
</aside>
<div class="searchbar">
	<div class="container-fluid">
		<form action="<?= home_url('products') ?>" method="GET" class="searchbar-form">
			<input type="hidden" name="post_type" value="product">
			<input type="text" name="s" placeholder="<?= __('Search for a product', LANG_STRING) ?>" class="searchbar-form-input" autocomplete="off" value="<?= isset($_GET['s']) ? esc_attr($_GET['s']) : '' ?>" >
			<button type="submit" class="searchbar-form-btn"><?= __('Search', LANG_STRING) ?></button>
		</form>
	</div>
</div>