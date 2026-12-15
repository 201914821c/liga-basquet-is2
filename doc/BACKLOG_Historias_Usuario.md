# Backlog inicial – Práctica Final IS2 (Liga de Básquetbol)

> Base: `E:\C# trabajos\Software 2\liga` (Laravel 12). Día 1 (14/12/2026).
> Usar estas historias como issues en GitHub. Ajustar responsable, mockup y criterios antes de pasar a "In progress".

## Convención
- **Ramas**: `main` (estable), `develop` (integración), `feature/<id>-<nombre>` (por historia), `release/<version>`.
- **Tablero**: To do -> In progress (asignar responsable) -> In pull request (>=1 aprobación) -> Done.
- **Estimación**: 1-2 puntos (si es mayor, dividir).

---

## HU-01 – Ficha/estadísticas de un equipo
- **Título**: HU-01 Ficha y estadísticas por equipo
- **Descripción**: Como administrador quiero ver el historial/estadísticas de un equipo (PJ, PG, PP, PF, PC y diferencia) para analizar su rendimiento.
- **Valor/Prioridad**: Alta | **Estimación**: 2 pts
- **Mockup/boceto**: (adjuntar imagen en el issue) Vista detalle del equipo con tarjeta de datos + tabla/resumen de estadísticas.
- **Condiciones de satisfacción**:
  - [ ] Existe una ruta/vista de detalle de equipo accesible desde el listado.
  - [ ] Muestra PJ, PG, PP, PF, PC y diferencia calculados desde partidos finalizados.
  - [ ] No rompe el CRUD existente de equipos.
  - [ ] Incluye prueba automatizada o verificación manual documentada.
- **Responsable**: (asignar al pasar a In progress)

## HU-02 – Filtro de partidos por fecha y equipo
- **Título**: HU-02 Filtrar partidos por fecha y equipo
- **Descripción**: Como usuario quiero filtrar partidos por fecha y por equipo para encontrar juegos específicos rápidamente.
- **Valor/Prioridad**: Alta | **Estimación**: 1 pt
- **Mockup/boceto**: (adjuntar imagen) Formulario de filtros (fecha desde/hasta y equipo) sobre el listado de partidos.
- **Condiciones de satisfacción**:
  - [ ] El listado de partidos permite filtrar por rango de fecha y/o equipo.
  - [ ] Solo se muestran los partidos que coinciden con el filtro.
  - [ ] Los filtros se pueden limpiar.
  - [ ] Funciona para los roles que pueden ver partidos.

## HU-03 – MVP de un partido finalizado
- **Título**: HU-03 Registrar MVP del partido
- **Descripción**: Como administrador quiero registrar el MVP (jugador destacado) de un partido finalizado para llevar un registro de figuras.
- **Valor/Prioridad**: Media | **Estimación**: 2 pts
- **Mockup/boceto**: (adjuntar imagen) Selector de jugador (solo de equipos del partido) en la pantalla de resultado/detalle.
- **Condiciones de satisfacción**:
  - [ ] En un partido finalizado se puede seleccionar un jugador de los equipos participantes como MVP.
  - [ ] El MVP se guarda en BD (migración nueva) y se muestra en el detalle/listado.
  - [ ] No permite seleccionar un jugador que no pertenezca al partido.

## HU-04 – Ficha/detalle de jugador
- **Título**: HU-04 Ficha de jugador
- **Descripción**: Como usuario quiero ver la ficha de un jugador (datos y equipo) para conocer su perfil.
- **Valor/Prioridad**: Media | **Estimación**: 1 pt
- **Mockup/boceto**: (adjuntar imagen) Vista detalle con nombre, dorsal, posición, edad, altura y equipo.
- **Condiciones de satisfacción**:
  - [ ] Existe vista de detalle del jugador accesible desde el listado.
  - [ ] Muestra los datos del jugador y su equipo.
  - [ ] Respeta permisos actuales.

## HU-05 – Búsqueda y paginación en listados
- **Título**: HU-05 Búsqueda y paginación en equipos/jugadores
- **Descripción**: Como administrador quiero buscar y paginar equipos y jugadores para manejar listas grandes.
- **Valor/Prioridad**: Media | **Estimación**: 1 pt
- **Mockup/boceto**: (adjuntar imagen) Campo de búsqueda y controles de paginación en listados.
- **Condiciones de satisfacción**:
  - [ ] Los listados de equipos y jugadores tienen buscador por nombre.
  - [ ] La paginación funciona y conserva el filtro.
  - [ ] No rompe crear/editar/eliminar.

## HU-06 – Observaciones/incidencias del partido
- **Título**: HU-06 Observaciones del partido
- **Descripción**: Como árbitro/administrador quiero registrar observaciones o incidencias de un partido para documentar lo ocurrido.
- **Valor/Prioridad**: Media | **Estimación**: 2 pts
- **Mockup/boceto**: (adjuntar imagen) Campo de texto de observaciones en formulario de partido/resultado.
- **Condiciones de satisfacción**:
  - [ ] El partido tiene campo `observaciones` (migración) editable por roles autorizados.
  - [ ] Se guarda y se visualiza en el detalle/listado.
  - [ ] Validación de longitud máxima.

## HU-07 – Próximos partidos en dashboard
- **Título**: HU-07 Próximos partidos (fixture) en dashboard
- **Descripción**: Como usuario quiero ver los próximos partidos programados en el dashboard para saber qué juegos vienen.
- **Valor/Prioridad**: Alta | **Estimación**: 1 pt
- **Mockup/boceto**: (adjuntar imagen) Sección "Próximos partidos" en el dashboard.
- **Condiciones de satisfacción**:
  - [ ] El dashboard muestra partidos con estado programado, ordenados por fecha/hora ascendente.
  - [ ] Muestra equipos, fecha, hora y lugar.
  - [ ] Si no hay próximos partidos, muestra mensaje vacío.

## HU-08 – Exportar tabla de posiciones
- **Título**: HU-08 Exportar tabla de posiciones (CSV/PDF)
- **Descripción**: Como administrador quiero exportar la tabla de posiciones para compartirla.
- **Valor/Prioridad**: Baja | **Estimación**: 2 pts
- **Mockup/boceto**: (adjuntar imagen) Botón "Exportar CSV/PDF" en la vista de posiciones.
- **Condiciones de satisfacción**:
  - [ ] Existe acción de exportación accesible para rol autorizado.
  - [ ] El archivo descargado contiene los datos actuales de la tabla.
  - [ ] El formato es legible (CSV o PDF).

---

## Sugerencia de reparto (3 personas)
- Persona A: HU-07 (día 2) + revisión de PRs
- Persona B: HU-02 (día 2/3) + revisión de PRs
- Persona C: HU-01 o HU-04 (día 3) + revisión de PRs
(Ajustar según acuerdo del equipo; cada uno debe tener commits y revisiones propias.)
