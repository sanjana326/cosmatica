<?php namespace ProcessWire; ?>
<?php
$q = trim((string)$input->get('q'));
$cat = strtolower(trim((string)$input->get('cat')));
$sub = strtolower(trim((string)$input->get('sub')));
$selector = "sort=sort";
if($q) $selector .= ",title|product_short_description%=$q";
if($cat){
  if(in_array($cat,['makeup','hair','skin','fragrance','brand'])){
    $selector .= ",title|product_short_description%=$cat";
  }
}
if($sub){
  $selector .= ",title|product_short_description%=$sub";
}
$items = new PageArray();
$items->import($pages->find("template=product,has_parent=$page,sort=sort"));
$catPage = null;
$subPage = null;
if($cat){
  $catPage = $pages->get("/categories/$cat/");
}
if($cat && $sub){
  $subPage = $pages->get("/categories/$cat/$sub/");
}
if($subPage && $subPage->id){
  $items->import($pages->find("has_parent=$subPage,sort=sort"));
} elseif($catPage && $catPage->id){
  $items->import($pages->find("has_parent=$catPage,sort=sort"));
}
$items = $items->unique();
$cards = '';
foreach($items as $p){
  $inSubTree = ($subPage && $p->parents && $p->parents->has($subPage));
  $inCatTree = ($catPage && $p->parents && $p->parents->has($catPage));
  $match = true;
  if($cat && !$inCatTree){
    if($p->hasField('product_category') && $catPage){
      if(!$p->product_category->has($catPage)) $match = false;
    } else if(!$catPage) {
      $hay = strtolower($p->title . ' ' . (string)$p->product_short_description);
      if(strpos($hay, $cat) === false) $match = false;
    }
  }
  if($match && $sub && !$inSubTree){
    if($p->hasField('product_subcategory') && $subPage){
      if(!$p->product_subcategory->has($subPage)) $match = false;
    } else if(!$subPage) {
      $hay2 = strtolower($p->title . ' ' . (string)$p->product_short_description);
      if(strpos($hay2, $sub) === false) $match = false;
    }
  }
  if(!$match) continue;
  $imgUrl = null;
  if($p->hasField('product_images')){
    $imgs = $p->product_images;
    if($imgs && $imgs->count()){
      $first = $imgs->first();
      if($first) $imgUrl = $first->url;
    }
  }
  if(!$imgUrl){
    $dir = $config->paths->files . $p->id . '/';
    $urlBase = $config->urls->files . $p->id . '/';
    if(is_dir($dir)){
      $files = @scandir($dir);
      if($files){
        foreach($files as $fn){
          if($fn === '.' || $fn === '..') continue;
          $lower = strtolower($fn);
          if(is_file($dir . $fn) && preg_match('/\.(jpg|jpeg|png|webp|gif)$/i', $lower)){ $imgUrl = $urlBase . $fn; break; }
        }
      }
    }
  }
  $cards .= '<div class="product-card">'
    . '<div class="img-wrap"><a href="'. $p->url .'">'. ($imgUrl ? '<img src="'. $imgUrl .'" alt="">' : '') .'</a></div>'
    . '<h3>'. $p->title .'</h3>'
    . '<div>'. $p->product_short_description .'</div>'
    . ($p->hasField('product_price') ? '<div>$'. number_format((float)$p->product_price,2) .'</div>' : '<div class="price-missing">Price not set</div>')
    . '<div class="card-actions">'
    . ($p->hasField('product_price') ? '<a class="button add-to-cart" data-product-id="'. $p->id .'" data-product-name="'. $p->title .'" data-product-price="'. $p->product_price .'" href="#">Add to Cart</a>' : '')
    . '<button class="wishlist-btn" aria-label="Add to wishlist" data-product-id="'. $p->id .'" data-product-name="'. $p->title .'" data-product-price="'. ($p->hasField('product_price') ? $p->product_price : 0) .'">♡</button>'
    . '</div>'
    . '</div>';
}
?>
<div id="content">
  <section class="products"><?php echo $cards; ?></section>
  <?php if(!$items->count()) echo '<p>No products yet.</p>'; ?>
</div>
