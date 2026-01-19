# ⚡ Estudo Introdutório de Laravel Livewire

O foco deste módulo foi introduzir o **Laravel Livewire**, uma ferramenta "Full-Stack" para o framework que permite construir interfaces dinâmicas e reativas sem sair do conforto do PHP.

## 🚀 O que foi abordado

- **Conceito de Livewire:** Como ele sincroniza o backend (PHP) com o frontend (HTML) via AJAX automaticamente.
- **Componentes:**
  - Criação de componentes de classe (`php artisan make:livewire`).
  - **Inline Components:** Componentes que não precisam de arquivo de view separado.
  - **Full Page Components:** Usando componentes Livewire diretamente como páginas (rotas), dispensando Controllers tradicionais.
- **Propriedades e Data Binding:**
  - Como passar dados da classe PHP para a View (`public $prop`).
  - Binding de inputs (`wire:model`) para atualizar dados em tempo real.
  - Tipos de dados suportados (Strings, Arrays, Collections).
- **Actions:** Como disparar métodos PHP a partir de eventos do navegador (cliques, submits) usando `wire:click`.
- **Stubs:** Personalização da estrutura padrão dos arquivos gerados pelo artisan.

## 🛠️ Tecnologias Utilizadas

- **PHP 8.x**
- **Laravel 11**
- **Laravel Livewire 4.0** (Framework de reatividade)
- **Blade**
- **Alpine.js** (Injetado automaticamente pelo Livewire para interações leves)
