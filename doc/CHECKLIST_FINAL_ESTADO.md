# Estado del checklist final

**Revisión:** 18 de diciembre de 2026
**Repositorio:** [201914821c/liga-basquet-is2](https://github.com/201914821c/liga-basquet-is2)
**Alcance:** revisión de ramas, Pull Requests y commits visibles. Este documento no modifica código ni reemplaza la aprobación del equipo.

## Resumen

- La rama principal predeterminada es `main` (`origin/HEAD` apunta a `origin/main`).
- `develop` está dos commits detrás de `main`; esos commits corresponden a HU-01 y su merge. La ficha de equipo está en `main`, pero todavía no en `develop`.
- El PR [#12](https://github.com/201914821c/liga-basquet-is2/pull/12) de HU-01 y el PR [#11](https://github.com/201914821c/liga-basquet-is2/pull/11) aparecen como integrados en `main`.
- El PR [#10](https://github.com/201914821c/liga-basquet-is2/pull/10) sigue abierto hacia `main`. Su título es HU-07, aunque su rama de origen se llama `feature/hu-02-filtro-partidos` y contiene commits relacionados con HU-02 y HU-07. No se debe aprobar ni redirigir a ciegas.
- Las dos ramas candidatas de HU-02 existen y no son intercambiables por nombre solamente. `feature/dia2-backlog-docs` también existe y tiene dos commits que no están integrados en `develop` ni en `main`.
- El PR #10 no muestra revisiones ni verificaciones de CI. No se pudo confirmar la regla de aprobación mínima desde la API; un administrador debe revisarla en Settings.
- El directorio de trabajo original era una copia sin `.git`. La inspección del remoto se hizo en un clon separado y limpio.

## Estado punto por punto

| # | Estado | Motivo / siguiente paso seguro |
|---|---|---|
| 1 | Pendiente | Ambas ramas HU-02 existen. Una se llama `feature/hu-02-filtro-fecha-equipo`; la otra `feature/hu-02-filtro-partidos` tiene commits tanto de HU-02 como de HU-07. Comparar y confirmar con sus autores antes de elegir o borrar una. |
| 2 | Pendiente | La lista de ramas no confirma una regla de revisión. El endpoint de protección requiere permisos que esta consulta no tenía. El administrador debe verificar que se exija al menos una aprobación. |
| 3 | Parcial | HU-01 ya tiene el PR #12 integrado en `main`, no en `develop`. El PR #10 está abierto hacia `main`, no `develop`, y necesita revisión. HU-04 y HU-06 no tienen PR visible. La rama `feature/dia2-backlog-docs` sigue sin integrar; sus dos commits no están en `develop` ni `main`. |
| 4 | Pendiente | El PR #10 no muestra revisiones. Hace falta que una persona distinta de quien lo creó revise el cambio y dé su aprobación antes de considerar un merge. |
| 5 | Pendiente | No integrar ni borrar ramas mientras el destino y el contenido de cada PR no estén revisados. El PR #10 sigue abierto; HU-01 ya se integró en `main`. |
| 6 | Pendiente | `develop` aún no contiene HU-01 y no se ejecutaron pruebas en esta revisión. Después de acordar e integrar las ramas correctas, actualizar `develop` y ejecutar `php artisan test`. Las 30 pruebas/109 aserciones se toman del checklist, no son un resultado verificado aquí. |
| 7 | Hecho | `origin/HEAD` apunta a `main`, que es la rama principal predeterminada del clon remoto. |
| 8 | Pendiente | No aparece una rama `release/*`. Crear una desde `develop` actualizado, cuando la integración y las pruebas estén aprobadas. |
| 9 | Pendiente | No se encontró un tag en el clon y no se verificó un Release publicado. Cerrar el Release solo después de acordar su contenido; sincronizarlo de vuelta a `develop`. |
| 10 | Sin verificar | No se tuvo acceso al tablero/Trello para revisar títulos, descripciones, mockups y criterios de aceptación. |
| 11 | Parcial / sin verificar | El backlog documenta prioridades y estimaciones de 1–2 puntos, pero no se verificó el orden de las tarjetas en el tablero. |
| 12 | Sin verificar | No se tuvo acceso al tablero para mover tarjetas a `Done`. |
| 13 | Parcial | Se clonó el remoto y el `main` inicial estaba limpio. La comprobación final de `git fetch --all` y `git status` debe repetirse después de terminar y publicar los cambios aprobados. |
| 14 | Pendiente | Aún no se generó el ZIP. Debe incluir `.git` si la entrega exige conservar historial y ramas. |
| 15 | Pendiente | La carga depende del medio de entrega de la práctica y debe realizarla una sola persona del equipo. |

## Por qué se recomienda este orden

1. **Aclarar las ramas y destinos antes de mezclar.** Evita integrar dos versiones incompatibles o enviar una historia al branch equivocado. El nombre de la rama del PR #10 no coincide con su título, así que requiere confirmación humana.
2. **Revisar antes del merge.** Una aprobación independiente ayuda a detectar conflictos funcionales y asegura que la integración no sobrescriba el trabajo de otra persona.
3. **Sincronizar `develop` y probar después.** El estado actual muestra HU-01 en `main`, pero no en `develop`; probar una rama distinta no valida la versión que se pretende liberar.
4. **Crear el Release al final.** El tag debe apuntar a una versión integrada y probada, para que el artefacto publicado sea reproducible.
5. **Cerrar tablero y empaquetado al terminar.** Así el tablero refleja el estado real y el ZIP corresponde al commit final, no a una copia intermedia.

## Límite de esta actualización

Este avance es solo documentación. No se modificaron controladores, vistas, rutas, pruebas, dependencias ni ramas de compañeros; tampoco se aprobó, fusionó o eliminó ningún PR o branch. Los estados de tablero y la regla de protección requieren confirmación del equipo.
