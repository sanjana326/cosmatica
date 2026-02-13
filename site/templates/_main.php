<?php namespace ProcessWire; ?><!DOCTYPE html>
<html lang="en">
	<head id="html-head">
		<meta http-equiv="content-type" content="text/html; charset=utf-8" />
		<meta name="viewport" content="width=device-width,initial-scale=1" />
		<title><?php echo $page->title; ?></title>
		<link rel="stylesheet" type="text/css" href="<?php echo $config->urls->root; ?>site/templates/styles/main.css?v=<?php echo time(); ?>" />
		<script src="<?php echo $config->urls->templates; ?>scripts/main.js" defer></script>
		<script src="<?php echo $config->urls->templates; ?>scripts/cart.js" defer></script>
		<script src="<?php echo $config->urls->templates; ?>scripts/categories.js" defer></script>
	</head>
	<body id="html-body">
		<nav class="navbar">
			<div class="nav-left">
				<span class="brand"><a href="<?php echo $pages->get('/')->url; ?>">Cosmatica</a></span>
			</div>
			<div class="nav-right">
				<form class="search" action="<?php echo $pages->get('/shop/')->url; ?>" method="get">
					<input type="text" name="q" class="search-input" placeholder="Search products" />
					<button type="submit" class="search-btn">Search</button>
				</form>
				<a href="<?php echo $pages->get('/')->url; ?>">Home</a>
        <?php
        $contactPage = $pages->findOne("template=contact");
        if(!$contactPage || !$contactPage->id) $contactPage = $pages->get('/contact/');
        if((!$contactPage || !$contactPage->id)) $contactPage = $pages->findOne("name=contact|title=Contact");
        ?>
				<a href="<?php echo $contactPage ? $contactPage->url : $pages->get('/')->url; ?>">Contact</a>
				<a href="<?php echo $pages->get('/about-us/')->url; ?>">About Us</a>
				<a class="cart-link" href="<?php echo $pages->get('/cart/')->url; ?>">Cart <span id="cart-count">0</span></a>
			</div>
		</nav>
		<?php
		$catParent = $pages->get('/categories/');
		if($catParent && $catParent->id){
			echo '<div class="categories-bar">';
			foreach($catParent->children('sort=sort') as $c){
				$children = $c->children('sort=sort');
				echo '<div class="cat-item">';
				echo '<a class="cat-link" href="'. $pages->get('/shop/')->url .'?cat='. $c->name .'">'. $c->title .'</a>';
				if($children->count()){
					echo '<div class="subcats">';
					foreach($children as $sc){
						echo '<a href="'. $pages->get('/shop/')->url .'?cat='. $c->name .'&sub='. $sc->name .'">'. $sc->title .'</a>';
					}
					echo '</div>';
				}
				echo '</div>';
			}
			echo '</div>';
		}
		?>
		<main id="content"></main>
	</body>
</html>
