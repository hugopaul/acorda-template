---
target: template estatico Acorda DF
total_score: 22
max_score: 40
na_heuristics: 
p0_count: 1
p1_count: 3
target_identity: "file:C:\\Users\\hugop\\Downloads\\acorda-df-projeto\\prototipo-acorda-df-seo\\index.html"
target_fingerprint: "sha256:c53ddce6a93a63b9147b323614b2614b217cb7b0736c948c432cbb898c397792"
target_path: "C:\\Users\\hugop\\Downloads\\acorda-df-projeto\\prototipo-acorda-df-seo\\index.html"
timestamp: 2026-12-08T22-26-12Z
slug: prototipo-acorda-df-seo-index-html
---
Method: dual-agent (A: f48fee4f-581d-4c48-aa07-a6d2df28de05 · B: b3ad43cf-4406-41e1-be35-28591d4aff39)

## Design Health Score

| # | Heuristic | Score | Key Issue |
|---|-----------|-------|-----------|
| 1 | Visibility of System Status | 2 | A editoria ativa não aparece no chrome; a busca usa a classe de estado vazio para a contagem; a troca de rota não move o foco para o conteúdo. |
| 2 | Match System / Real World | 3 | Editorias e “Ouvir matéria” falam a língua do leitor; “Subtítulo de seção” e “970×90” vazam a oficina. |
| 3 | User Control and Freedom | 3 | Voltar, Escape e Recusar existem; o hambúrguer só abre. |
| 4 | Consistency and Standards | 2 | A faixa de editorias sumiu no desktop; o item ativo do CSS nunca é pintado. |
| 5 | Error Prevention | 2 | Campos obrigatórios seguram o formulário; o aviso de cookies promete escolha e só oferece Aceitar ou Recusar. |
| 6 | Recognition Rather Than Recall | 2 | As editorias só existem no menu, também no desktop; abaixo de 520 px a busca some. |
| 7 | Flexibility and Efficiency | 2 | Há skip link, filtros e leitura em voz; não há caminho visível para quem já sabe a editoria. |
| 8 | Aesthetic and Minimalist Design | 2 | A manchete manda; o borrão da foto vaza e os slots tracejados competem com o texto. |
| 9 | Error Recovery | 2 | O 404 e a busca vazia devolvem últimas notícias; o formulário depende do balão nativo. |
| 10 | Help and Documentation | 2 | Sobre, política editorial e termos existem; “Preferências” reabre o mesmo aviso. |
| **Total** | | **22/40** | **Aceitável** |

## Design Specificity Verdict

**LLM assessment:** A capa é de um jornal do Distrito Federal. Papel #FAF9F4, Archivo Black, o coral no dado da manchete, o bloco oliva de Mais lidas e a árvore Distrito Federal / Entorno / Eleições 2026 não servem a outro veículo. O que o leitor do site no ar reconhece de imediato — a faixa azul-marinho com as editorias — está no CSS e não entra na página. A identidade de cor e tipo está; a silhueta da homepage, não.

**Deterministic scan:** `detect --json` saiu com código 2. 26 achados, 13 arquivos, 2 regras, todas com line 0: `cream-palette` (warning, 13) e `repeating-stripes-gradient` (advisory, 13). O creme é o mesmo token `--paper:#FAF9F4` copiado em cada HTML, não 13 paletas. As listras estão no placeholder de anúncio e no thumb vazio de vídeo.

**Visual overlays:** A injeção de detect.js funcionou. O console acrescentou `low-contrast` (3,7:1, #e2503f sobre #faf9f4), `undersized-ui-text` (“Publicidade”, 10px), `skipped-heading` (h1 do lead seguido de h3) e `hero-eyebrow-chip`. O chapéu de editoria é o kicker de jornal desta identidade e fica. O creme da página também fica: é o papel do veículo, não um fundo genérico.

## Overall Impression

O pico é a manchete. O resto da primeira tela pede para o leitor adivinhar onde estão Brasília, a busca e o texto da matéria.

## What's Working

- A marcação coral do dado na manchete, sobre papel e Archivo Black, é o gesto mais autoral da capa.
- O menu azul-marinho, com filete coral e subitens em sentença, organiza o DF de verdade.
- Mais lidas em oliva, Voltar, trilha, “Ouvir matéria” e compartilhar com nome acessível já são ferramentas de leitura.

## Priority Issues

- **[P0] No celular a busca desaparece.** Abaixo de 520 px, `.search { display: none }` e o menu não tem campo.
- **[P1] As editorias sumiram do desktop.** O CSS da faixa navy existe e não é usado. O hambúrguer virou o único caminho, também em 1920 px.
- **[P1] A foto vaza e a falta de foto vira cartaz.** O blur escapa do quadro; sem imagem, o buraco é “BRASIL” em Archivo Black.
- **[P1] A matéria ainda é o gabarito.** Colchetes, subtítulo genérico, legenda genérica e a medida do anúncio em pixels.
- **[P2] O cookie mente o nome e come a segunda chamada.** “Preferências” reabre Aceitar/Recusar.

## Persona Red Flags

**Jordan:** o banner cobre a segunda manchete; as editorias não estão na capa; a matéria é instrução entre colchetes.

**Sam:** com o menu fechado os links continuam no tab order; a troca de hash não foca `#app`; o kicker de 12 px fica em 3,65:1; o diálogo de cookies não é modal e a leitura segue para o menu fora da tela.

**Casey:** a busca não está na tela; o × do menu não tem alvo de 44 px; o hambúrguer não fecha.

## Minor Observations

- Vários cards repetem o mesmo horário.
- O H1 da busca não mostra o termo.
- Imagem e título da mesma matéria são dois tab stops.
- Os três vídeos se chamam “Assista no YouTube”.
- `prefers-reduced-motion` só alcança o submenu.

## Questions to Consider

- Se o leitor reconhece o Acorda pela faixa azul-marinho, o que a capa ganha ao esconder as editorias atrás do hambúrguer também no desktop?
- A voz do 58,8% em coral ainda existe quando o corpo da matéria é um colchete?
- No celular, a pessoa deve achar uma notícia com o polegar, ou a única tarefa prevista é rolar a capa?
