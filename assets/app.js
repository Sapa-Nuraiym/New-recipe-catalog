// CSP script-src 'self' болғандықтан, inline JS жоқ — барлығы осы файлда
document.addEventListener('submit', function (e) {
  var msg = e.target.getAttribute('data-confirm');
  if (msg && !window.confirm(msg)) e.preventDefault();
});
document.addEventListener('input', function (e) {
  if (e.target.id === 'comment-body') {
    var out = document.getElementById('comment-count');
    if (out) out.textContent = e.target.value.length;
  }
});
