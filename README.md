# Botiga Montsià · API (Laravel 13)

API petita d'una botiga en línia feta amb **Laravel 13** i empaquetada amb **Docker**.

Aquest és el projecte de la pràctica de **pipelines CI/CD** de Desplegament d'aplicacions web.

## Posar-lo en marxa

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

## Fitxers importants

| Fitxer | Què hi ha |
|---|---|
| `app/Http/Controllers/BotigaController.php` | Les rutes de l'API |
| `app/Services/Preus.php` | Càlcul de preus amb IVA |
| `app/Services/Cataleg.php` | Catàleg de productes |
| `config/pagaments.php` | Configuració dels pagaments |
| `routes/api.php` | Definició de les rutes |
| `tests/` | Tests unitaris i de funcionalitat |
| `Dockerfile` | Com es construeix la imatge |
| `composer.json` | Dependències |

## Ordres que us faran falta al pipeline

| Ordre | Què fa |
|---|---|
| `composer install` | Instal·la les dependències |
| `./vendor/bin/pint --test` | Revisa l'estil del codi (lint) |
| `php artisan test --coverage --min=80` | Executa els tests i falla si la cobertura baixa del 80 % (cal PCOV o Xdebug) |
| `composer audit` | Busca vulnerabilitats a les dependències |
| `docker build -t botiga:<etiqueta> .` | Construeix la imatge |

## Rutes de l'API

- `GET /api/health` → estat de l'aplicació
- `GET /api/productes` → llista de productes
- `GET /api/productes/{id}` → un producte amb el preu amb IVA
- `POST /api/cistella` → total d'una cistella
- `POST /api/factura` → factura en PDF

## La pràctica

El projecte **funciona**, però **no és segur**. La vostra feina és dissenyar un pipeline que no deixi passar res insegur i aconseguir que el projecte el passi en verd. Les instruccions són a l'enunciat.
