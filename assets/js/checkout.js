document.addEventListener("DOMContentLoaded", () => {
  const radios = document.querySelectorAll(".radio-endereco");

  const displayFrete = document.getElementById("display-frete");
  const displayTotal = document.getElementById("display-total");
  const hiddenFrete = document.getElementById("hidden-frete");
  const hiddenTotal = document.getElementById("hidden-total");
  const btnConfirmar = document.getElementById("btn-confirmar");

  const subtotal = parseFloat(
    document.getElementById("total-container").dataset.subtotal
  );

  radios.forEach((radio) => {
    radio.addEventListener("change", () => {
      const cep = radio.dataset.cep;

      displayFrete.innerText = "Calculando...";
      btnConfirmar.disabled = true;

      fetch(`index.php?rota=compra&acao=calcularFrete&cep=${cep}`)
        .then((response) => response.json())
        .then((data) => {
          const frete = data.valor_frete;
          const novoTotal = subtotal + frete;

          displayFrete.innerText = data.valor_formatado;
          displayTotal.innerText =
            "R$ " + novoTotal.toFixed(2).replace(".", ",");

          hiddenFrete.value = frete.toFixed(2);
          hiddenTotal.value = novoTotal.toFixed(2);

          btnConfirmar.disabled = false;
        })
        .catch((error) => {
          console.error("Erro ao calcular frete:", error);
          displayFrete.innerText = "Erro ao calcular";
        });
    });
  });
});
