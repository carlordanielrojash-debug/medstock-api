# MedStock API

API RESTful desarrollada en **PHP** y **MySQL (PDO)** para la gestion basica de pacientes, citas medicas e inventario de medicamentos e insumos.

## Tecnologias utilizadas
- **PHP** (arquitectura basada en controladores, consultas preparadas con PDO)
- **MySQL / MariaDB** (relaciones con llaves foraneas en InnoDB)
- **PowerShell** (Invoke-RestMethod para pruebas locales)
- **Git & GitHub**

## Endpoints disponibles

| Metodo | Ruta | Descripcion |
| :--- | :--- | :--- |
| GET | /api/health | Verifica el estado del servicio |
| GET | /api/pacientes | Lista todos los pacientes |
| POST | /api/pacientes | Registra un nuevo paciente |
| GET | /api/productos | Lista los productos en inventario |
| POST | /api/productos | Agrega un producto al inventario |
| PUT | /api/productos/{id} | Actualiza stock o datos de un producto |
| DELETE | /api/productos/{id} | Elimina un producto por ID |
| GET | /api/citas | Lista las citas con el nombre del paciente |
| POST | /api/citas | Crea una nueva cita validando el paciente |

## Instalacion y ejecucion local

1. Clonar el repositorio: `git clone https://github.com/carlordanielrojash-debug/medstock-api.git`
2. Importar `database/schema.sql` en MySQL (por ejemplo, desde phpMyAdmin).
3. Copiar `.env.example` como `.env` y colocar tus credenciales locales de MySQL.
4. Levantar el servidor local: `php -S localhost:8000 -t public`
5. Consultar `docs/pruebas-api.md` para ejemplos de pruebas con PowerShell.
