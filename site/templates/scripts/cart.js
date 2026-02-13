function getCart(){var c=localStorage.getItem('cart');return c?JSON.parse(c):[]}
function setCart(c){localStorage.setItem('cart',JSON.stringify(c));updateCount();renderCart()}
function updateCount(){var c=getCart();var el=document.getElementById('cart-count');if(el){el.textContent=String(c.length)}}
function addToCart(p){var c=getCart();c.push(p);setCart(c)}
function renderCart(){var el=document.getElementById('cart-items');if(!el)return;var c=getCart();if(!c.length){el.textContent='Your cart is empty';return}var html='';c.forEach(function(p){var price=typeof p.price==='number'?p.price:parseFloat(p.price||'0');html+='<div>'+p.name+' - $'+price.toFixed(2)+'</div>'});el.innerHTML=html}
document.addEventListener('DOMContentLoaded',function(){updateCount();renderCart();document.querySelectorAll('.add-to-cart').forEach(function(btn){btn.addEventListener('click',function(e){e.preventDefault();addToCart({id:this.dataset.productId,name:this.dataset.productName,price:parseFloat(this.dataset.productPrice||'0')})})})})
