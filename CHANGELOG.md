# Changelog

## [1.0.0] - 2024-12-04

### Adicionado
- API GraphQL com Laravel 10
- Mutation `sacar` para realizar saques
- Mutation `depositar` para realizar depósitos
- Query `saldo` para consultar saldo da conta
- Model `Conta` com validações de saldo
- Service `ContaService` para lógica de negócio
- Testes unitários com cobertura >= 85%
- Testes de feature para API GraphQL
- Configuração Docker (Dockerfile e docker-compose.yml)
- Documentação completa (README.md)
- Exemplos de requisições (EXAMPLES.md)
- Scripts de setup e Makefile para facilitar desenvolvimento

### Características
- Validação de saldo insuficiente
- Tratamento adequado de erros
- Uso de PostgreSQL como banco de dados
- Suporte a Docker para desenvolvimento
- Testes automatizados

