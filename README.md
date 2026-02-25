# Sistema Web - Programação Web I

Este repositório contém a atividade prática desenvolvida na disciplina de Programação Web I, do curso de Análise e Desenvolvimento de Sistemas (ADS) do IFCE Campus Boa Viagem.

---

## 🎯 Objetivo da Atividade

Desenvolver um mini sistema utilizando o framework Laravel, aplicando o padrão de arquitetura MVC (Model-View-Controller), organização de rotas, agrupamento com prefixo, criação de controllers e views, uso de parâmetros na URL e reutilização de código com a template engine Blade.

---

## 🚀 Etapas de Desenvolvimento

O projeto foi desenvolvido seguindo a estrutura:

### 1️⃣ Configuração das Rotas (routes/web.php)

- Criação de rotas principais nomeadas:
  - `/`
  - `/sobrenos`
  - `/contato`
  - `/login`

- Criação de grupo de rotas com prefixo `/app`
- Implementação de:
  - Parâmetros obrigatórios (fornecedores)
  - Parâmetros opcionais (produtos)

---

### 2️⃣ Controllers (app/Http/Controllers)

- Criação dos controllers utilizando Artisan
- Implementação do método `index()` para cada controller
- Envio de dados para as views
- Criação de arrays simulando registros (listagem de clientes)

---

### 3️⃣ Layout com Blade (resources/views/layouts)

- Criação de layout base `app.blade.php`
- Utilização de:
  - `@extends`
  - `@section`
  - `@yield`
  - `@include`
- Reutilização de menu de navegação
- Geração de links dinâmicos com `route()`

---

### 4️⃣ Views (resources/views)

- Páginas estruturadas utilizando o layout base
- Listagem de dados com `@foreach`
- Condicionais com `@if`
- Tratamento de parâmetros da URL
- Formatação de valores (ex: preço com number_format)

---

## 🛠 Tecnologias Utilizadas

- PHP
- Laravel
- Blade Template Engine
- HTML e CSS

---

## 👨‍💻 Autor

Nome: Francisco Dantas  
Curso: Análise e Desenvolvimento de Sistemas  
Disciplina: Programação Web I  
Instituição: IFCE Campus Boa Viagem  
Semestre: ADS S4
