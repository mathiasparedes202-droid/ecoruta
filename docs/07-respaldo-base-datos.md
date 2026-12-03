# Respaldo de la base de datos

EcoRuta usa MySQL/MariaDB (`ecoruta_db`). El respaldo diario se resuelve con
`tools/backup_ecoruta.ps1`, que genera un volcado completo con `mysqldump`, lo
comprime en ZIP, aplica retención y deja un log de cada ejecución.

## Qué respalda

- Estructura y datos de `ecoruta_db` (pedidos, usuarios, comercios, facturas,
  timbrados, historial, auditoría, etc.).
- Rutinas y triggers (`--routines --triggers`).
- Volcado consistente sin bloquear la operación (`--single-transaction`).

Las credenciales se leen de `backend/.env` (`DB_HOST`, `DB_PORT`, `DB_NAME`,
`DB_USER`, `DB_PASSWORD`). El script crea un archivo temporal de credenciales y
lo elimina al terminar, para no exponer la contraseña en la línea de comandos.

## Ejecución manual

```bat
cd C:\xampp\htdocs\ecoruta
tools\backup_ecoruta.bat
```

Opciones útiles:

```bat
tools\backup_ecoruta.bat -KeepDays 60 -OutputDir D:\respaldos\ecoruta
tools\backup_ecoruta.bat -Mysqldump "C:\xampp\mysql\bin\mysqldump.exe"
```

Salida por defecto: `backups\ecoruta_db_AAAAMMDD_HHMMSS.zip` y
`backups\backup.log`. La carpeta `backups/` está ignorada por Git.

## Programación diaria (Task Scheduler)

1. Abrir **Programador de tareas** → **Crear tarea básica**.
2. Nombre: `EcoRuta - Respaldo diario`.
3. Desencadenador: **Diariamente**, hora fuera de atención (ej. 02:00).
4. Acción: **Iniciar un programa**.
   - Programa: `powershell.exe`
   - Argumentos:
     ```
     -NoProfile -ExecutionPolicy Bypass -File "C:\xampp\htdocs\ecoruta\tools\backup_ecoruta.ps1"
     ```
   - Iniciar en: `C:\xampp\htdocs\ecoruta`
5. En **Condiciones**, desmarcar “Iniciar solo si el equipo está conectado a la
   red eléctrica” si es una PC de escritorio.
6. En **Configuración**, marcar “Si la tarea falla, reiniciarla cada: 10 minutos”
   y “Detener la tarea si se ejecuta durante más de: 1 hora”.

Comando equivalente desde una consola elevada:

```bat
schtasks /Create /TN "EcoRuta - Respaldo diario" /SC DAILY /ST 02:00 ^
  /TR "powershell.exe -NoProfile -ExecutionPolicy Bypass -File C:\xampp\htdocs\ecoruta\tools\backup_ecoruta.ps1" ^
  /RL HIGHEST /F
```

## Retención

- Valor por defecto: **30 días** (`-KeepDays 30`).
- Se eliminan solo los ZIP que coinciden con `ecoruta_db_*` y superan la
  antigüedad configurada. El log se conserva.
- Recomendación: copiar el ZIP diario a un disco externo o almacenamiento en
  la nube (OneDrive/Drive) porque un respaldo en el mismo equipo no protege
  contra robo, incendio o ransomware.

## Restauración

```powershell
Expand-Archive backups\ecoruta_db_AAAAMMDD_HHMMSS.zip -DestinationPath C:\temp\restore
& "C:\xampp\mysql\bin\mysql.exe" -u root -p ecoruta_db < C:\temp\restore\ecoruta_db_AAAAMMDD_HHMMSS.sql
```

Antes de restaurar en producción:

1. Detener el backend y el frontend.
2. Hacer un respaldo del estado actual (aunque esté dañado).
3. Restaurar en una base de prueba (`ecoruta_db_restore`) y validar login,
   pedidos y facturas.
4. Recién entonces restaurar sobre `ecoruta_db`.

## Verificación

```powershell
# Ver el último log
Get-Content backups\backup.log -Tail 30

# Ver los respaldos disponibles
Get-ChildItem backups\ecoruta_db_*.zip | Sort-Object LastWriteTime -Descending
```

Si el log muestra `ERROR`, revisar que `mysqldump.exe` exista, que MySQL esté
iniciado y que las credenciales de `backend/.env` sean correctas.
