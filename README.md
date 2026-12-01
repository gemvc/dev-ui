# gemvc/dev-ui

Development UI, Assistant, and Monitoring surfaces for the [GEMVC](https://gemvc.de) framework.

> **WARNING**
>
> This is an **internal GEMVC ecosystem package**. Install it **only as a dev dependency** alongside `gemvc/library`.
>
> **Do not** install in production (`composer install --no-dev` should omit this package).

## Installation

```bash
composer require --dev gemvc/dev-ui
```

## Included Surfaces

| Namespace | Directory | Purpose |
|---|---|---|
| `Gemvc\Core\Developer\` | `src/Developer/` | Developer SPA shell, database/table inspection UI (`DeveloperController`, `DeveloperModel`, `DeveloperTable`) |
| `Gemvc\Core\Assistant\` | `src/Assistant/` | Project assistant endpoints (`GemvcAssistantController`, `GemvcAssistantModel`) |
| `Gemvc\Core\Monitoring\` | `src/Monitoring/` | Dev RAM/CPU/network/DB pool monitoring (`GemvcMonitoringController`, `GemvcMonitoringModel`) |
| — | `resources/system_pages/` | SPA HTML/PHP templates, JS, and SVG assets |
| — | `templates/api/` | Optional `app/api/` endpoint templates (`GemvcAssistant.php`, `GemvcMonitoring.php`) |

## Pairing with `gemvc/library`

```
gemvc/library  →  suggests gemvc/dev-ui (not required in production)
gemvc/dev-ui   →  does NOT hard-require gemvc/library (no circular Composer dependency)
```

Namespaces are unchanged from `gemvc/library`, so existing dev apps keep working immediately after `composer require --dev gemvc/dev-ui`.
