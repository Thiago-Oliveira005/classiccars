 const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  const cpfRegex = /^\d{3}\.\d{3}\.\d{3}-\d{2}$/;

  document.addEventListener('DOMContentLoaded', function() {
    const emailInput = document.getElementById('id_email');
    const cpfInput = document.getElementById('id_cpf');
    const form = document.querySelector('form');

    emailInput.addEventListener('blur', function() {
      validateEmail(emailInput);
    });

    cpfInput.addEventListener('blur', function() {
      validateCPF(cpfInput);
    });

    form.addEventListener('submit', function(event) {
      const emailValido = validateEmail(emailInput);
      const cpfValido = validateCPF(cpfInput);

      if (!emailValido || !cpfValido) {
        event.preventDefault();
        alert('Por favor, corrija os campos inválidos antes de enviar o formulário.');
      }
    });
  });


  function validateEmail(input) {
    const email = input.value.trim();

    if (emailRegex.test(email)) {
      input.style.border = '1px solid green';
      input.setCustomValidity('');
      return true;
    } else {
      input.style.border = '2px solid red';
      input.setCustomValidity('Por favor, insira um endereço de e-mail válido.');
      input.reportValidity();
      return false;
    }
  }

  function validateCPF(input) {
    const cpf = input.value.trim();

    if (cpfRegex.test(cpf)) {
      input.style.border = '1px solid green';
      input.setCustomValidity('');
      return true;
    } else {
      input.style.border = '2px solid red';
      input.setCustomValidity('Digite o CPF no formato 999.999.999-99');
      input.reportValidity();
      return false;
    }
  }