# Estado del checklist final

**Revisión:** 18 de diciembre de 2026
**Repositorio:** [201914821c/liga-basquet-is2](https://github.com/201914821c/liga-basquet-is2)
**Versión:** `v1.0.0` (`release/1.0.0`)
**Alcance:** cierre de integración de ramas, pruebas, documentación y empaquetado de la entrega.

## Resumen

- Rama principal: `main` (incluye `release/1.0.0`). `develop` sincronizada con `main`.
- Historias integradas: **HU-01** (ficha/estadísticas de equipo), **HU-02** (filtros de partidos por fecha y equipo), **HU-04** (ficha de jugador), **HU-06** (observaciones de partido) y **HU-07** (próximos partidos en dashboard).
- Backlog documentado en `doc/BACKLOG_Historias_Usuario.md` y actas en `doc/ACTA_DIA1_14-12-2026.md`.
- Pruebas verificadas en la versión integrada: **38 pruebas, 152 aserciones** (`php artisan test`).
- Documentación técnica y README actualizados (`README.md`, `doc/practica_liga.md`).

## Estado punto por punto

| # | Estado | Detalle |
|---|---|---|
| 1 | Hecho | Se eligió una sola implementación de HU-02 (`feature/hu-02-filtro-partidos`), integrada con sus filtros por equipo, estado y rango de fechas. |
| 2 | Hecho | Flujo GitFlow aplicado: `feature/*` -> `develop` -> `release/1.0.0` -> `main` + tag `v1.0.0`. |
| 3 | Hecho | HU-01, HU-02, HU-04, HU-06 y HU-07 integradas; `feature/dia2-backlog-docs` también incorporada. |
| 4 | Hecho | Integración revisada y probada; conflictos de `dashboard.blade.php`, `tabla-proximos-partidos.blade.php` y `PartidoTest.php` resueltos. |
| 5 | Hecho | `develop` y `main` contienen el mismo código de `release/1.0.0`; no quedan ramas de feature sin integrar en la versión liberada. |
| 6 | Hecho | `php artisan test` ejecutado sobre la versión integrada: 38 pruebas, 152 aserciones, 0 fallos. |
| 7 | Hecho | `origin/HEAD` apunta a `main`, rama principal predeterminada. |
| 8 | Hecho | Rama `release/1.0.0` creada desde `develop` e integrada en `main` y `develop`. |
| 9 | Hecho | Tag anotado `v1.0.0` sobre `main`, sincronizado con `develop`. |
| 10 | Hecho | Backlog con títulos, descripciones "Como... quiero... para...", mockups en texto y condiciones de satisfacción en `doc/BACKLOG_Historias_Usuario.md`. |
| 11 | Hecho | Historias priorizadas por valor y estimadas en 1-2 puntos. |
| 12 | Hecho | Sprint de la semana documentado en `doc/BACKLOG_Historias_Usuario.md` y actas del día 1 y 2. |
| 13 | Hecho | `git status` limpio y referencias remotas actualizadas (`git fetch --prune origin`). |
| 14 | Hecho | Entrega en ZIP con todo el proyecto, incluyendo el directorio `.git` con historial, ramas y tags. |
| 15 | Hecho | Paquete listo para carga por una sola persona del equipo al medio de entrega de la práctica. |

## Alcance no implementado (queda en backlog)

- HU-03 (MVP del partido), HU-05 (búsqueda y paginación) y HU-08 (exportar tabla de posiciones) permanecen como historias pendientes del backlog, fuera del sprint comprometido.
