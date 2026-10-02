# Currencing

Currencing is a standalone Symfony-oriented shared business capability for currency and money metadata.

It owns:

- ISO 4217 currency codes
- supported currency validation
- minor units / precision
- display metadata
- formatting
- decimal-to-minor-unit normalization
- normalized money amount DTOs
- UI-safe selector/metadata view DTOs
- template-safe formatted money displays
- Doctrine-backed currency catalog
- neighbor-component monetary input resolution

It intentionally does not own FX conversion. Exchange rates and historical conversion belong to a separate Exchanging component that can depend on Currencing.

## Symfony-oriented naming convention

- Entity: `src/Entity/Currency/*`
- Repository: `src/Repository/*`
- DTO: `src/DTO/*`
- Value Object: `src/ValueObject/*`
- Service: `src/Service/*`
- ServiceInterface: `src/ServiceInterface/*`
- Doctrine table prefix: `currency_*`
- Canonical table: `currency_currency`

## Main contracts

- `App\Currencing\ServiceInterface\CurrencyMetadataProviderInterface`
- `App\Currencing\ServiceInterface\CurrencyCodeValidatorInterface`
- `App\Currencing\ServiceInterface\CurrencyPrecisionResolverInterface`
- `App\Currencing\ServiceInterface\CurrencyAmountNormalizerInterface`
- `App\Currencing\ServiceInterface\CurrencyNormalizerInterface`
- `App\Currencing\ServiceInterface\CurrencyFormatterInterface`
- `App\Currencing\ServiceInterface\CurrencyDisplayFormatterInterface`
- `App\Currencing\ServiceInterface\CurrencyChoiceProviderInterface`
- `App\Currencing\ServiceInterface\CurrencyMetadataViewProviderInterface`
- `App\Currencing\ServiceInterface\CurrencySelectorViewProviderInterface`
- `App\Currencing\ServiceInterface\CurrencyAmountInputResolverInterface`

## Main model

- `App\Currencing\Entity\Currency\CurrencyEntity`
- `App\Currencing\ValueObject\CurrencyCode`
- `App\Currencing\DTO\CurrencyAmountDTO`
- `App\Currencing\DTO\CurrencyDisplayDTO`
- `App\Currencing\DTO\CurrencyChoiceDTO`
- `App\Currencing\DTO\CurrencyMetadataViewDTO`
- `App\Currencing\DTO\CurrencySelectorViewDTO`
- `App\Currencing\DTO\CurrencyAmountInputDTO`
- `App\Currencing\DTO\CurrencyAmountResolutionDTO`

## Boundary

Currencing validates and normalizes money values. Exchanging should own rates, live conversion, historical quotes, and provider synchronization.


## Neighbor integration flow

Use `CurrencyAmountInputResolverInterface` when Ordering, Paying, Taxating,
Shipping, Subscription, Discounting, Coupon, or Promotion needs to hand raw
monetary input to Currencing and receive a canonical minor-unit amount plus a
UI-safe display DTO.


## M7 Monetary policy layer

Currencing now includes a Symfony-first monetary policy layer for selecting rounding behavior without moving FX/rate conversion into this component.

Canonical boundaries:

- `CurrencyRoundingPolicyResolverInterface` resolves named/context policies.
- `CurrencyAmountInputDTO` may specify a policy name or a business context.
- `CurrencyAmountInputResolverInterface` returns `CurrencyAmountResolutionDTO` with the selected policy.
- Default canonical behavior remains strict/reject.

Named policy examples:

- `canonical.reject`
- `ordering.reject`
- `paying.reject`
- `taxating.reject`
- `formatting.half_up`
- `discounting.half_up`

FX rates and currency conversion remain outside Currencing and belong to Exchanging.


## M8 API/read endpoints

Currencing now exposes small Symfony read/normalization endpoints:

```text
GET  /currencing/currencies
GET  /currencing/currencies/{code}
GET  /currencing/currency/selector
POST /currencing/money/normalize
```

These endpoints are DTO/VO-backed and do not leak Doctrine entities to UI/API consumers. FX/rate conversion remains outside Currencing.
## M9 admin/demo surface

Currencing includes a lightweight verification surface:

```text
GET /currencing/demo
GET /currencing/admin/preview/currencies
```

These routes are intentionally read/demo oriented. They prove currency selector output,
currency metadata views, money normalization, and display formatting without creating a
heavy admin module or leaking Doctrine entities into presentation code.
## M10 Exchanging boundary handshake

Currencing now exposes an explicit conversion boundary:

```text
GET /currencing/conversion/boundary
```

Currencing may validate conversion intent shape, but it does not fetch rates or calculate
FX quotes. Exchanging owns rate sourcing, historical rates, conversion quotes, and converted
amount calculation. Dependency direction is fixed: Exchanging may depend on Currencing;
Currencing must not depend on Exchanging.
## M11 release/readiness manifests

Currencing now includes machine-readable and human-readable delivery metadata:

```text
manifest.yaml
AGENTS.md
docs/currencing/install.md
docs/currencing/inventory.md
docs/currencing/readiness.md
delivery/release/README.md
```

These files make the component easier to inspect, hand off, import, and validate without
depending on chat history.
## M12 structural gates

Currencing now includes a framework-free structural gate:

```bash
php tools/currencing-structure-check.php
```

The gate checks namespace canon, required type layers, forbidden legacy directories,
canonical Doctrine table naming, migration table prefixing, and absence of FX provider
logic inside Currencing.
## M13 runtime/container hardening

Currencing now includes a framework-free runtime smoke gate:

```bash
php tools/currencing-runtime-smoke-check.php
```

Use it together with the structural gate before Symfony container proof:

```bash
php tools/currencing-structure-check.php
php tools/currencing-runtime-smoke-check.php
composer dump-autoload
php bin/console cache:clear
```


## M14 service/autowiring and Doctrine readiness

Currencing now includes explicit Symfony config:

```text
config/services/currency_services.yaml
config/packages/currency_doctrine.yaml
```

And a new framework-free smoke gate:

```bash
php tools/currencing-autoload-smoke-check.php
```


## M15 API contract readiness

Currencing now includes API contract artifacts:

```text
config/openapi/currency_openapi.yaml
docs/api/currencing.http
docs/api/currencing-endpoints.md
delivery/release/currencing-endpoints.json
```

Run:

```bash
php tools/currencing-api-contract-check.php
```


## M16 release-candidate closure

Currencing now includes RC closure metadata:

```text
delivery/release/currencing-rc-readiness.json
docs/currencing/release-candidate-checklist.md
docs/currencing/command-matrix.md
```

Run:

```bash
php tools/currencing-release-candidate-check.php
```

## M17 Runtime RC Proof Foundation

Currencing now includes a minimal default-Symfony runtime foundation for local RC proof: `composer.json`, `src/Kernel.php`, `bin/console`, explicit route/service imports, Doctrine configuration, and entity-first Doctrine schema generation. Run `php tools/currencing-standalone-runtime-foundation-check.php` before the Symfony container proof commands.


## M18 Service alias closure gate

Currencing now includes a framework-free service alias closure gate:

```bash
php tools/currencing-service-alias-closure-check.php
```

It scans constructor-injected `App\Currencing\ServiceInterface\*Interface` contracts and verifies explicit aliases in `config/services/currency_services.yaml` before local Symfony container proof.

## M19 Console Runtime Proof Gate

Currencing now includes a static console-runtime proof gate:

```bash
php tools/currencing-console-runtime-proof-check.php
```

It verifies Composer runtime requirements, `bin/console`, `public/index.php`, Kernel, route imports, service imports, Doctrine mapping, Twig namespace, templates, and `.env` markers before vendor-backed Symfony boot.

## M20 LazyGhost VarExporter runtime fix

M20 closes the first real local runtime blocker found during `cache:clear`:

```text
Symfony LazyGhost is not available.
```

`composer.json` now requires `symfony/var-exporter` and the console/runtime gates verify the dependency before the Symfony container boot proof.



## M21 database runtime proof

After M20, the Symfony runtime proof reaches Doctrine database validation. If PostgreSQL rejects the placeholder `app/app` credentials, copy `.env.local.example` to `.env.local` and configure a valid local PostgreSQL DSN. See `docs/currencing/local-postgresql-proof.md`.

```powershell
php tools/currencing-database-runtime-proof-check.php
php bin/console doctrine:database:create --if-not-exists
php bin/console doctrine:schema:create
php bin/console doctrine:schema:validate
```

## M22 template bridge output contract

Currencing exposes an outbound templates/UI composition contract for Bridge/Interfacing-style
integration:

```text
App\Currencing\ServiceInterface\CurrencyTemplateContextProviderInterface
```

The contract returns `App\Currencing\DTO\CurrencyTemplateContextDTO`, a DTO-derived output model
containing selector data, currency metadata views, route names, and capabilities. It does not
return Doctrine entities, Twig markup, Symfony FormView objects, or Bridge-specific classes.

HTTP read surface:

```text
GET /currencing/template/context
route: currencing_template_context
```

Gate:

```bash
php tools/currencing-template-bridge-contract-check.php
```

