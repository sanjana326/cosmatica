<?php namespace ProcessWire; ?>
<div id="content">
	<?php
	$shop = $pages->get('/shop/');
	?>
	<?php
	$items = ($shop && $shop->id) ? $pages->find("has_parent={$shop->id},sort=sort") : new PageArray();
	$cards = '';
	foreach($items as $p){
	  if(!$p->hasField('product_price')) continue;
	  $pimg = $p->product_images->first();
	  if(!$pimg){
	    $dir = $config->paths->files . $p->id . '/';
	    $urlBase = $config->urls->files . $p->id . '/';
	    if(is_dir($dir)){
	      $files = @scandir($dir);
	      if($files){
	        foreach($files as $fn){
	          if($fn === '.' || $fn === '..') continue;
	          $lower = strtolower($fn);
	          if(is_file($dir . $fn) && preg_match('/\.(jpg|jpeg|png|webp|gif)$/i', $lower)){ $pimg = (object)['url' => $urlBase . $fn]; break; }
	        }
	      }
	    }
	  }
	  $cards .= '<div class="product-card">'
	    . '<div class="img-wrap"><a href="'. $p->url .'">'. ($pimg ? '<img src="'. $pimg->url .'" alt="">' : '') .'</a></div>'
	    . '<h3 class="title">'. $p->title .'</h3>'
	    . '<div class="price">₹'. number_format((float)$p->product_price,2) .'</div>'
	    . '<div class="card-actions"><a class="button add-to-cart" data-product-id="'. $p->id .'" data-product-name="'. $p->title .'" data-product-price="'. $p->product_price .'" href="#">Add to Cart</a><button class="wishlist-btn" aria-label="Add to wishlist" data-product-id="'. $p->id .'" data-product-name="'. $p->title .'" data-product-price="'. $p->product_price .'">♡</button></div>'
	    . '</div>';
	}
	if($items->count()){
	  echo '<section class="products">'. $cards .'</section>';
	}
	?>
</div>
