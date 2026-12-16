/* PLBNB 관리자 화면 스크립트 */
(function () {
  'use strict';
  /* 삭제 등 되돌리기 어려운 동작은 한 번 더 묻는다 */
  document.addEventListener('click', function (e) {
    var el = e.target.closest('[data-confirm]');
    if (el && !window.confirm(el.getAttribute('data-confirm'))) e.preventDefault();
  });
  /* 모바일 메뉴 */
  var navBtn = document.querySelector('.navBtn'), side = document.getElementById('side');
  if (navBtn && side) navBtn.addEventListener('click', function () {
    var open = side.classList.toggle('open'); navBtn.setAttribute('aria-expanded', String(open));
  });
  /* 노출 순서: ▲▼ 로 행 이동 */
  document.querySelectorAll('[data-sortable]').forEach(function (tbody) {
    tbody.addEventListener('click', function (e) {
      var b = e.target.closest('[data-move]'); if (!b) return;
      var tr = b.closest('tr');
      if (b.getAttribute('data-move') === 'up' && tr.previousElementSibling) tbody.insertBefore(tr, tr.previousElementSibling);
      if (b.getAttribute('data-move') === 'down' && tr.nextElementSibling) tbody.insertBefore(tr.nextElementSibling, tr);
      b.focus();
    });
  });
  /* 관련 콘텐츠 검색 */
  document.querySelectorAll('.relFilter').forEach(function (input) {
    var items = input.parentNode.querySelectorAll('.checks li');
    input.addEventListener('input', function () {
      var q = input.value.trim().toLowerCase();
      items.forEach(function (li) { li.hidden = q !== '' && li.textContent.toLowerCase().indexOf(q) === -1; });
    });
  });
})();
