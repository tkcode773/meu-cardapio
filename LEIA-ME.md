# Meu Cardápio — Laravel + Livewire 3

## 1. Criar o projeto
```bash
composer create-project laravel/laravel meu-cardapio
cd meu-cardapio
```
> Se o passo 2 der erro de versão no Laravel 13, crie com o 12:
> `composer create-project laravel/laravel:^12.0 meu-cardapio`

## 2. Instalar o Livewire 3
```bash
composer require livewire/livewire:^3.0
```

## 3. Copiar os arquivos
Copie as pastas deste zip (`app`, `resources`, `routes`) para dentro do projeto,
substituindo quando pedir. Arquivos:

- `routes/web.php` — rotas (home, /login, /admin)
- `app/Livewire/AuthCard.php` — login e cadastro
- `app/Livewire/Admin/Dashboard.php` — painel + sair
- `resources/views/home.blade.php` — página inicial
- `resources/views/livewire/auth-card.blade.php` — card de login/cadastro
- `resources/views/livewire/admin/dashboard.blade.php` — painel
- `resources/views/components/layouts/app.blade.php` e `admin.blade.php` — layouts
- `resources/views/components/logo.blade.php` — logo em texto "Meu Cardápio"
- `resources/css/app.css` — Tailwind

## 4. Rodar
```bash
npm install
php artisan migrate
php artisan serve
npm run dev
```
(`serve` e `npm run dev` em dois terminais.) Acesse http://127.0.0.1:8000

## Quem clonar do GitHub
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
```
