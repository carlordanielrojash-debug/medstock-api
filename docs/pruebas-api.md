# Pruebas rápidas con PowerShell (`Invoke-RestMethod`)

Con el servidor corriendo en `http://localhost:8000`:

## Salud del servicio
```powershell
Invoke-RestMethod -Uri "http://localhost:8000/api/health" -Method Get
Invoke-RestMethod -Uri "http://localhost:8000/api/pacientes" -Method Get$bodyPut = @{ stock = 25 } | ConvertTo-Json
Invoke-RestMethod -Uri "http://localhost:8000/api/productos/1" -Method Put -Body $bodyPut -ContentType "application/json"
$bodyCita = @{
    paciente_id = 1
    fecha_hora  = "2026-12-22 10:30:00"
    motivo      = "Revision general"
    estado      = "programada"
} | ConvertTo-Json

Invoke-RestMethod -Uri "http://localhost:8000/api/citas" -Method Post -Body $bodyCita -ContentType "application/json"
Invoke-RestMethod -Uri "http://localhost:8000/api/citas" -Method Get