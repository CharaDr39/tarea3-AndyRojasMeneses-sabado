 (function () {
      const toggle = document.getElementById('togglePassword');
      const input  = document.getElementById('password');
      toggle.addEventListener('click', function () {
        const start = input.selectionStart;
        const end   = input.selectionEnd;
        const mostrar = input.type === 'password';
        input.type = mostrar ? 'text' : 'password';
        const icon = this.querySelector('i');
        icon.classList.toggle('bi-eye', !mostrar);
        icon.classList.toggle('bi-eye-slash', mostrar);
        this.setAttribute('aria-label', mostrar ? 'Ocultar contraseña' : 'Mostrar contraseña');
        this.setAttribute('title', this.getAttribute('aria-label'));
        setTimeout(() => {
          input.focus();
          if (start !== null && end !== null) input.setSelectionRange(start, end);
        }, 0);
      });
    })();