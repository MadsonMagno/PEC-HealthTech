# 🏥 PEC - Prontuário Eletrônico do Cidadão

[![Laravel](https://img.shields.io/badge/Laravel-9.x|10.x-red.svg)](https://laravel.com/)
[![Livewire](https://img.shields.io/badge/Livewire-3.x-f06292.svg)](https://livewire.laravel.com/)
[![HealthTech](https://img.shields.io/badge/Dom%C3%ADnio-HealthTech-blue.svg)]()
[![Licença](https://img.shields.io/badge/Licen%C3%A7a-MIT-green.svg)]()

Um sistema moderno de Prontuário Eletrônico do Cidadão (PEC) projetado para otimizar o atendimento ao paciente, a gestão de dados clínicos e fluxos administrativos em unidades de saúde. Construído com foco em usabilidade, segurança e alta performance utilizando a **TALL Stack** (Tailwind, Alpine.js, Laravel, Livewire).

## 🚀 Visão do Projeto

Sistemas de saúde frequentemente sofrem com dados fragmentados. O projeto **PEC** centraliza informações de pacientes, encaminhamentos e histórico clínico em uma plataforma única, coesa e auditável.

---

## ⚡ Destaques Técnicos

- **Interface Reativa Dinâmica:** Utilização de Laravel Livewire para uma experiência de SPA (Single Page Application) fluida, mantendo a robustez do ecossistema PHP.
- **Controle de Acesso Granular:** Integração de autorização (Policies/Gates) garantindo que apenas profissionais de saúde autorizados acessem registros sensíveis.
- **Gestão Modular de Dados:** Módulos especializados para:
  - **Pacientes (Pessoa):** Cadastro completo demográfico e clínico.
  - **Encaminhamentos:** Rastreamento inteligente de transferências e consultas externas.
  - **Gestão de Produtos/Serviços:** Catalogação de suprimentos médicos e serviços clínicos.
- **Design com Tailwind CSS:** Interface limpa e responsiva, otimizada para uso em ambientes clínicos de alta demanda.

---

## 📐 Arquitetura

- **Backend:** PHP 8.1+ & Framework Laravel.
- **Frontend:** Livewire + Blade Templates + Tailwind CSS.
- **Autenticação:** Laravel Jetstream / Fortify (Sanctum) para sessões seguras.
- **Banco de Dados:** Estrutura otimizada para integridade relacional.

---

## 🚦 Como Iniciar

1. **Clonar e Instalar:**
   ```bash
   git clone https://github.com/MadsonMagno/PEC-HealthTech.git
   composer install
   npm install && npm run build
   ```
2. **Configuração:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. **Migrações:**
   ```bash
   php artisan migrate --seed
   ```
4. **Servidor:**
   ```bash
   php artisan serve
   ```

---

## 📝 Licença

Desenvolvido como uma demonstração de desenvolvimento full-stack de alto nível no contexto de HealthTech.
