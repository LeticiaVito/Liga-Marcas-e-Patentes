document.getElementById('brand-photo').addEventListener('change', function(event) {
    const file = event.target.files[0];
    const filePreviewContainer = document.getElementById('file-preview');

    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            filePreviewContainer.innerHTML = `<img src="${e.target.result}" alt="Preview da Foto" />`;
        };
        reader.readAsDataURL(file);
    }
});


document.getElementById('form').addEventListener('submit', function(event) {
    event.preventDefault(); // Impede o comportamento padrão de envio do formulário, evitando o recarregamento da página
  
    // Exibe a mensagem de sucesso
    document.getElementById('sucesso').style.display = 'flex';
    
    // Limpar o formulário (opcional, se desejar limpar os campos após o envio)
    document.getElementById('form').reset();
    
    // Define um tempo para esconder a mensagem após 3 segundos (se quiser que ela desapareça automaticamente)
    setTimeout(function() {
      document.getElementById('sucesso').style.display = 'none';
    }, 3000); // 3 segundos
    
  });
  
  // Função para fechar a mensagem manualmente
  function fecharMensagem() {
    document.getElementById('sucesso').style.display = 'none';
  }

  function toggleFaq(element) {
    let answer = element.nextElementSibling;
    let icon = element.querySelector(".toggle-icon");
    
    if (answer.style.display === "block") {
        answer.style.display = "none";
        icon.textContent = "+";
    } else {
        answer.style.display = "block";
        icon.textContent = "-";
    }
}


    // Função que rola até o formulário
    function scrollToForm() {
        const form = document.querySelector('.sectionn-form-container'); // Seleciona o formulário
        form.scrollIntoView({ behavior: 'smooth' }); // Faz rolagem suave até o formulário
    }

