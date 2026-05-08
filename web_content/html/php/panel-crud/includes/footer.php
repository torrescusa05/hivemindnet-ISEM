  </div> <!-- Fin container -->

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      // Animaciones fade-in si las hay
      document.querySelectorAll('.fade-in-up').forEach(element => {
        setTimeout(() => element.classList.add('visible'), 100);
      });
    });
  </script>
</body>
</html>
