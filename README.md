# Rádio Impacto da Fé — Starter (PHP Puro + MySQL + Bootstrap)

Projeto inicial produtivo para um site de rádio gospel com área restrita (login/sessão), CRUD de posts (notícias, artigos, pregações) e player de áudio.

## Tecnologias
- PHP 8+ (PDO)
- MySQL/MariaDB
- Bootstrap 5 (CDN)
- CSS custom (cores branca, laranja e azul)

## Estrutura
```
impacto-fe-php/
├── assets/
│   ├── css/style.css
│   ├── js/main.js
│   └── images/
├── includes/
│   ├── auth.php
│   ├── csrf.php
│   ├── db.php
│   ├── functions.php
│   ├── header.php
│   └── footer.php
├── public/
│   ├── index.php
│   ├── news.php
│   ├── post.php
│   ├── about.php
│   ├── contact.php
│   ├── login.php
│   └── logout.php
├── admin/
│   ├── index.php
│   ├── posts.php
│   ├── post_new.php
│   ├── post_edit.php
│   ├── post_delete.php
│   └── uploads/ (arquivos enviados)
├── install/
│   ├── schema.sql
│   └── create_admin.php
├── config.sample.php
└── README.md
```

## Instalação Rápida
1. **Crie o banco de dados** e tabelas em `phpMyAdmin`: importe `install/schema.sql`.
2. **Crie o arquivo de configuração**:
   - Copie `config.sample.php` para `config.php` e ajuste credenciais e `stream_url`.
3. **Crie o usuário admin**:
   - Acesse `install/create_admin.php` no navegador e cadastre o primeiro usuário.
4. Acesse:
   - Site público: `public/`
   - Área restrita (dashboard): `admin/` (exige login).

> **Segurança:** Após criar o primeiro usuário, apague a pasta `install/` ou proteja com `.htaccess`.

## Cores do Site
- Branco: `#FFFFFF`
- Laranja (primária): `#FF7A00`
- Azul (secundária): `#0D6EFD` (base Bootstrap) / sugerido `#1167B1`

## Streaming
Defina a URL do streaming em `config.php` → `app.stream_url`.

---

Gerado automaticamente em 2025-08-19T11:03:28.561623Z.
