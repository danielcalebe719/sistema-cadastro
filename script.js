// ValidateEmail

document.getElementById("formCadastro").addEventListener("submit", function(event) {
    // Seleciona o formulário pelo id "formCadastro" e adiciona um evento de envio (submit)

    const nome = document.getElementById("nome").value;
    // Captura o valor digitado no campo nome

    const email = document.getElementById("email").value;
    // Captura o valor digitado no campo e-mail

    const senha = document.getElementById("senha").value;
    // Captura o valor digitado no campo senha

    // Validação simples
    if (nome === "" || email === "" || senha === "") {
        // Verifica se algum dos campos está vazio

        alert("Todos os campos devem ser preenchidos!");
        // Exibe uma mensagem de alerta para o usuário

        event.preventDefault();
        // Impede o envio do formulário para o servidor

        return;
        // Encerra a execução da função
    }

    if (!validateEmail(email)) {
        // Verifica se o e-mail informado é inválido

        alert("Por favor, insira um e-mail válido!");
        // Exibe uma mensagem de alerta ao usuário

        event.preventDefault();
        // Impede o envio do formulário caso o e-mail seja inválido

        return;
        // Encerra a execução da função
    }

    alert("Cadastro realizado com sucesso!");
    // Exibe uma mensagem de sucesso caso todos os dados estejam corretos
});

// Função de validação de e-mail
function validateEmail(email) {
    // Declara uma função chamada validateEmail que recebe o e-mail como parâmetro

    const re = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    // Cria uma expressão regular para validar o formato do e-mail

    return re.test(String(email).toLowerCase());
    // Converte o e-mail para texto, transforma em minúsculas e testa se ele corresponde ao padrão
}