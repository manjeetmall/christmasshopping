const $ = s => document.querySelector(s), $$ = s => [...document.querySelectorAll(s)];
let cart = []; try { cart = JSON.parse(localStorage.getItem('cs_cart') || '[]') } catch (e) { }
const money = n => '$' + n.toFixed(2);
const save = () => { try { localStorage.setItem('cs_cart', JSON.stringify(cart)) } catch (e) { } render() };
const toast = m => { const t = $('#toast'); t.textContent = m; t.classList.add('show'); setTimeout(() => t.classList.remove('show'), 1800) };
function render() {
  const box = $('#cartItems'); let total = 0, count = 0;
  box.innerHTML = cart.length ? '' : '<p class="muted">Your cart is empty.</p>';
  cart.forEach(c => {
    const p = PRODUCTS.find(x => x.id == c.id); if (!p) return; total += p.price * c.qty; count += c.qty;
    box.insertAdjacentHTML('beforeend', `<div class="ci"><span class="e">${p.emoji}</span><div><b>${p.name}</b><br>${money(p.price)}</div><div class="qty"><button data-m="${p.id}">−</button> ${c.qty} <button data-p="${p.id}">+</button></div></div>`)
  });
  $('#cartTotal').textContent = money(total); $('#cartCount').textContent = count;
}
const openCart = o => { $('#drawer').classList.toggle('open', o); $('#overlay').classList.toggle('show', o) };
$('#cartBtn').onclick = () => openCart(true); $('#closeCart').onclick = $('#overlay').onclick = () => openCart(false);
$$('.add').forEach(b => b.onclick = () => { const id = +b.dataset.id, i = cart.find(c => c.id == id); i ? i.qty++ : cart.push({ id, qty: 1 }); save(); toast('Added to cart 🎁') });
$('#cartItems').onclick = e => {
  const m = e.target.dataset.m, p = e.target.dataset.p;
  if (p) cart.find(c => c.id == p).qty++; if (m) { const c = cart.find(c => c.id == m); c.qty--; if (c.qty < 1) cart = cart.filter(x => x.id != m) } if (p || m) save()
};
$('#checkoutBtn').onclick = () => { if (!cart.length) return toast('Your cart is empty'); $('#cartField').value = JSON.stringify(cart); openCart(false); $('#checkoutModal').classList.add('show') };
$('#closeModal').onclick = () => $('#checkoutModal').classList.remove('show');
$('#burger').onclick = () => $('#menu').classList.toggle('open'); $$('#menu a').forEach(a => a.onclick = () => $('#menu').classList.remove('open'));
// filters
function filter(f) { $$('.card').forEach(c => c.style.display = (f == 'All' || c.dataset.cat == f) ? '' : 'none'); $$('#filters button').forEach(b => b.classList.toggle('on', b.dataset.f == f)) }
$$('#filters button').forEach(b => b.onclick = () => filter(b.dataset.f)); $$('[data-filter]').forEach(a => a.onclick = () => filter(a.dataset.filter));
// FAQ
$$('.q button').forEach(b => b.onclick = () => { const q = b.parentElement, o = q.classList.contains('open'); $$('.q').forEach(x => x.classList.remove('open')); if (!o) q.classList.add('open') });
// slider
const sl = $$('.slide'); if (sl.length) {
  let i = 0, d = $('#dots'); sl.forEach((_, n) => { const e = document.createElement('i'); e.onclick = () => go(n); d.appendChild(e) });
  function go(n) { i = (n + sl.length) % sl.length; sl.forEach((s, k) => s.classList.toggle('active', k == i));[...d.children].forEach((e, k) => e.classList.toggle('on', k == i)) }
  go(0); $('#next').onclick = () => go(i + 1); $('#prev').onclick = () => go(i - 1); setInterval(() => go(i + 1), 5500)
}
// scroll reveal
const io = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target) } }), { threshold: .12 });
$$('.card,.steps div,.perks div,.cbox,.ab-img').forEach(e => { e.classList.add('reveal'); io.observe(e) });
// snow
setInterval(() => { const s = document.createElement('div'); s.className = 'snow'; s.textContent = '❄'; s.style.left = Math.random() * 100 + 'vw'; s.style.fontSize = (10 + Math.random() * 16) + 'px'; s.style.animationDuration = (6 + Math.random() * 6) + 's'; document.body.appendChild(s); setTimeout(() => s.remove(), 12000) }, 600);
render();
