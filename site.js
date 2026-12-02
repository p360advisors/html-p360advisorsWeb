const menu = document.querySelector('.menu');
const nav = document.querySelector('#nav-links');
const mobile = window.matchMedia('(max-width:850px)');
if (menu && nav) {
  document.documentElement.classList.add('js');
  menu.hidden = false;
  function closeMenu() { menu.setAttribute('aria-expanded','false'); nav.classList.remove('is-open'); }
  menu.addEventListener('click', () => { const open = nav.classList.toggle('is-open'); menu.setAttribute('aria-expanded',String(open)); });
  function escapeMenu(event) { if(event.key==='Escape' && mobile.matches && nav.classList.contains('is-open')) { closeMenu(); menu.focus(); } }
  menu.addEventListener('keydown',escapeMenu); nav.addEventListener('keydown',escapeMenu);
  nav.querySelectorAll('a').forEach(link => link.addEventListener('click', () => { if(mobile.matches) { closeMenu(); const target=document.getElementById(link.hash.slice(1)); if(target){target.tabIndex=-1;target.focus({preventScroll:true});} } }));
  mobile.addEventListener('change', () => { if(mobile.matches && nav.contains(document.activeElement)) menu.focus(); closeMenu(); });
}
const interest = document.querySelector('#interest');
if (interest) document.querySelectorAll('[data-interest]').forEach(link => link.addEventListener('click', () => { interest.value = link.dataset.interest; requestAnimationFrame(() => interest.focus({preventScroll:true})); }));
const form = document.querySelector('#inquiry');
if (form) {
 const status = document.querySelector('#status');
 let sending = false;
 form.addEventListener('submit', async event => {
  event.preventDefault(); if (sending) return;
  sending = true; form.setAttribute('aria-busy','true'); status.textContent = 'Sending your request…';
  try {
   const response = await fetch(form.action, {method:'POST',body:new FormData(form),headers:{Accept:'application/json'}});
   const result = await response.json();
   if (!response.ok || !result.ok) throw new Error(result.message || 'Unable to send your request.');
   form.reset(); status.textContent = result.message;
  } catch (error) { status.textContent = 'Your request could not be confirmed. Please try again or use Email us. Your entries have been retained.'; }
  finally { sending = false; form.removeAttribute('aria-busy'); }
 });
}
