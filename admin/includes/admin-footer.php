<?php // admin/includes/admin-footer.php ?>
  </div><!-- end admin-content -->
</div><!-- end admin-main -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
// Admin confirm delete
document.querySelectorAll('.btn-delete').forEach(btn => {
  btn.addEventListener('click', function(e) {
    if (!confirm('Are you sure you want to delete this? This action cannot be undone.')) {
      e.preventDefault();
    }
  });
});
// Auto-dismiss alerts
setTimeout(() => {
  document.querySelectorAll('.alert-auto').forEach(a => {
    const bsAlert = bootstrap.Alert.getOrCreateInstance(a);
    bsAlert.close();
  });
}, 4000);
</script>
<?php if(isset($extraScript)) echo $extraScript; ?>
</body>
</html>
