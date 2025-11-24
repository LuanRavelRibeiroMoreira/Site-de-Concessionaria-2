async function carregarCarrosDestaque() {
  try {
    const resposta = await fetch("api/listar.php");
    const dados = await resposta.json();

    const container = document.getElementById("destaque-carros");
    if (!container) return; // só executa se for a página inicial

    container.innerHTML = "";

    // filtra só os carros
    const carros = dados.veiculos.filter(v => v.tipo === "carro");

    // pega apenas os 6 primeiros
    const carrosDestaque = carros.slice(0, 8);

    carrosDestaque.forEach(item => {
      const card = `
        <div class="card-veiculo" onclick="abrirDetalhe('${item.nome}')">
          <img src="${item.imagens[0]}" alt="${item.nome}" class="img-card">
          <h3>${item.nome}</h3>
          <p><strong>Ano:</strong> ${item.ano}</p>
          <p><strong>Câmbio:</strong> ${item.cambio}</p>
          <p><strong>Motor:</strong> ${item.motor}</p>
          <a href="${item.link}" target="_blank" onclick="event.stopPropagation()">Saiba mais</a>
        </div>
      `;
      container.innerHTML += card;
    });

  } catch (e) {
    console.error("Erro ao carregar carros em destaque:", e);
  }
}

// chama automaticamente apenas no index
if (window.location.pathname === "/" || window.location.pathname.includes("index.html")) {
  carregarCarrosDestaque();
}




async function carregarVeiculos() {
  try {
    const resposta = await fetch("api/listar.php");
    const dados = await resposta.json();

    const listaCarros = document.getElementById("conteudo-carros");
    const listaMotos = document.getElementById("conteudo-motos");

    if (!listaCarros && !listaMotos) return; // se não existir, não faz nada

    if (listaCarros) listaCarros.innerHTML = "";
    if (listaMotos) listaMotos.innerHTML = "";

    dados.veiculos.forEach(item => {
      const imagensBotoes = item.imagens.map(img => `
        <span class="bolinha" onclick="trocarImagem(this, '${img}')"></span>
      `).join("");

      const card = `
        <div class="card-veiculo" onclick="abrirDetalhe('${item.nome}')">
          <img src="${item.imagens[0]}" alt="${item.nome}" class="img-card">
          <h3>${item.nome}</h3>
          <p><strong>Ano:</strong> ${item.ano}</p>
          <p><strong>Preço:</strong> ${item.preco}</p>
          <p><strong>Câmbio:</strong> ${item.cambio}</p>
          <p><strong>Motor:</strong> ${item.motor}</p>
          <div class="bolinhas">${imagensBotoes}</div>
          <a href="${item.link}" target="_blank" onclick="event.stopPropagation()">Saiba mais</a>
        </div>
      `;

      if (item.tipo === "carro" && listaCarros) {
        listaCarros.innerHTML += card;
      } else if (item.tipo === "moto" && listaMotos) {
        listaMotos.innerHTML += card;
      }
    });

  } catch (e) {
    console.error("Erro ao carregar veículos:", e);
  }
}

carregarVeiculos();


function abrirDetalhe(nome) {
  // redireciona para detalhe.html com o nome do veículo na URL
  window.location.href = `detalhe.html?nome=${encodeURIComponent(nome)}`;
}

function trocarImagem(elemento, novaSrc) {
  const card = elemento.closest(".card-veiculo");
  const img = card.querySelector(".img-card");
  img.src = novaSrc;

  // destacar bolinha ativa
  card.querySelectorAll(".bolinha").forEach(b => b.classList.remove("ativo"));
  elemento.classList.add("ativo");
}


function toggleMute() {
  const video = document.getElementById("meuVideo");
  const icon = document.getElementById("soundStatus");


  video.muted = !video.muted;


  if (video.muted) {
    icon.classList.remove("fa-volume-up");
    icon.classList.add("fa-volume-mute");
  } else {
    icon.classList.remove("fa-volume-mute");
    icon.classList.add("fa-volume-up");
  }
}


function toggleMenu() {
  const menu = document.getElementById('circular-menu');
  menu.classList.toggle('active');
}

function destacarItem(elemento) {
    elemento.style.transform = 'scale(1.001)';
    elemento.style.border = '2px solid white';
    elemento.style.zIndex = "10";
    elemento.style.position = "relative";
    elemento.style.boxShadow = '0 0 10px 6px #ff1f1fff';
    

    // --- Mostrar imagem ---
    const imgSrc = elemento.getAttribute("data-img");
    if (imgSrc) {
        const preview = document.getElementById("preview-container");
        document.getElementById("preview-image").src = imgSrc;
        preview.style.display = "block";
        setTimeout(() => { preview.style.opacity = 1; }, 100);
    }
}

function removerDestaque(elemento) {
    elemento.style.transform = 'scale(1)';
    elemento.style.border = 'none';
    elemento.style.boxShadow = '4px 4px 6px rgba(0, 0, 0, 0.425)';


        const preview = document.getElementById("preview-container");

    setTimeout(() => {
        // só esconde se nenhum botão estiver com hover
        const hovered = document.querySelector(".botao-item:hover");
        if (!hovered) {
            preview.style.opacity = 0;
            setTimeout(() => { preview.style.display = "none"; }, 300);
        }
    }, 50);
}


/* video */

function toggleMute() {
  const video = document.getElementById("meuVideo");
  const btn = document.querySelector(".mute-btn");
  video.muted = !video.muted;
  btn.textContent = video.muted ? "🔇 Som" : "🔊 Som";
}



const switchBtn = document.getElementById('toggleSwitch');
const body = document.body;
const conteudoOff = document.getElementById('conteudo-off');
const conteudoOn = document.getElementById('conteudo-on');

switchBtn.addEventListener('click', () => {
  if (conteudoOff.style.display !== 'none') {
    body.classList.add('on');
    body.classList.remove('off');
    conteudoOff.style.display = 'none';
    conteudoOn.style.display = 'block';
  } else {
    body.classList.add('off');
    body.classList.remove('on');
    conteudoOff.style.display = 'block';
    conteudoOn.style.display = 'none';
  }
});