let valor = 30000;
let prazo = 120;
let taxa = 0.013;

const valorRange = document.getElementById("valorRange");

valorRange.addEventListener("input", function () {
  valor = this.value;
  document.getElementById("valorTexto").innerText = valor.toLocaleString();
  atualizar();
});

function selecionarPrazo(btn, p) {
  prazo = p;
  document
    .querySelectorAll(".prazos button")
    .forEach((b) => b.classList.remove("ativo"));
  btn.classList.add("ativo");
  atualizar();
}

function selecionarTipo(btn, tipo) {
  document
    .querySelectorAll(".btn-tipo")
    .forEach((b) => b.classList.remove("ativo"));
  btn.classList.add("ativo");
  document.getElementById("tipo_credito").value = tipo;
}

function atualizar() {
  let total = valor * (1 + taxa);
  let parcela = total / prazo;

  document.getElementById("resValor").innerText =
    Number(valor).toLocaleString();
  document.getElementById("resPrazo").innerText = prazo;
  document.getElementById("totalPagar").innerText = total.toFixed(2);
  document.getElementById("parcela").innerText = parcela.toFixed(2);

  document.getElementById("valorInput").value = valor;
  document.getElementById("prazoInput").value = prazo;
}

atualizar();

// Pega os elementos
const valorSlider = document.getElementById("valor");
const valorLabel = document.getElementById("valorLabel");

const prazoSlider = document.getElementById("prazo");
const prazoLabel = document.getElementById("prazoLabel");

// Atualiza o valor inicial ao carregar a página
valorLabel.textContent = `R$ ${Number(valorSlider.value).toLocaleString()}`;
prazoLabel.textContent = `${prazoSlider.value} meses`;

// Evento para atualizar o valor quando o slider muda
valorSlider.addEventListener("input", () => {
  valorLabel.textContent = `R$ ${Number(valorSlider.value).toLocaleString()}`;
});

// Evento para atualizar o prazo
prazoSlider.addEventListener("input", () => {
  prazoLabel.textContent = `${prazoSlider.value} meses`;
});
