/* Login e cadastro: a navbar recebe a MESMA escala que a Home aplica no body (script.js),
   para ficar idêntica em qualquer largura de tela. O cartão usa uma escala própria. */
(function(){
 const root=document.documentElement;
 function escalaNavbar(){
  const w=root.clientWidth;
  root.style.setProperty('--nav-zoom',Math.min(w/1440,1));
 }
 escalaNavbar();

 const card=document.querySelector('.card-wrap');const stage=document.querySelector('.stage');
 function ajustar(){
  escalaNavbar();
  if(!card||!stage)return;
  const w=stage.clientWidth,h=stage.clientHeight;
  const scale=Math.min(1,(w-36)/1250,(h-24)/620);
  card.style.transform=`scale(${Math.max(.1,scale)})`;
 }
 window.addEventListener('resize',ajustar);window.addEventListener('load',ajustar);ajustar();
})();
