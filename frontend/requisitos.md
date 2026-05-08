# Documento de Requisitos e Arquitetura: Plataforma Fitness Web (FitFolio Pro)

## 1. Visão Geral do Projeto
O objetivo é desenvolver do zero uma aplicação web completa para monitoramento de atividades físicas. O sistema não é um aplicativo mobile nativo, mas uma aplicação web que **deve ser responsiva e perfeitamente adaptável** a qualquer tamanho de tela (Desktop, Tablet e Mobile).

## 2. Stack Tecnológica Sugerida (A ser implementada pela IA)
* **Frontend:** HTML5, CSS3 moderno (Flexbox/Grid, variáveis CSS) e JavaScript Vanilla (ou framework/biblioteca, se a IA preferir para manter o design componentizado).
* **Backend & Banco de Dados:** **PocketBase** (BaaS). Ele gerenciará a autenticação, o banco de dados e fornecerá a API RESTful pronta.
* **Comunicação:** O Frontend deve se comunicar com o PocketBase via requisições HTTP (`fetch`/`axios` enviando e recebendo JSON) ou utilizando o próprio SDK Javascript do PocketBase.

## 3. Diretrizes de Design (Frontend)
* **Estilo Visual:** Minimalista, "Clean", interface clara (Light Mode por padrão). Foco em tipografia legível e uso de "espaço em branco" para respiro.
* **Cores:** Paleta neutra (brancos, cinzas claros e escuros) com uma cor de destaque vibrante para ações principais (ex: um tom de verde menta ou azul elétrico).
* **Layout:** Estilo *Dashboard*. Menu de navegação lateral (Sidebar) em desktops que se transforma em menu hambúrguer em telas menores. Cards com sombras suaves para exibir estatísticas.
* **Proibição:** O design deve ser criado do zero, focado em uma experiência premium.

## 4. Requisitos Funcionais (RF - O que o sistema DEVE fazer)
* **RF01 (Autenticação):** O usuário deve poder criar uma conta, fazer login e logout utilizando o sistema nativo da coleção "users" do PocketBase.
* **RF02 (Dashboard):** A tela inicial deve exibir um resumo visual das atividades da semana: Total de treinos, Minutos ativos e Calorias queimadas. (O Frontend deve buscar os registros e calcular esses totais).
* **RF03 (Gestão de Treinos - CRUD):**
    * **Create:** Registrar um novo treino (Tipo de Exercício, Duração em minutos, Intensidade [Baixa, Média, Alta], Data, e Calorias).
    * **Read:** Listar todos os treinos em uma tabela ou lista de cards com paginação ou scroll.
    * **Update:** Editar os detalhes de um treino já salvo.
    * **Delete:** Excluir um treino registrado.
* **RF04 (Filtros):** O usuário deve poder filtrar seus treinos por data ou por tipo de exercício.

## 5. Requisitos Não Funcionais (RNF - Como o sistema DEVE operar)
* **RNF01 (Responsividade):** A interface deve usar Media Queries para se adaptar perfeitamente a resoluções de 320px até 4K.
* **RNF02 (Segurança e Isolamento):** O Frontend deve enviar o Token de autenticação nas requisições. As *API Rules* no painel do PocketBase garantirão que um usuário só acesse e modifique os treinos vinculados ao seu próprio ID.
* **RNF03 (Feedback Visual):** O Frontend deve exibir *Loaders* (ícones de carregamento) ao aguardar a resposta da API do PocketBase e *Toasts/Alerts* estilizados para mensagens.

## 6. Regras de Negócio (RN) - Lógica no Frontend
Como o backend é o PocketBase (sem rotas customizadas de Node.js), as seguintes lógicas devem ser tratadas pelo Javascript do Frontend antes de enviar o JSON via POST/PUT:
* **RN01:** Se o usuário não informar as calorias manualmente ao criar um treino, o Frontend deve calcular um valor estimado (Ex: Intensidade Alta = 10 kcal/minuto, Média = 7 kcal/minuto, Baixa = 4 kcal/minuto) e enviar esse dado no JSON para o PocketBase.
* **RN02:** O formulário não deve permitir a seleção de datas futuras para os treinos.

## 7. Modelagem do Banco de Dados (Coleções do PocketBase)
O PocketBase deve ser configurado com as seguintes *Collections*:

**Coleção Padrão: `users`**
* Já vem com: `id`, `email`, `password` (gerenciados pelo PB).
* Campos adicionais a criar: 
    * `nome` (Text)
    * `peso_kg` (Number)

**Nova Coleção: `treinos`**
* `usuario` (Relation -> aponta para a coleção `users`, Max select: 1, obrigatório)
* `tipo_exercicio` (Text, obrigatório)
* `duracao_minutos` (Number, obrigatório)
* `intensidade` (Select: 'baixa', 'media', 'alta')
* `calorias` (Number)
* `data_treino` (Date, obrigatório)

## 8. Comunicação com a API (Endpoints Padrão do PocketBase)
* **Auth:** `/api/collections/users/auth-with-password` (Login)
* **Registrar:** `POST /api/collections/users/records`
* **Criar Treino:** `POST /api/collections/treinos/records`
* **Listar Treinos:** `GET /api/collections/treinos/records?filter=(usuario='ID_DO_USUARIO')`
* **Atualizar/Deletar:** `PATCH` ou `DELETE` em `/api/collections/treinos/records/ID_DO_TREINO`

---
**Instrução para a IA:** Confirme a leitura das atualizações envolvendo o uso do PocketBase. A partir de agora, não gere códigos de servidor Node.js/Express. O foco é desenvolver todo o Frontend e a lógica de comunicação (JS/JSON) compatível com a API padrão do PocketBase.