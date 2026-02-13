<?php namespace ProcessWire; ?>
<?php
$img = null;
if($page->hasField('page_image')) {
  $images = $page->page_image;
  if($images && $images->count()) $img = $images->first();
} else if($page->hasField('images')) {
  $images = $page->images;
  if($images && $images->count()) $img = $images->first();
} else if($page->hasField('hero_image')) {
  $images = $page->hero_image;
  if($images && $images->count()) $img = $images->first();
}
$text = trim((string)$page->body);
if(!$text && strtolower($page->name) === 'about-us') {
  $text = 'Welcome to Cosmatica!<br><br>Cosmatica is your one-stop destination for premium beauty and skincare products. We believe every person deserves to feel confident and beautiful. Our goal is to provide high-quality cosmetics, skincare, haircare, and baby care products at affordable prices.';
}
$isContact = strtolower($page->name) === 'contact';
$isCatalog = strpos($page->path(), '/categories/') === 0;
?>
<div id="content">
	<?php if(!$isContact): ?>
	<section class="about">
		<div class="about-text">
			<h1><?php echo $page->title; ?></h1>
			<div><?php echo $text; ?></div>
		</div>
		<div class="about-media">
      <?php
      if($img){
        echo '<img src="'. $img->url .'" alt="">';
      } else {
        $dir = $page->filesManager->path();
        $urlBase = $page->filesManager->url();
        $first = null;
        if(is_dir($dir)) {
          $items = @scandir($dir);
          if($items) {
            foreach($items as $fn){
              if($fn === '.' || $fn === '..') continue;
              if(is_file($dir . $fn)) { $first = $fn; break; }
            }
          }
        }
        if($first) {
          echo '<img src="'. $urlBase . $first .'" alt="">';
        } else {
          $fallback = $config->urls->templates . 'images/about.jpg';
          echo '<img src="'. $fallback .'" alt="">';
        }
      }
      ?>
    </div>
	</section>
	<?php else: ?>
  <?php
  $sent = (int)$input->get('sent') === 1;
  $errors = [];
  $name = trim((string)$input->post('name'));
  $email = trim((string)$input->post('email'));
  $phone = trim((string)$input->post('phone'));
  $address = trim((string)$input->post('address'));
  $city = trim((string)$input->post('city'));
  $pincode = trim((string)$input->post('pincode'));
  $notes = trim((string)$input->post('notes'));
  $cartJson = (string)$input->post('cart');
  if($input->post->submit){
    if(!$session->CSRF->hasValidToken()) $errors[] = 'Invalid security token';
    $name = $sanitizer->text($name);
    $email = $sanitizer->email($email);
    $phone = $sanitizer->text($phone);
    $address = $sanitizer->textarea($address);
    $city = $sanitizer->text($city);
    $pincode = $sanitizer->text($pincode);
    $notes = $sanitizer->textarea($notes);
    if(!$name) $errors[] = 'Name is required';
    if(!$phone) $errors[] = 'Phone is required';
    if(!$address) $errors[] = 'Address is required';
    if(!$city) $errors[] = 'City is required';
    if(!$pincode) $errors[] = 'Pincode is required';
    $cart = [];
    if($cartJson){
      try{ $cart = json_decode($cartJson, true) ?: []; }catch(\Exception $e){ $cart = []; }
    }
    if(!count($cart)) $errors[] = 'Cart is empty';
    if(!$errors){
      $to = $config->adminEmail ?: 'admin@localhost';
      $mail = wireMail();
      $mail->to($to);
      $mail->from($email ?: $to);
      $mail->subject('New Order Request');
      $lines = [];
      $lines[] = "Customer:";
      $lines[] = "Name: $name";
      $lines[] = "Email: $email";
      $lines[] = "Phone: $phone";
      $lines[] = "Address: $address";
      $lines[] = "City: $city";
      $lines[] = "Pincode: $pincode";
      $lines[] = "";
      $lines[] = "Items:";
      $total = 0.0;
      foreach($cart as $item){
        $nm = isset($item['name']) ? $item['name'] : 'Item';
        $pr = isset($item['price']) ? (float)$item['price'] : 0.0;
        $lines[] = "- $nm: ₹" . number_format($pr,2);
        $total += $pr;
      }
      $lines[] = "";
      $lines[] = "Total: ₹" . number_format($total,2);
      if($notes){ $lines[] = ""; $lines[] = "Notes:"; $lines[] = $notes; }
      $mail->body(implode("\n", $lines));
      $ok = $mail->send() > 0;
      if($email){
        $cust = wireMail();
        $cust->to($email);
        $cust->from($to);
        $cust->subject('Cosmatica: Order Received');
        $custLines = [];
        $custLines[] = "Hi $name,";
        $custLines[] = "";
        $custLines[] = "Thanks for your order. We have received the following items:";
        foreach($cart as $item){
          $nm = isset($item['name']) ? $item['name'] : 'Item';
          $pr = isset($item['price']) ? (float)$item['price'] : 0.0;
          $custLines[] = "- $nm: ₹" . number_format($pr,2);
        }
        $custLines[] = "";
        $custLines[] = "Total: ₹" . number_format($total,2);
        $custLines[] = "";
        $custLines[] = "Shipping to:";
        $custLines[] = "$address, $city - $pincode";
        $custLines[] = "";
        $custLines[] = "We will contact you shortly.";
        $cust->body(implode("\n", $custLines));
        $cust->send();
      }
      $session->redirect($page->url . '?sent=1');
    }
  }
  ?>
  <section class="contact">
    <h1>Place Order</h1>
    <div class="order-summary">
      <h2>Order Summary</h2>
      <div id="order-items">Loading cart…</div>
    </div>
    <?php if($sent): ?>
      <p class="success">Thanks! Your order request was sent.</p>
    <?php else: ?>
      <?php if(count($errors)): ?>
        <div class="errors"><?php echo implode('<br>', $errors); ?></div>
      <?php endif; ?>
      <form class="contact-form" method="post" action="" id="order-form">
        <input type="hidden" name="<?php echo $session->CSRF->getTokenName(); ?>" value="<?php echo $session->CSRF->getTokenValue(); ?>">
        <input type="hidden" name="cart" id="order-cart" value="">
        <div class="form-row">
          <label>Full Name</label>
          <input class="input" type="text" name="name" value="<?php echo $name; ?>" required>
        </div>
        <div class="form-row">
          <label>Email</label>
          <input class="input" type="email" name="email" value="<?php echo $email; ?>">
        </div>
        <div class="form-row">
          <label>Phone</label>
          <input class="input" type="text" name="phone" value="<?php echo $phone; ?>" required>
        </div>
        <div class="form-row">
          <label>Address</label>
          <textarea class="textarea" name="address" rows="3" required><?php echo $address; ?></textarea>
        </div>
        <div class="form-row">
          <label>City</label>
          <input class="input" type="text" name="city" value="<?php echo $city; ?>" required>
        </div>
        <div class="form-row">
          <label>Pincode</label>
          <input class="input" type="text" name="pincode" value="<?php echo $pincode; ?>" required>
        </div>
        <div class="form-row">
          <label>Notes</label>
          <textarea class="textarea" name="notes" rows="4"><?php echo $notes; ?></textarea>
        </div>
        <button class="button" type="submit" name="submit" value="1">Place Order</button>
      </form>
      <script>
      (function(){
        function getCart(){try{var c=localStorage.getItem('cart');return c?JSON.parse(c):[]}catch(e){return []}}
        function renderSummary(){
          var items=getCart();
          var el=document.getElementById('order-items');
          var hidden=document.getElementById('order-cart');
          if(hidden) hidden.value=JSON.stringify(items);
          if(!el) return;
          if(!items.length){el.textContent='Your cart is empty';return}
          var total=0; var html='';
          items.forEach(function(p,i){
            var price=typeof p.price==='number'?p.price:parseFloat(p.price||'0');
            if(isNaN(price)) price=0;
            total+=price;
            html+='<div class="order-item"><span>'+ (p.name||'Item') +'</span><span class="order-right"><span>₹'+ price.toFixed(2) +'</span><button type="button" class="remove-item" data-index="'+i+'">Remove</button></span></div>';
          });
          html+='<div class="order-total"><strong>Total</strong><strong>₹'+ total.toFixed(2) +'</strong></div>';
          el.innerHTML=html;
          el.querySelectorAll('.remove-item').forEach(function(btn){
            btn.addEventListener('click',function(){
              var idx=parseInt(this.dataset.index||'0',10);
              var list=getCart();
              if(idx>=0 && idx<list.length){
                list.splice(idx,1);
                if(typeof setCart==='function'){ setCart(list); } else { localStorage.setItem('cart',JSON.stringify(list)); }
                renderSummary();
              }
            });
          });
        }
        document.addEventListener('DOMContentLoaded', renderSummary);
      })();
      </script>
    <?php endif; ?>
  </section>
	<?php endif; ?>
 
<?php
$groupProducts = new PageArray();
if($isCatalog){
  $groupProducts = $pages->find("has_parent=$page, template=product, sort=sort");
  if(!$groupProducts->count()){
    if(wire('fields')->has('product_subcategory')){
      $groupProducts = $pages->find("template=product, product_subcategory=$page, sort=sort");
    }
  }
  if(!$groupProducts->count()){
    if(wire('fields')->has('product_category')){
      $groupProducts = $pages->find("template=product, product_category=$page, sort=sort");
    }
  }
  if(!$groupProducts->count()){
    $nm = $sanitizer->pageName($page->name);
    $ttl = $page->title;
    $groupProducts = $pages->find("template=product, title|product_short_description%=$nm, sort=sort");
    if(!$groupProducts->count()){
      $groupProducts = $pages->find("template=product, title|product_short_description%=$ttl, sort=sort");
    }
  }
}
if($isCatalog && $groupProducts->count()){
  $cards = '';
  foreach($groupProducts as $p){
    if(!$p->hasField('product_price')) continue;
    $img = $p->product_images->first();
    if(!$img){
      $dir = $config->paths->files . $p->id . '/';
      $urlBase = $config->urls->files . $p->id . '/';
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
    $cards .= '<div class="product-card">'
      . '<div class="img-wrap"><a href="'. $p->url .'">'. ($img ? '<img src="'. (is_object($img)?$img->url:$img) .'" alt="">' : '') .'</a></div>'
      . '<h3 class="title">'. $p->title .'</h3>'
      . '<div class="price">₹'. number_format((float)$p->product_price,2) .'</div>'
      . '<div class="card-actions"><button class="wishlist-btn" aria-label="Add to wishlist" data-product-id="'. $p->id .'" data-product-name="'. $p->title .'" data-product-price="'. $p->product_price .'">♡</button></div>'
      . '</div>';
  }
  echo '<section class="products">'. $cards .'</section>';
}
?>
</div>
