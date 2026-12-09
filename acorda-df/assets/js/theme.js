(function () {
  var menu = document.getElementById("menu");
  var bg = document.getElementById("menu-bg");
  var burger = document.getElementById("burger");
  if (!menu || !burger) return;

  function abreMenu() {
    menu.classList.add("open");
    menu.setAttribute("aria-hidden", "false");
    if (bg) bg.classList.add("on");
    burger.setAttribute("aria-expanded", "true");
    var fechar = menu.querySelector(".menu-x");
    if (fechar) fechar.focus();
  }
  function fechaMenu() {
    menu.classList.remove("open");
    menu.setAttribute("aria-hidden", "true");
    if (bg) bg.classList.remove("on");
    burger.setAttribute("aria-expanded", "false");
  }

  burger.addEventListener("click", abreMenu);
  if (bg) bg.addEventListener("click", fechaMenu);
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") fechaMenu();
  });
  menu.addEventListener("click", function (e) {
    if (e.target.closest(".menu-x")) {
      fechaMenu();
      burger.focus();
      return;
    }
    var botao = e.target.closest(".m-btn");
    if (!botao) return;
    var sub = document.getElementById(botao.getAttribute("aria-controls"));
    if (!sub) return;
    var abre = sub.hidden;
    sub.hidden = !abre;
    botao.setAttribute("aria-expanded", abre ? "true" : "false");
    var mais = botao.querySelector(".m-mais");
    if (mais) mais.textContent = abre ? "−" : "+";
  });

  document.querySelectorAll(".subnav-toggle").forEach(function (botao) {
    botao.addEventListener("click", function () {
      var caixa = botao.parentElement;
      var aberto = caixa.classList.toggle("aberto");
      botao.setAttribute("aria-expanded", aberto ? "true" : "false");
    });
  });

  var busca = document.querySelector(".search");
  var toggle = document.querySelector(".search-toggle");
  if (busca && toggle) {
    toggle.addEventListener("click", function () {
      var aberto = busca.classList.toggle("is-open");
      toggle.setAttribute("aria-expanded", aberto ? "true" : "false");
      if (aberto) {
        var campo = busca.querySelector("input");
        if (campo) campo.focus();
      }
    });
  }

  document.querySelectorAll("[data-voltar]").forEach(function (link) {
    link.addEventListener("click", function (e) {
      if (window.history.length > 1 && document.referrer && document.referrer.indexOf(location.host) !== -1) {
        e.preventDefault();
        history.back();
      }
    });
  });

  var ini = null;
  document.addEventListener("touchstart", function (e) {
    var t = e.touches[0];
    ini = t.clientX <= 24 ? { x: t.clientX, y: t.clientY, t: Date.now() } : null;
  }, { passive: true });
  document.addEventListener("touchend", function (e) {
    if (!ini) return;
    var t = e.changedTouches[0];
    var dx = t.clientX - ini.x;
    var dy = Math.abs(t.clientY - ini.y);
    var dt = Date.now() - ini.t;
    ini = null;
    if (dx > 80 && dy < 60 && dt < 700 && !menu.classList.contains("open")) {
      var voltar = document.querySelector("[data-voltar]");
      if (voltar) voltar.click();
    }
  }, { passive: true });

  var cookie = document.getElementById("cookie");
  var chave = "acorda_consent";
  function lerConsent() {
    try { return JSON.parse(localStorage.getItem(chave) || "null"); } catch (e) { return null; }
  }
  function grava(valor) {
    try {
      localStorage.setItem(chave, JSON.stringify({ medicao: valor, publicidade: valor, data: new Date().toISOString() }));
    } catch (e) {}
  }
  if (cookie && !lerConsent()) cookie.hidden = false;
  var aceitar = document.getElementById("cookie-aceitar");
  var recusar = document.getElementById("cookie-recusar");
  var reabre = document.getElementById("reabre-cookies");
  if (aceitar) aceitar.addEventListener("click", function () { grava(true); cookie.hidden = true; });
  if (recusar) recusar.addEventListener("click", function () { grava(false); cookie.hidden = true; });
  if (reabre && cookie) reabre.addEventListener("click", function () { cookie.hidden = false; });

  var pop = document.getElementById("pop");
  if (pop) {
    var visto = false;
    try { visto = !!sessionStorage.getItem("acorda_pop"); } catch (e) {}
    if (!visto) {
      var exibido = false;
      function mostrar() {
        if (exibido || !lerConsent()) return;
        exibido = true;
        pop.hidden = false;
      }
      setTimeout(mostrar, 30000);
      window.addEventListener("scroll", function () {
        var pct = (window.scrollY + window.innerHeight) / document.documentElement.scrollHeight;
        if (pct >= 0.5) mostrar();
      }, { passive: true });
      var fecharPop = document.getElementById("pop-x");
      function guardar() {
        pop.hidden = true;
        try { sessionStorage.setItem("acorda_pop", "1"); } catch (e) {}
      }
      if (fecharPop) fecharPop.addEventListener("click", guardar);
      pop.addEventListener("click", function (e) {
        if (e.target.closest(".pop-cta")) guardar();
      });
    }
  }

  document.addEventListener("click", function (e) {
    var botao = e.target.closest(".sh-copiar");
    if (!botao) return;
    var url = botao.getAttribute("data-url") || location.href;
    var pronto = function () {
      botao.setAttribute("data-copiado", "1");
      var sr = botao.querySelector(".sr");
      if (sr) sr.textContent = "Link copiado";
      setTimeout(function () { botao.removeAttribute("data-copiado"); }, 1600);
    };
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(url).then(pronto);
      return;
    }
    var area = document.createElement("textarea");
    area.value = url;
    area.setAttribute("readonly", "");
    area.style.position = "fixed";
    area.style.opacity = "0";
    document.body.appendChild(area);
    area.select();
    try { document.execCommand("copy"); pronto(); } catch (err) {}
    document.body.removeChild(area);
  });

  var fala = { fila: [], i: 0, on: false, pausada: false, tok: 0 };
  function textos() {
    var lista = [];
    var h = document.querySelector(".a-h1");
    var d = document.querySelector(".a-dek");
    if (h) lista.push(h.textContent);
    if (d) lista.push(d.textContent);
    document.querySelectorAll(".a-body p").forEach(function (p) { lista.push(p.textContent); });
    return lista.filter(Boolean);
  }
  function voz() {
    if (!("speechSynthesis" in window)) return null;
    var vozes = speechSynthesis.getVoices().filter(function (v) { return /^pt([-_]BR)?/i.test(v.lang); });
    return vozes[0] || null;
  }
  function status() {
    var el = document.getElementById("ouvir-status");
    var botao = document.getElementById("ouvir");
    var parar = document.getElementById("ouvir-parar");
    if (!botao) return;
    botao.textContent = !fala.on ? "Ouvir matéria" : (fala.pausada ? "Continuar" : "Pausar");
    botao.setAttribute("aria-pressed", fala.on ? "true" : "false");
    if (parar) parar.hidden = !fala.on;
    if (el) el.textContent = fala.on ? ("Lendo " + Math.min(fala.i + 1, fala.fila.length) + " de " + fala.fila.length) : "";
  }
  function proximo() {
    if (!fala.on || !("speechSynthesis" in window)) return;
    if (fala.i >= fala.fila.length) { parar(); return; }
    var tok = fala.tok;
    var u = new SpeechSynthesisUtterance(fala.fila[fala.i]);
    u.lang = "pt-BR";
    var v = voz();
    if (v) u.voice = v;
    u.onend = u.onerror = function () {
      if (tok !== fala.tok) return;
      fala.i += 1;
      proximo();
    };
    status();
    speechSynthesis.speak(u);
  }
  function iniciar() {
    if (!("speechSynthesis" in window)) return;
    speechSynthesis.cancel();
    fala.tok += 1;
    fala.fila = textos();
    fala.i = 0;
    fala.on = true;
    fala.pausada = false;
    status();
    proximo();
  }
  function pausar() {
    if (!fala.on || !("speechSynthesis" in window)) return;
    if (fala.pausada) speechSynthesis.resume();
    else speechSynthesis.pause();
    fala.pausada = !fala.pausada;
    status();
  }
  function parar() {
    fala.tok += 1;
    fala.on = false;
    fala.pausada = false;
    if ("speechSynthesis" in window) speechSynthesis.cancel();
    status();
  }
  document.addEventListener("click", function (e) {
    var alvo = e.target.closest("#ouvir, #ouvir-parar");
    if (!alvo) return;
    if (alvo.id === "ouvir-parar") parar();
    else if (!fala.on) iniciar();
    else pausar();
  });

  document.querySelectorAll(".yt-thumb img").forEach(function (img) {
    img.addEventListener("error", function () {
      var id = img.getAttribute("data-id");
      if (!id || img.getAttribute("data-tentou") === "1") {
        img.style.display = "none";
        return;
      }
      img.setAttribute("data-tentou", "1");
      img.src = "https://img.youtube.com/vi/" + id + "/hqdefault.jpg";
    });
  });
})();
