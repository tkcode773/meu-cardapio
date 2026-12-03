---
name: Meu Cardápio
description: Cardápio digital no mundo do cartaz de oferta pintado à mão.
colors:
  cartaz: "#ffe14d"
  cartaz-claro: "#fff3b0"
  cartaz-escuro: "#f2c500"
  pincel: "#d7261e"
  pincel-escuro: "#b01d16"
  tinta: "#16120d"
  tinta-suave: "#4a4237"
  papel: "#ffffff"
  linha: "#e6dfcf"
typography:
  display:
    fontFamily: "Knewave, 'Arial Black', sans-serif"
    fontSize: "4.5rem"
    fontWeight: 400
    lineHeight: 1.02
    letterSpacing: "0em"
  titulo:
    fontFamily: "Onest, ui-sans-serif, system-ui, sans-serif"
    fontSize: "1.25rem"
    fontWeight: 800
    lineHeight: 1.3
  body:
    fontFamily: "Onest, ui-sans-serif, system-ui, sans-serif"
    fontSize: "1rem"
    fontWeight: 400
    lineHeight: 1.6
  rotulo:
    fontFamily: "Onest, ui-sans-serif, system-ui, sans-serif"
    fontSize: "0.875rem"
    fontWeight: 600
    lineHeight: 1.4
  preco:
    fontFamily: "Knewave, 'Arial Black', sans-serif"
    fontSize: "1.125rem"
    fontWeight: 400
    lineHeight: 1.2
rounded:
  etiqueta: "6px"
  controle: "12px"
  painel: "24px"
  celular: "44px"
  pilula: "999px"
spacing:
  xs: "4px"
  sm: "8px"
  md: "16px"
  lg: "24px"
  xl: "48px"
  secao: "96px"
components:
  button-primary:
    backgroundColor: "{colors.pincel}"
    textColor: "{colors.papel}"
    typography: "{typography.titulo}"
    rounded: "{rounded.controle}"
    padding: "16px 28px"
  button-primary-hover:
    backgroundColor: "{colors.pincel-escuro}"
  button-outline:
    backgroundColor: "transparent"
    textColor: "{colors.tinta}"
    rounded: "{rounded.pilula}"
    padding: "6px 16px"
  button-outline-hover:
    backgroundColor: "{colors.tinta}"
    textColor: "{colors.cartaz}"
  input:
    backgroundColor: "{colors.papel}"
    textColor: "{colors.tinta}"
    rounded: "{rounded.controle}"
    padding: "10px 14px"
  etiqueta-preco:
    backgroundColor: "{colors.cartaz}"
    textColor: "{colors.tinta}"
    typography: "{typography.preco}"
    rounded: "{rounded.etiqueta}"
    padding: "6px 12px"
  nav-item-ativo:
    backgroundColor: "{colors.tinta}"
    textColor: "{colors.cartaz}"
    rounded: "{rounded.controle}"
    padding: "10px 12px"
---

# Design System: Meu Cardápio

## Overview

O mundo é o cartaz de oferta pintado à mão de lanchonete, feira e mercadinho: campo amarelo, preço em pincel vermelho, tinta preta. A home (modo Persuade) é construída em volta de uma demonstração: o visitante muda o preço de um prato e vê o cardápio no celular atualizar. O painel (modo Operate) usa só a cor, a tipografia e um gesto do mundo; layout e controles são os padrões de qualquer painel.

## Colors

### Primary
- **Amarelo cartaz** `#ffe14d`: o campo que domina o topo da home, o menu lateral do painel e as etiquetas. Cor comprometida, ocupa regiões inteiras.
- **Pincel** `#d7261e`: preços, ação principal, números dos passos, erros. Texto branco por cima (contraste 5,1:1). Sobre o amarelo, só em texto grande (3,9:1).

### Neutral
- **Tinta** `#16120d` texto e faixas pretas; **tinta suave** `#4a4237` texto secundário (8,9:1 no branco); **papel** `#ffffff` (fundo da home e da área de trabalho do painel); **linha** `#e6dfcf` divisórias.

### Named Rules
- **Sem creme.** O fundo claro é branco ou amarelo, nunca papel creme.
- **Vermelho é preço ou ação.** Não usar o pincel como enfeite.

## Typography

- **Knewave** (display e preços): só títulos grandes, logo e preços. Nunca em texto corrido ou rótulo pequeno.
- **Onest** (tudo o mais): 400 texto, 600 rótulos, 800 títulos de seção do painel e nomes.

### Hierarchy
Display 3rem a 4.5rem em Knewave com `text-wrap: balance`; títulos de seção 2.25rem a 3rem em Knewave; título de bloco 1.25rem Onest 800; corpo 1rem a 1.125rem Onest 400 com medida até ~65ch; rótulos 0.875rem Onest 600. Números em colunas com `tabular-nums`.

## Layout

Faixas de largura total que alternam amarelo, branco e preto; conteúdo em `max-w-7xl` com gutter de 24px. Mais espaço acima do título do que abaixo. Painel: menu lateral amarelo de 288px no desktop; no celular, barra amarela com o menu em pílulas roláveis. Faixa amarela de boas-vindas de largura total, área de trabalho branca em `max-w-6xl`.

## Elevation & Depth

### Shadow Vocabulary
- `shadow-cartaz`: `0 10px 24px -8px rgb(22 18 13 / .35)` para botão principal, card de cadastro e cartões do painel.
- `shadow-etiqueta`: `0 6px 14px -6px rgb(22 18 13 / .4)` para etiquetas de preço e de categoria.
Sempre com deslocamento e desfoque; nada de sombra dura sem desfoque.

## Shapes

Bordas de 2px em tinta nos objetos que precisam se destacar (card de cadastro, etiqueta de preço da demo, primeiros passos). Raios: etiqueta 6px, controles 12px, painéis 24px, celular 44px, pílula para botão secundário. Etiquetas podem ter leve rotação de ±1 a 2 graus, como cartaz colado.

## Components

### Buttons
Primário: fundo pincel, texto branco 800, raio 12px; hover pincel escuro e sobe 2px. Secundário: contorno de 2px em tinta, pílula; hover inverte para tinta com texto amarelo.

### Inputs
Borda 2px em tinta a 25%, foco com borda tinta e anel amarelo de 4px. Erros em pincel, 600, ligados por `aria-describedby`.

### Etiqueta de preço
Classe `.etiqueta` (app.css): borda de 2px em tinta, raio 10px, sombra de etiqueta e o furo do barbante à esquerda (`::before`), cuja cor vem de `--furo` (o fundo que aparece pelo furo). Usada no controle da demo, nas legendas das fotos e no "R$ ?" do painel. Preço em Knewave pincel; quando o preço muda, o antigo aparece riscado ("de R$ 32,90"), como no cartaz de oferta, e a animação `cartaz-colado` (520ms, ease-out exponencial) é o único momento de movimento autoral da página.

### Navegação do painel
Item ativo em tinta com texto amarelo; itens ainda não construídos com opacidade 60% e selo "em breve".

## Do's and Don'ts

- Faça: mostre o produto funcionando com dados de exemplo marcados como exemplo.
- Faça: tema da seleção de texto, cursor, foco e barra de rolagem com a paleta (já em `resources/css/app.css`).
- Não faça: etiqueta-sobretítulo acima de título, grade de cards iguais com ícone em quadradinho, números gigantes de métrica.
- Não faça: inventar clientes, números ou depoimentos.
