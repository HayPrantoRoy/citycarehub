    </main>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/image-resize.js"></script>
<script>
// Close sidebar on nav click (mobile)
document.querySelectorAll('.sidebar nav a').forEach(a => a.addEventListener('click', () => {
  if (window.innerWidth < 900) document.getElementById('sidebar').classList.remove('open');
}));
</script>
</body>
</html>
