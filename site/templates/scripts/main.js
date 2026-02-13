function getWishlist(){try{var w=localStorage.getItem('wishlist');return w?JSON.parse(w):[]}catch(e){return []}}
function setWishlist(w){localStorage.setItem('wishlist',JSON.stringify(w))}
function inWishlist(id){var w=getWishlist();return w.some(function(x){return String(x.id)===String(id)})}
function toggleWishlist(p){
  var w=getWishlist();
  var idx=w.findIndex(function(x){return String(x.id)===String(p.id)});
  if(idx>=0){w.splice(idx,1)} else {w.push(p)}
  setWishlist(w);
}
document.addEventListener('DOMContentLoaded',function(){
  document.querySelectorAll('.wishlist-btn').forEach(function(btn){
    var pid=btn.dataset.productId, name=btn.dataset.productName, price=parseFloat(btn.dataset.productPrice||'0');
    if(inWishlist(pid)){ btn.classList.add('active'); btn.textContent='♥'; } else { btn.textContent='♡'; }
    btn.addEventListener('click',function(e){
      e.preventDefault();
      toggleWishlist({id:pid,name:name,price:isNaN(price)?0:price});
      var active=btn.classList.toggle('active');
      btn.textContent=active?'♥':'♡';
    });
  });
});
