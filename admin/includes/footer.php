    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
      document.querySelectorAll('.admin-sidebar nav a').forEach(link => {
        link.addEventListener('click', () => {
          document.querySelectorAll('.admin-sidebar nav a').forEach(el => el.classList.remove('active'));
          link.classList.add('active');
        });
      });
    </script>
  </body>
</html>