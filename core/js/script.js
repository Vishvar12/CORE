const products = [
  {id:1,emoji:'🍎',name:'Cuirs de Fruits',desc:'Pulpe de fruits déclassés déshydratée. 100% naturel, 0 additifs.',price:4.90,badge:'Best Seller',badgeClass:''},
  {id:2,emoji:'☕',name:'Infusion Cascara',desc:'Thé de cerise de café upcyclé. Riche en antioxydants naturels.',price:12.50,badge:'',badgeClass:''},
  {id:3,emoji:'🥣',name:'Granola Upcyclé',desc:'Flocons et pulpes de fruits sauvés. Le petit déjeuner vertueux.',price:8.90,badge:'Nouveau',badgeClass:'new'},
  
];

const defaultReviews = [
  {name:'Sophie M.',text:'Les cuirs de fruits sont absolument délicieux. Je ne mange plus rien d\'autre au bureau !',stars:5,product:'Cuirs de Fruits',date:'Mars 2026'},
  {name:'Lucas R.',text:'L\'infusion Cascara a un goût unique. Parfait le matin pour remplacer le café.',stars:5,product:'Infusion Cascara',date:'Fév. 2026'},
  {name:'Emma T.',text:'Bravo pour la démarche ! Le granola est excellent et je me sens vraiment utile en achetant CORE.',stars:4,product:'Granola Upcyclé',date:'Janv. 2026'},
];

let cart = {};
let snackQty = 0;
let currentRating = 5;
let reviews = [...defaultReviews];

function renderProducts(){
  const grid = document.getElementById('productGrid');
  grid.innerHTML = products.map(p=>`
    <div class="product-card">
      ${p.badge?`<div class="product-badge ${p.badgeClass}">${p.badge}</div>`:''}
      <span class="product-emoji">${p.emoji}</span>
      <div class="product-name">${p.name}</div>
      <div class="product-desc">${p.desc}</div>
      <div class="product-meta">
        <div class="product-price">${p.price.toFixed(2)}€</div>
        <button class="add-btn" id="btn-${p.id}" onclick="addToCart(${p.id}); event.stopPropagation();">+ Panier</button>
      </div>
    </div>
  `).join('');
}

function addToCart(id){
  const p = products.find(x=>x.id===id);
  if(!p)return;
  cart[id] = cart[id]||{...p,qty:0};
  cart[id].qty++;
  updateCartUI();
  const btn = document.getElementById('btn-'+id);
  if(btn){btn.textContent='✓ Ajouté';btn.classList.add('added');setTimeout(()=>{btn.textContent='+ Panier';btn.classList.remove('added')},1500)}
  showToast('🛒 '+p.emoji+' '+p.name+' ajouté au panier !');
}

// Coupon codes
const COUPONS = {
  'CORE10': {label:'CORE10 — -10%', pct:0.10},
  'GREEN15': {label:'GREEN15 — -15%', pct:0.15},
  'BIO20': {label:'BIO20 — -20%', pct:0.20},
};
let appliedCoupon = null;

function applyCoupon(){
  const val = document.getElementById('couponInput').value.trim().toUpperCase();
  if(COUPONS[val]){
    appliedCoupon = {code:val, ...COUPONS[val]};
    showToast('✅ Code '+val+' appliqué !');
    updateCartUI();
  } else {
    showToast('❌ Code promo invalide.');
  }
}

function removeCoupon(){
  appliedCoupon = null;
  updateCartUI();
}

function updateCartUI(){
  const cartItems = Object.values(cart).filter(i=>i.qty>0);
  const total_items = cartItems.reduce((s,i)=>s+i.qty,0);
  document.getElementById('cartCount').textContent = total_items;

  // Update badge in header
  const badge = document.getElementById('cartHeadBadge');
  if(badge) badge.textContent = total_items + ' article'+(total_items>1?'s':'');

  const itemsEl = document.getElementById('cartItems');
  const footer = document.getElementById('cartFooter');

  if(cartItems.length===0){
    itemsEl.innerHTML='<div class="cart-empty"><div class="cart-empty-icon">🌿</div><p>Votre panier est vide.<br>Découvrez nos produits !</p></div>';
    footer.style.display='none';
    return;
  }
  footer.style.display='block';

  let subtotal=0;
  itemsEl.innerHTML = cartItems.map(i=>{
    const lineTotal = i.price*i.qty;
    subtotal += lineTotal;
    return `<div class="cart-item">
      <div class="cart-item-emoji">${i.emoji}</div>
      <div class="cart-item-info">
        <div class="cart-item-name">${i.name}</div>
        <div class="cart-item-price">${i.price.toFixed(2)}€ / unité</div>
        <div class="cart-item-qty">
          <button class="item-qty-btn" onclick="changeItemQty(${i.id},-1)">−</button>
          <span style="font-weight:700;font-size:.85rem;min-width:20px;text-align:center">${i.qty}</span>
          <button class="item-qty-btn" onclick="changeItemQty(${i.id},1)">+</button>
        </div>
      </div>
      <div class="cart-item-subtotal">${lineTotal.toFixed(2)}€</div>
    </div>`;
  }).join('');

  // Coupon section
  const couponSection = document.getElementById('couponSection');
  if(appliedCoupon){
    couponSection.innerHTML = `<div class="coupon-badge">
      <span>🏷️ ${appliedCoupon.label}</span>
      <button class="coupon-remove" onclick="removeCoupon()">✕</button>
    </div>`;
  } else {
    couponSection.innerHTML = `<div class="coupon-row">
      <input class="coupon-input" id="couponInput" placeholder="Code promo" />
      <button class="coupon-btn" onclick="applyCoupon()">Appliquer</button>
    </div>`;
  }

  // Compute totals
  const discount = appliedCoupon ? subtotal * appliedCoupon.pct : 0;
  const afterDiscount = subtotal - discount;
  const TVA_RATE = 0.055; // 5.5% alimentaire France
  const tvaAmount = afterDiscount * TVA_RATE / (1 + TVA_RATE);
  const total = afterDiscount;

  // Summary
  const summaryEl = document.getElementById('cartSummary');
  summaryEl.innerHTML = `
    <div class="summary-line">
      <span>Sous-total (${total_items} article${total_items>1?'s':''})</span>
      <span>${subtotal.toFixed(2)}€</span>
    </div>
    ${appliedCoupon?`<div class="summary-line discount">
      <span>Réduction (${(appliedCoupon.pct*100).toFixed(0)}%)</span>
      <span>−${discount.toFixed(2)}€</span>
    </div>`:''}
    <div class="summary-line">
      <span>Livraison</span>
      <span style="color:#5aaa4a;font-weight:700">Gratuite 🌿</span>
    </div>
    <div class="summary-line tva">
      <span>TVA incluse (5,5%)</span>
      <span>${tvaAmount.toFixed(2)}€</span>
    </div>
  `;

  document.getElementById('cartTotalAmount').textContent = total.toFixed(2)+'€';
}

function changeItemQty(id,delta){
  if(!cart[id])return;
  cart[id].qty+=delta;
  if(cart[id].qty<=0)delete cart[id];
  updateCartUI();
}

function toggleCart(){
  document.getElementById('cartDrawer').classList.toggle('open');
  document.getElementById('cartOverlay').classList.toggle('open');
}

function changeQty(delta){
  snackQty = Math.max(0, snackQty+delta);
  document.getElementById('qtyDisplay').textContent = snackQty;
  const waste = snackQty*45;
  const co2 = Math.round(waste*0.6);
  const water = Math.round(waste*0.02);
  animateNum('wasteSaved', waste+'g');
  animateNum('co2Saved', co2+'g');
  animateNum('waterSaved', water+'L');
  const bar = document.getElementById('impactBar');
  const pct = Math.min(100, (waste/1000)*100);
  bar.style.width = pct+'%';
  bar.style.background = pct>75?'#6A8042':pct>40?'#FFE787':'#ED7A13';
}

function animateNum(id,val){
  const el = document.getElementById(id);
  el.style.transform='scale(1.2)';
  el.textContent=val;
  setTimeout(()=>{el.style.transform='scale(1)';el.style.transition='transform .2s'},150);
}

function renderReviews(){
  // Les avis sont rendus côté serveur (PHP) — ce fallback sert uniquement hors PHP
  const grid = document.getElementById('reviewGrid');
  if(!grid) return;
  grid.innerHTML = reviews.map(r=>`
    <div class="review-card">
      <div class="review-stars" style="color:#ED7A13;">${'★'.repeat(r.stars)}${'☆'.repeat(5-r.stars)}</div>
      <div class="review-text">"${r.text}"</div>
      <div class="review-author">
        <div class="review-avatar">${r.name.slice(0,2).toUpperCase()}</div>
        <div>
          <div class="review-name">${r.name}</div>
          <div class="review-date">${r.product} · ${r.date}</div>
        </div>
      </div>
    </div>
  `).join('');
}

function setRating(n){
  currentRating=n;
  document.querySelectorAll('.star').forEach((s,i)=>s.classList.toggle('active',i<n));
  const ratingInput = document.getElementById('ratingInput');
  if(ratingInput) ratingInput.value = n;
}

function submitReview(){
  const name = document.getElementById('reviewName').value.trim();
  const msg = document.getElementById('reviewMsg').value.trim();
  const product = document.getElementById('reviewProduct').value;
  if(!name||!msg){showToast('❌ Merci de remplir tous les champs.');return}
  reviews.unshift({name:name,text:msg,stars:currentRating,product:product,date:'Avr. 2026'});
  renderReviews();
  document.getElementById('reviewName').value='';
  document.getElementById('reviewMsg').value='';
  setRating(5);
  showToast('✅ Merci '+name+' ! Votre avis est publié.');
  document.getElementById('reviews').scrollIntoView({behavior:'smooth'});
}

function showToast(msg){
  const t = document.getElementById('toast');
  t.textContent=msg;t.classList.add('show');
  clearTimeout(t._t);
  t._t=setTimeout(()=>t.classList.remove('show'),3000);
}

function animateCounter(id,target,suffix,duration){
  const el=document.getElementById(id);
  let start=0,step=target/60,cur=0;
  const t=setInterval(()=>{
    cur=Math.min(cur+step,target);
    el.textContent=Math.round(cur)+suffix;
    if(cur>=target)clearInterval(t);
  },duration/60);
}

window.addEventListener('scroll',()=>{
  const nav=document.getElementById('navbar');
  nav.classList.toggle('scrolled',window.scrollY>50);
  document.querySelectorAll('.fade-in').forEach(el=>{
    if(el.getBoundingClientRect().top<window.innerHeight-80)
      el.classList.add('visible');
  });
});

setTimeout(()=>{
  animateCounter('stat1',2.4,'t',1500);
  animateCounter('stat2',847,'',2000);
  animateCounter('stat3',12,'',1800);
},800);

document.addEventListener('DOMContentLoaded', () => {
  setRating(5);
  renderProducts();
  renderReviews();
  updateCartUI();

  setTimeout(()=>{
    document.querySelectorAll('.fade-in').forEach(el=>{
      if(el.getBoundingClientRect().top<window.innerHeight-80)
        el.classList.add('visible');
    });
  },300);
});



window.addToCart = addToCart;
window.toggleCart = toggleCart;
window.changeItemQty = changeItemQty;
window.applyCoupon = applyCoupon;
window.removeCoupon = removeCoupon;
window.changeQty = changeQty;
window.setRating = setRating;
window.submitReview = submitReview;