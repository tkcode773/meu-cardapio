# Meu Cardápio

Plataforma para restaurantes, lanchonetes e lojas criarem seu cardápio digital. O cliente acessa pelo celular, sem precisar baixar nada.

**Turma:** 2DSB

**Integrantes:**

- Manoel Carlos
- Gustavo Fernandes
- Eduardo Miguel
- Victor Gabriel

## O que já funciona

- Página inicial com demonstração do cardápio (mude o preço e veja o celular atualizar)
- Cadastro e login
- Painel administrativo inicial

Em desenvolvimento: categorias, produtos com foto, pedidos e QR Code.

## Tecnologias

Laravel 13, Livewire 3, Tailwind CSS 4 e Vite.

## Como rodar

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run dev
```

Em outro terminal:

```bash
php artisan serve
```

Acesse http://127.0.0.1:8000

## Créditos

Fotos do [Unsplash](https://unsplash.com) (lista em `public/images/CREDITOS.md`).
