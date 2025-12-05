# Funcional Bank API

API GraphQL desenvolvida em PHP + Laravel para simulação de funcionalidades de um banco digital.

## 📋 Requisitos

- PHP >= 8.2
- Composer
- PostgreSQL (ou Docker)
- Docker e Docker Compose (opcional)

## 🚀 Como Executar o Projeto

### Opção 1: Usando Docker (Recomendado)

1. **Clone o repositório:**
```bash
git clone <url-do-repositorio>
cd funcional-bank-api
```

2. **Copie o arquivo `.env.example` para `.env`:**
```bash
cp .env.example .env
```

3. **Execute o Docker Compose:**
```bash
docker-compose up -d
```

4. **Entre no container da aplicação:**
```bash
docker-compose exec app bash
```

5. **Instale as dependências:**
```bash
composer install
```

6. **Gere a chave da aplicação:**
```bash
php artisan key:generate
```

7. **Execute as migrations:**
```bash
php artisan migrate
```

8. **Execute os seeders para criar dados iniciais:**
```bash
# Executar todos os seeders
php artisan db:seed

# Ou executar um seeder específico
php artisan db:seed --class=ContaSeeder
```

9. **A API estará disponível em:** `http://localhost:8000`

### Opção 2: Instalação Local

1. **Clone o repositório e instale as dependências:**
```bash
git clone <url-do-repositorio>
cd funcional-bank-api
composer install
```

2. **Configure o arquivo `.env` com suas credenciais de banco de dados:**
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=funcional_bank
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha
```

3. **Gere a chave da aplicação:**
```bash
php artisan key:generate
```

4. **Execute as migrations:**
```bash
php artisan migrate
```

5. **Execute os seeders:**
```bash
php artisan db:seed
```

6. **Inicie o servidor:**
```bash
php artisan serve
```

7. **A API estará disponível em:** `http://localhost:8000`

## 📊 Gerenciamento de Banco de Dados

### Executar Migrations

```bash
# Executar todas as migrations pendentes
php artisan migrate

# Executar migrations em modo force (produção)
php artisan migrate --force

# Reverter última migration
php artisan migrate:rollback

# Reverter todas as migrations
php artisan migrate:reset

# Reverter e executar novamente
php artisan migrate:refresh

# Reverter, executar e rodar seeders
php artisan migrate:fresh --seed
```

### Executar Seeders

```bash
# Executar todos os seeders
php artisan db:seed

# Executar um seeder específico
php artisan db:seed --class=ContaSeeder

# Executar seeders após refresh das migrations
php artisan migrate:fresh --seed
```

### Seeders Disponíveis

- **ContaSeeder**: Cria uma conta de exemplo (número: 54321, saldo: R$ 160,00)

## 📚 Regras de Negócio

### Entidade: Conta Bancária

Uma **Conta** é a entidade central do sistema com as seguintes características:

- **Número da Conta**: Identificador único e obrigatório (tipo inteiro)
- **Saldo**: Valor monetário armazenado (tipo decimal com 2 casas decimais)
- **Saldo Inicial**: Toda conta inicia com saldo zero (R$ 0,00)

### Consulta de Saldo

**Operação**: `saldo(conta: Int!)`

**Regras**:
- A conta deve existir no sistema
- O número da conta é obrigatório
- Retorna o saldo atual da conta em formato decimal com 2 casas decimais
- Operação de leitura (não altera o estado da conta)

**Validações**:
- Se a conta não existir, retorna erro: "Conta número X não encontrada."

### Depósito

**Operação**: `depositar(conta: Int!, valor: Float!)`

**Regras**:
- A conta deve existir no sistema
- O valor do depósito deve ser maior que zero
- O valor é adicionado ao saldo atual da conta
- O saldo é atualizado imediatamente após o depósito
- Retorna a conta atualizada com o novo saldo

**Cálculo**: `Novo Saldo = Saldo Atual + Valor do Depósito`

**Validações**:
- Se a conta não existir, retorna erro: "Conta número X não encontrada."
- O valor deve ser positivo (validação feita pelo Value Object `Money`)

**Exemplo**:
- Conta com saldo R$ 100,00
- Depósito de R$ 50,00
- Novo saldo: R$ 150,00

### Saque

**Operação**: `sacar(conta: Int!, valor: Float!)`

**Regras**:
- A conta deve existir no sistema
- O valor do saque deve ser maior que zero
- **REGRA CRÍTICA**: O saldo da conta deve ser suficiente para o saque
- O valor é subtraído do saldo atual da conta
- O saldo é atualizado imediatamente após o saque
- Retorna a conta atualizada com o novo saldo

**Cálculo**: `Novo Saldo = Saldo Atual - Valor do Saque`

**Condição**: `Saldo Atual >= Valor do Saque`

**Validações**:
- Se a conta não existir, retorna erro: "Conta número X não encontrada."
- Se o saldo for insuficiente, retorna erro detalhado:
  ```
  "Saldo insuficiente. Saldo atual: R$ X,XX, Valor solicitado: R$ Y,YY"
  ```

**Exemplo de Saque Válido**:
- Conta com saldo R$ 100,00
- Saque de R$ 30,00
- Novo saldo: R$ 70,00

**Exemplo de Saque Inválido**:
- Conta com saldo R$ 100,00
- Tentativa de saque de R$ 150,00
- Erro: "Saldo insuficiente. Saldo atual: R$ 100,00, Valor solicitado: R$ 150,00"
- Saldo permanece: R$ 100,00 (inalterado)

### Regras de Integridade

1. **Consistência de Dados**: Todas as operações são atômicas (transações)
2. **Precisão Monetária**: Valores são armazenados com 2 casas decimais
3. **Imutabilidade**: O número da conta não pode ser alterado após criação
4. **Auditoria**: Timestamps de criação e atualização são mantidos automaticamente

## 🏗️ Refinamento Técnico - Orientação a Objetos

### Princípios SOLID Aplicados

#### Single Responsibility Principle (SRP)
Cada classe tem uma única responsabilidade:
- `ContaRepository`: Apenas acesso a dados
- `ContaService`: Apenas orquestração de lógica de negócio
- `DepositoStrategy`: Apenas lógica de depósito
- `SaqueStrategy`: Apenas lógica de saque
- `Money`: Apenas representação e validação de valores monetários

#### Open/Closed Principle (OCP)
Aberto para extensão, fechado para modificação:
- Novas operações bancárias podem ser adicionadas criando novas Strategies
- Não é necessário modificar código existente

#### Liskov Substitution Principle (LSP)
Subtipos devem ser substituíveis por seus tipos base:
- Qualquer implementação de `OperacaoBancariaInterface` pode substituir outra
- `DepositoStrategy` e `SaqueStrategy` são intercambiáveis

#### Interface Segregation Principle (ISP)
Interfaces específicas e focadas:
- `ContaRepositoryInterface`: Apenas métodos de acesso a dados
- `ContaServiceInterface`: Apenas métodos de serviço
- `OperacaoBancariaInterface`: Apenas métodos de operação

#### Dependency Inversion Principle (DIP)
Depender de abstrações, não de implementações:
- `ContaService` depende de `ContaRepositoryInterface`, não de `ContaRepository`
- Mutations dependem de `ContaServiceInterface`, não de `ContaService`

### Design Patterns Implementados

#### Repository Pattern
**Localização**: `app/Repositories/ContaRepository.php`

Abstrai acesso a dados, facilitando testes e permitindo trocar implementação de banco sem afetar serviços.

#### Strategy Pattern
**Localização**: `app/Strategies/OperacoesBancarias/`

Encapsula algoritmos diferentes (depósito, saque) em classes separadas, facilitando adição de novas operações.

#### Value Object Pattern
**Localização**: `app/ValueObjects/`

- **`Money`**: Representa valores monetários imutáveis com validação
- **`ContaResponse`**: DTO para respostas padronizadas

#### Dependency Injection
**Localização**: `app/Providers/AppServiceProvider.php`

Inversão de controle (IoC) através do Service Container do Laravel.

### Estrutura de Diretórios

```
app/
├── Contracts/                    # Interfaces (DIP)
│   ├── ContaRepositoryInterface.php
│   ├── ContaServiceInterface.php
│   └── OperacaoBancariaInterface.php
├── Exceptions/                   # Exceptions Customizadas
│   ├── ContaNaoEncontradaException.php
│   ├── SaldoInsuficienteException.php
│   └── ValorInvalidoException.php
├── GraphQL/                      # Camada de Apresentação
│   ├── Mutations/
│   │   ├── DepositarMutation.php
│   │   └── SacarMutation.php
│   └── Queries/
│       └── SaldoQuery.php
├── Models/                       # Modelos Eloquent
│   └── Conta.php
├── Repositories/                 # Repository Pattern
│   └── ContaRepository.php
├── Services/                     # Service Layer
│   └── ContaService.php
├── Strategies/                   # Strategy Pattern
│   └── OperacoesBancarias/
│       ├── DepositoStrategy.php
│       └── SaqueStrategy.php
└── ValueObjects/                 # Value Objects
    ├── Money.php
    └── ContaResponse.php
```

## 📚 Documentação da API

### Endpoints

- **GraphQL**: `http://localhost:8000/graphql`
- **Health Check**: `http://localhost:8000/`
- **Swagger UI**: `http://localhost:8000/swagger-ui.html`

### Swagger/OpenAPI

A documentação Swagger está disponível em:
- **URL**: `http://localhost:8000/swagger-ui.html`
- **Especificação YAML**: `swagger.yaml`
- **Especificação JSON**: `swagger.json`

A documentação inclui:
- Endpoints HTTP documentados
- Exemplos de queries e mutations GraphQL
- Schemas de requisição e resposta
- Exemplos de erros

### Exemplos de Uso GraphQL

#### 1. Consultar saldo
```graphql
query {
  saldo(conta: 54321)
}
```

**Resposta:**
```json
{
  "data": {
    "saldo": 160.0
  }
}
```

#### 2. Realizar depósito
```graphql
mutation {
  depositar(conta: 54321, valor: 50.00) {
    conta
    saldo
  }
}
```

**Resposta:**
```json
{
  "data": {
    "depositar": {
      "conta": 54321,
      "saldo": 210.0
    }
  }
}
```

#### 3. Realizar saque (valor válido)
```graphql
mutation {
  sacar(conta: 54321, valor: 30.00) {
    conta
    saldo
  }
}
```

**Resposta:**
```json
{
  "data": {
    "sacar": {
      "conta": 54321,
      "saldo": 130.0
    }
  }
}
```

#### 4. Realizar saque (saldo insuficiente)
```graphql
mutation {
  sacar(conta: 54321, valor: 30000) {
    conta
    saldo
  }
}
```

**Resposta:**
```json
{
  "errors": [
    {
      "message": "Saldo insuficiente. Saldo atual: R$ 160,00, Valor solicitado: R$ 30000,00"
    }
  ],
  "data": null
}
```

### Exemplos com cURL

#### Consulta de Saldo
```bash
curl -X POST http://localhost:8000/graphql \
  -H "Content-Type: application/json" \
  -d '{"query": "query { saldo(conta: 54321) }"}'
```

#### Realizar Depósito
```bash
curl -X POST http://localhost:8000/graphql \
  -H "Content-Type: application/json" \
  -d '{"query": "mutation { depositar(conta: 54321, valor: 50.00) { conta saldo } }"}'
```

#### Realizar Saque
```bash
curl -X POST http://localhost:8000/graphql \
  -H "Content-Type: application/json" \
  -d '{"query": "mutation { sacar(conta: 54321, valor: 30.00) { conta saldo } }"}'
```

## 🧪 Como Testar

### Executar todos os testes:
```bash
php artisan test
```

### Executar testes com cobertura:
```bash
php artisan test --coverage
```

### Executar apenas testes unitários:
```bash
php artisan test --testsuite=Unit
```

### Executar apenas testes de feature:
```bash
php artisan test --testsuite=Feature
```

## 🛠️ Tecnologias Utilizadas

- **Laravel 10.50.0**: Framework PHP
- **Lighthouse 6.0**: Biblioteca GraphQL para Laravel
- **PostgreSQL 15**: Banco de dados relacional
- **PHP 8.2**: Linguagem de programação
- **PHPUnit**: Framework de testes
- **Docker**: Containerização
- **GraphQL**: Protocolo de consulta de dados

## 📁 Estrutura do Projeto

```
funcional-bank-api/
├── app/
│   ├── Contracts/                # Interfaces
│   ├── Exceptions/               # Exceptions customizadas
│   ├── GraphQL/                  # GraphQL Layer
│   │   ├── Mutations/
│   │   └── Queries/
│   ├── Models/                   # Modelos Eloquent
│   ├── Repositories/            # Repository Pattern
│   ├── Services/                 # Service Layer
│   ├── Strategies/               # Strategy Pattern
│   └── ValueObjects/             # Value Objects
├── database/
│   ├── migrations/              # Migrations
│   └── seeders/                 # Seeders
├── graphql/
│   └── schema.graphql          # Schema GraphQL
├── public/
│   └── swagger-ui.html         # Swagger UI
├── tests/                       # Testes
│   ├── Feature/
│   └── Unit/
├── docker-compose.yml
├── Dockerfile
├── swagger.yaml                 # Documentação Swagger (YAML)
├── swagger.json                 # Documentação Swagger (JSON)
└── README.md
```

## ✅ Funcionalidades Implementadas

- ✅ Mutation `sacar`: Realiza saque de uma conta com validação de saldo
- ✅ Mutation `depositar`: Realiza depósito em uma conta
- ✅ Query `saldo`: Consulta o saldo de uma conta
- ✅ Validação de saldo insuficiente
- ✅ Tratamento de erros adequado
- ✅ Aplicação de princípios SOLID
- ✅ Implementação de Design Patterns
- ✅ Value Objects para type safety
- ✅ Repository Pattern para acesso a dados
- ✅ Strategy Pattern para operações bancárias
- ✅ Dependency Injection
- ✅ Exceptions customizadas
- ✅ Testes unitários e de integração
- ✅ Documentação Swagger/OpenAPI completa

## 🎯 Cenários de Teste

Todos os cenários foram implementados e testados:

1. ✅ Saque com valor válido (saldo diminui)
2. ✅ Saque com valor maior que o saldo (retorna erro)
3. ✅ Depósito com valor válido (saldo aumenta)
4. ✅ Consulta de saldo (retorna saldo atualizado)
5. ✅ Conta não encontrada (retorna erro)
6. ✅ Validação de valores monetários

## 🔧 Comandos Úteis

### Limpar Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### Otimizar Aplicação
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

### Verificar Rotas
```bash
php artisan route:list
```

### Tinker (Console Interativo)
```bash
php artisan tinker
```

## 📝 Observações

- O projeto não possui autenticação, conforme especificado no desafio
- Utiliza PostgreSQL como banco de dados padrão
- Todos os valores são tratados como decimais com 2 casas decimais
- Os testes cobrem tanto os modelos quanto os serviços e a API GraphQL
- Aplicação rigorosa de princípios SOLID e Design Patterns
- Uso de Value Objects para garantir type safety e validação

## 📖 Documentação Adicional

- **Swagger UI**: `http://localhost:8000/swagger-ui.html`
- **GraphQL Schema**: `graphql/schema.graphql`
- **Especificação OpenAPI**: `swagger.yaml` ou `swagger.json`

## 👤 Autor

Desenvolvido para o processo seletivo da Funcional Health.

---

**Versão**: 2.0.0  
**Laravel**: 10.50.0  
**PHP**: 8.2.29
