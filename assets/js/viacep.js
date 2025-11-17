const cepInput = document.getElementById("cep");

cepInput.addEventListener("blur", () => {
  let cep = cepInput.value.replace(/\D/g, "");

  if (cep.length === 8) {
    fetch(`https://viacep.com.br/ws/${cep}/json/`)
      .then((response) => response.json())
      .then((data) => {
        if (!data.erro) {
          document.getElementById("rua").value = data.logradouro;
          document.getElementById("bairro").value = data.bairro;
          document.getElementById("cidade").value = data.localidade;
          document.getElementById("estado").value = data.uf;
          document.getElementById("numero").focus();
        } else {
          alert("CEP não encontrado.");
          limparFormularioEndereco();
        }
      })
      .catch((error) => {
        console.error("Erro ao buscar CEP:", error);
        alert("Erro ao buscar o CEP.");
      });
  } else {
    limparFormularioEndereco();
  }
});

function limparFormularioEndereco() {
  document.getElementById("rua").value = "";
  document.getElementById("bairro").value = "";
  document.getElementById("cidade").value = "";
  document.getElementById("estado").value = "";
}
