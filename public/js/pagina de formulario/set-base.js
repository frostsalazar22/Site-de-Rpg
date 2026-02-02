document.addEventListener("DOMContentLoaded", () => {
  const btn = document.getElementById("setBaseBtn");
  if (!btn) return;

  btn.addEventListener("click", async () => {
    // 🔥 GARANTIA DE CONTEXTO
    if (!window.store || !store.selected) {
      alert("Nenhuma criatura selecionada.");
      return;
    }

    const c = store.selected;

    // ===============================
    // NORMALIZAÇÃO DOS ATRIBUTOS
    // ===============================
    const atributos = {};

    // Compatibilidade com ambos os formatos (objeto ou array)
    if (c.attributes) {
      if (Array.isArray(c.attributes)) {
        c.attributes.forEach(([key, value]) => {
          atributos[key.toLowerCase()] = Number(value);
        });
      } else {
        Object.entries(c.attributes).forEach(([key, value]) => {
          atributos[key.toLowerCase()] = Number(value);
        });
      }
    } else if (c.stats && Array.isArray(c.stats)) {
      c.stats.forEach(([key, value]) => {
        atributos[key.toLowerCase()] = Number(value);
      });
    }

    // ===============================
    // PAYLOAD FINAL
    // ===============================
    const payload = {
      nome: c.name,
      tipo: c.type,
      classe_desafio: c.cr,
      elemento: c.element,
      tamanho: c.size,
      alinhamento: c.align,
      imagem: c.image,

      atributos: {
        for: atributos.for ?? atributos.força ?? null,
        des: atributos.des ?? atributos.destreza ?? null,
        con: atributos.con ?? atributos.constituição ?? null,
        int: atributos.int ?? atributos.inteligência ?? null,
        sab: atributos.sab ?? atributos.sabedoria ?? null,
        car: atributos.car ?? atributos.carisma ?? null
      },

      habilidades: c.abilities ?? c.actions_common ?? [],
      lore: c.lore ?? ""
    };

    // ===============================
    // ENVIO PARA BACKEND
    // ===============================
    try {
      const response = await fetch("/criatura/set-base", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')
            .content
        },
        body: JSON.stringify(payload)
      });

      if (!response.ok) throw new Error();

      alert("Criatura definida como base!");
      window.location.href = "/criatura/criar";
    } catch (err) {
      console.error(err);
      alert("Erro ao definir criatura base.");
    }
  });
});
