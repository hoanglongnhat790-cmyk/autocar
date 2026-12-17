        </main>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('keydown', (e) => {
      if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
        const q = document.getElementById('adminQuickSearch');
        if (q) { e.preventDefault(); q.focus(); }
      }
    });
  </script>
  <script src="<?= base_url('js/admin.js') ?>"></script>
  <script src="<?= base_url('js/liquid-glass.js') ?>?v=<?= (int)filemtime(__DIR__ . '/../../../public/js/liquid-glass.js') ?>"></script>
</body>
</html>
