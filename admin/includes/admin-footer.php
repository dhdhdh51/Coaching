    </div><!-- /.content -->
  </div><!-- /.main -->
</div><!-- /.admin -->
<script>
(function(){
  var btn = document.getElementById('menuBtn');
  var sb = document.getElementById('sidebar');
  var ov = document.getElementById('sbOverlay');
  function close(){ sb.classList.remove('open'); ov.classList.remove('show'); }
  if (btn) btn.addEventListener('click', function(){ sb.classList.toggle('open'); ov.classList.toggle('show'); });
  if (ov) ov.addEventListener('click', close);
  // confirm delete
  document.querySelectorAll('form[data-confirm]').forEach(function(f){
    f.addEventListener('submit', function(e){
      if(!confirm(f.getAttribute('data-confirm')||'Are you sure?')) e.preventDefault();
    });
  });
  // sync color text inputs with color pickers
  document.querySelectorAll('input[type=color][data-sync]').forEach(function(c){
    var t = document.getElementById(c.getAttribute('data-sync'));
    if(!t) return;
    c.addEventListener('input', function(){ t.value = c.value; });
    t.addEventListener('input', function(){ if(/^#[0-9a-fA-F]{6}$/.test(t.value)) c.value = t.value; });
  });
})();
</script>
</body>
</html>
