# Backlog inicial â€“ PrÃ¡ctica Final IS2 (Liga de BÃ¡squetbol)

> Base: `E:\C# trabajos\Software 2\liga` (Laravel 12). DÃ­a 1 (14/12/2026).
> Usar estas historias como issues en GitHub. Ajustar responsable, mockup y criterios antes de pasar a "In progress".

## ConvenciÃ³n
- **Ramas**: `main` (estable), `develop` (integraciÃ³n), `feature/<id>-<nombre>` (por historia), `release/<version>`.
- **Tablero**: To do -> In progress (asignar responsable) -> In pull request (>=1 aprobaciÃ³n) -> Done.
- **EstimaciÃ³n**: 1-2 puntos (si es mayor, dividir).

---

## HU-01 â€“ Ficha/estadÃ­sticas de un equipo
- **TÃ­tulo**: HU-01 Ficha y estadÃ­sticas por equipo
- **DescripciÃ³n**: Como administrador quiero ver el historial/estadÃ­sticas de un equipo (PJ, PG, PP, PF, PC y diferencia) para analizar su rendimiento.
- **Valor/Prioridad**: Alta | **EstimaciÃ³n**: 2 pts
- **Mockup/boceto**: (adjuntar imagen en el issue) Vista detalle del equipo con tarjeta de datos + tabla/resumen de estadÃ­sticas.
- **Condiciones de satisfacciÃ³n**:
  - [ ] Existe una ruta/vista de detalle de equipo accesible desde el listado.
  - [ ] Muestra PJ, PG, PP, PF, PC y diferencia calculados desde partidos finalizados.
  - [ ] No rompe el CRUD existente de equipos.
  - [ ] Incluye prueba automatizada o verificaciÃ³n manual documentada.
- **Responsable**: (asignar al pasar a In progress)

## HU-02 â€“ Filtro de partidos por fecha y equipo
- **TÃ­tulo**: HU-02 Filtrar partidos por fecha y equipo
- **DescripciÃ³n**: Como usuario quiero filtrar partidos por fecha y por equipo para encontrar juegos especÃ­ficos rÃ¡pidamente.
- **Valor/Prioridad**: Alta | **EstimaciÃ³n**: 1 pt
- **Mockup/boceto**: (adjuntar imagen) Formulario de filtros (fecha desde/hasta y equipo) sobre el listado de partidos.
- **Condiciones de satisfacciÃ³n**:
  - [ ] El listado de partidos permite filtrar por rango de fecha y/o equipo.
  - [ ] Solo se muestran los partidos que coinciden con el filtro.
  - [ ] Los filtros se pueden limpiar.
  - [ ] Funciona para los roles que pueden ver partidos.

## HU-03 â€“ MVP de un partido finalizado
- **TÃ­tulo**: HU-03 Registrar MVP del partido
- **DescripciÃ³n**: Como administrador quiero registrar el MVP (jugador destacado) de un partido finalizado para llevar un registro de figuras.
- **Valor/Prioridad**: Media | **EstimaciÃ³n**: 2 pts
- **Mockup/boceto**: (adjuntar imagen) Selector de jugador (solo de equipos del partido) en la pantalla de resultado/detalle.
- **Condiciones de satisfacciÃ³n**:
  - [ ] En un partido finalizado se puede seleccionar un jugador de los equipos participantes como MVP.
  - [ ] El MVP se guarda en BD (migraciÃ³n nueva) y se muestra en el detalle/listado.
  - [ ] No permite seleccionar un jugador que no pertenezca al partido.

## HU-04 â€“ Ficha/detalle de jugador
- **TÃ­tulo**: HU-04 Ficha de jugador
- **DescripciÃ³n**: Como usuario quiero ver la ficha de un jugador (datos y equipo) para conocer su perfil.
- **Valor/Prioridad**: Media | **EstimaciÃ³n**: 1 pt
- **Mockup/boceto**: (adjuntar imagen) Vista detalle con nombre, dorsal, posiciÃ³n, edad, altura y equipo.
- **Condiciones de satisfacciÃ³n**:
  - [ ] Existe vista de detalle del jugador accesible desde el listado.
  - [ ] Muestra los datos del jugador y su equipo.
  - [ ] Respeta permisos actuales.

## HU-05 â€“ BÃºsqueda y paginaciÃ³n en listados
- **TÃ­tulo**: HU-05 BÃºsqueda y paginaciÃ³n en equipos/jugadores
- **DescripciÃ³n**: Como administrador quiero buscar y paginar equipos y jugadores para manejar listas grandes.
- **Valor/Prioridad**: Media | **EstimaciÃ³n**: 1 pt
- **Mockup/boceto**: (adjuntar imagen) Campo de bÃºsqueda y controles de paginaciÃ³n en listados.
- **Condiciones de satisfacciÃ³n**:
  - [ ] Los listados de equipos y jugadores tienen buscador por nombre.
  - [ ] La paginaciÃ³n funciona y conserva el filtro.
  - [ ] No rompe crear/editar/eliminar.

## HU-06 â€“ Observaciones/incidencias del partido
- **TÃ­tulo**: HU-06 Observaciones del partido
- **DescripciÃ³n**: Como Ã¡rbitro/administrador quiero registrar observaciones o incidencias de un partido para documentar lo ocurrido.
- **Valor/Prioridad**: Media | **EstimaciÃ³n**: 2 pts
- **Mockup/boceto**: (adjuntar imagen) Campo de texto de observaciones en formulario de partido/resultado.
- **Condiciones de satisfacciÃ³n**:
  - [ ] El partido tiene campo `observaciones` (migraciÃ³n) editable por roles autorizados.
  - [ ] Se guarda y se visualiza en el detalle/listado.
  - [ ] ValidaciÃ³n de longitud mÃ¡xima.

## HU-07 â€“ PrÃ³ximos partidos en dashboard
- **TÃ­tulo**: HU-07 PrÃ³ximos partidos (fixture) en dashboard
- **DescripciÃ³n**: Como usuario quiero ver los prÃ³ximos partidos programados en el dashboard para saber quÃ© juegos vienen.
- **Valor/Prioridad**: Alta | **EstimaciÃ³n**: 1 pt
- **Mockup/boceto**: (adjuntar imagen) SecciÃ³n "PrÃ³ximos partidos" en el dashboard.
- **Condiciones de satisfacciÃ³n**:
  - [ ] El dashboard muestra partidos con estado programado, ordenados por fecha/hora ascendente.
  - [ ] Muestra equipos, fecha, hora y lugar.
  - [ ] Si no hay prÃ³ximos partidos, muestra mensaje vacÃ­o.

## HU-08 â€“ Exportar tabla de posiciones
- **TÃ­tulo**: HU-08 Exportar tabla de posiciones (CSV/PDF)
- **DescripciÃ³n**: Como administrador quiero exportar la tabla de posiciones para compartirla.
- **Valor/Prioridad**: Baja | **EstimaciÃ³n**: 2 pts
- **Mockup/boceto**: (adjuntar imagen) BotÃ³n "Exportar CSV/PDF" en la vista de posiciones.
- **Condiciones de satisfacciÃ³n**:
  - [ ] Existe acciÃ³n de exportaciÃ³n accesible para rol autorizado.
  - [ ] El archivo descargado contiene los datos actuales de la tabla.
  - [ ] El formato es legible (CSV o PDF).

---

## Sugerencia de reparto (3 personas)
- Persona A: HU-07 (dÃ­a 2) + revisiÃ³n de PRs
- Persona B: HU-02 (dÃ­a 2/3) + revisiÃ³n de PRs
- Persona C: HU-01 o HU-04 (dÃ­a 3) + revisiÃ³n de PRs
(Ajustar segÃºn acuerdo del equipo; cada uno debe tener commits y revisiones propias.)

## Sprint semana (plan)
- Dia 1 (Lun): organizacion, repo/ramas, backlog, entorno. (base lista)
- Dia 2 (Mar): HU-07 + HU-02 implementadas en ramas con tests y push. PRs pendientes en GitHub.
- Dia 3 (Mie): HU-01 (ficha/estadisticas de equipo) + HU-04 (ficha jugador) en paralelo.
- Dia 4 (Jue): HU-06 u HU-03 (segun capacidad) + hardening/docs.
- Dia 5 (Vie): release, verificacion, ZIP con .git.

## Mockup/boceto (texto) - HU-07
Dashboard > tarjeta "Proximos partidos": tabla Fecha/Hora | Local | vs | Visitante | Lugar. Orden ascendente. Si vacio: "No hay partidos programados proximos."

## Mockup/boceto (texto) - HU-02
Partidos > formulario filtros: [Equipo v] [Desde date] [Hasta date] [Estado v] (Filtrar) (Limpiar). Debajo tabla de partidos filtrada.