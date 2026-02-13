<?php namespace ProcessWire; ?>
<?php
$img = $page->product_images->first();
if(!$img){
  $dir = $config->paths->files . $page->id . '/';
  $urlBase = $config->urls->files . $page->id . '/';
  if(is_dir($dir)){
    $files = @scandir($dir);
    if($files){
      foreach($files as $fn){
        if($fn === '.' || $fn === '..') continue;
        $lower = strtolower($fn);
        if(is_file($dir . $fn) && preg_match('/\.(jpg|jpeg|png|webp|gif)$/i', $lower)){ $img = (object)['url' => $urlBase . $fn]; break; }
      }
    }
  }
}
?>
<div id="content">
  <article class="product">
    <div><?php if($img) echo '<img src="'.$img->url.'" alt="">'; ?></div>
    <h1><?php echo $page->title; ?></h1>
    <div><?php echo '$' . number_format((float)$page->product_price,2); ?></div>
    <div><?php echo $page->body; ?></div>
    <a class="button add-to-cart" data-product-id="<?php echo $page->id; ?>" data-product-name="<?php echo $page->title; ?>" data-product-price="<?php echo $page->product_price; ?>" href="#">Add to Cart</a>
  </article>
  <?php if(!$img) echo '<p>No image uploaded.</p>'; ?>
</div>
