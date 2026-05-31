  </div><!-- /admin-content -->
</div><!-- /admin-main -->
<script>
// Mobile sidebar toggle
const sidebarToggle = document.getElementById('sidebarToggle');
if(sidebarToggle){
  sidebarToggle.style.display = 'block';
}
// Close sidebar on nav link click (mobile)
document.querySelectorAll('.admin-nav-link').forEach(l => {
  l.addEventListener('click', () => {
    if(window.innerWidth < 900) {
      document.getElementById('adminSidebar').classList.remove('open');
    }
  });
});
</script>
</body>
</html>
