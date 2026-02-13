document.addEventListener('DOMContentLoaded',function(){
  var items=document.querySelectorAll('.categories-bar .cat-item');
  function hideAll(){
    document.querySelectorAll('.categories-bar .subcats').forEach(function(s){s.classList.remove('show')});
  }
  items.forEach(function(it){
    var link=it.querySelector('.cat-link');
    var sub=it.querySelector('.subcats');
    if(!link||!sub) return;
    link.addEventListener('click',function(e){
      e.preventDefault();
      var isShown=sub.classList.contains('show');
      hideAll();
      if(!isShown) sub.classList.add('show');
    });
  });
  document.addEventListener('click',function(e){
    if(!e.target.closest('.categories-bar')) hideAll();
  });
});
