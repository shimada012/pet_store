/* A Home aplica zoom (largura/1440, máx. 1) no body inteiro.
   Aqui só a navbar recebe essa mesma escala, para ficar idêntica à da Home. */
(function () {
  var root = document.documentElement;
  function ajustar() {
    root.style.setProperty('--nav-zoom', Math.min(root.clientWidth / 1440, 1));
  }
  ajustar();
  window.addEventListener('resize', ajustar);
})();
