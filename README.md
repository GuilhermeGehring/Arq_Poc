# Arq Poc

Aplicacao base construída com Laravel 11, PHP 8.4 (via Sail) e um stack preparado para desenvolvimento profissional desde o primeiro dia.

## Requisitos
- Docker Desktop ou engine recente com suporte a Docker Compose
- Make (opcional, somente se desejar criar atalhos locais)

## Primeiro uso
1. Duplique `.env.example` para `.env` e ajuste credenciais conforme necessario.
2. Construa os containers e instale dependencias:
   ```bash
   ./vendor/bin/sail up -d
   ./vendor/bin/sail composer install
   ./vendor/bin/sail npm install
   ```
3. Gere a chave da aplicacao e rode as migracoes:
   ```bash
   ./vendor/bin/sail php artisan key:generate
   ./vendor/bin/sail php artisan migrate
   ```
4. Rode a suite de testes para validar o setup:
   ```bash
   ./vendor/bin/sail php artisan test
   ```

## Servicos disponiveis
- **App**: http://localhost
- **MySQL 8**: porta 3306 (`sail` / `password`)
- **Redis**: porta 6379

## Estrutura principal
```
app/
  DTOs/
  Enums/
  Events/
  Exceptions/
  Http/
    Controllers/Api/V1/
    Requests/
    Resources/
  Jobs/
  Listeners/
  Repositories/
    Contracts/
    Eloquent/
  Services/
config/
  api.php        # Versoes e limites da API
  cors.php       # Politica de CORS
  sanctum.php    # Configuracao de autenticacao
routes/
  api.php        # Rotas versionadas em /api/v1
```

## Tooling
- **Laravel Sail** como ambiente padrao (`./vendor/bin/sail <comando>`)
- **Laravel Sanctum** para autenticacao via SPA ou tokens
- **Laravel Pint** com preset PSR-12 (`composer lint`)
- **PHPStan** nivel 6 (`composer analyze`)
- **PHPUnit** para testes (`composer test` ou `./vendor/bin/sail php artisan test`)

## API
- `GET /api/v1/health` retorna status de saúde e versao ativa.
- Versao atual: `v1`. Middleware `api.version` garante que apenas versoes suportadas respondam.
- Rate limiting: 60 requisicoes por minuto por IP/usuario (configuravel em `config/api.php`).
- CORS habilitado para origens locais definidas em `CORS_ALLOWED_ORIGINS`.

## Proximos passos
- Criar endpoints reais dentro de `App\Http\Controllers\Api\V1`.
- Implementar casos de uso no diretorio `app/Services` e persistencia em `app/Repositories`.
- Configurar pipeline CI/CD para validar lint (`composer lint`), analise (`composer analyze`) e testes.
