# Changelog

## [0.1.0] - 2025-11-04
### Added
- Projeto inicial Laravel 11 com Sail, MySQL 8, Redis e Sanctum.
- Configuracao de ambiente (.env) com locale pt_BR e timezone America/Sao_Paulo.
- Estrutura base de diretorios (DTOs, Services, Repositories, etc.).
- API versionada com middleware `api.version` e endpoint de saude v1.
- Politicas de seguranca: CORS, rate limiting, regras de senha fortes e guard Sanctum.
- Ferramentas de qualidade: Laravel Pint (PSR-12), PHPStan nivel 6 e pipeline de testes.
