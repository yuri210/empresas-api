# Empresas API (Laravel + PHP, MySQL)

API REST para gestionar **empresas**: crear, listar, consultar por NIT, actualizar y eliminar todas las empresas con estado **Inactivo**.

> Este README está adaptado para **MySQL** con una base de datos llamada **`empresas_db`**. Incluye pasos para Windows con XAMPP, Linux/macOS, validaciones, pruebas, y resolución de problemas comunes (404, artefactos en JSON).


## 📦 Stack técnico
- **PHP** 8.1+ (recomendado 8.2 / 8.3)
- **Laravel** (verifica la versión más abajo)
- **MySQL** (XAMPP o servidor local)
- **Composer**
- Opcional: **Postman** o **curl** para pruebas rápidas

---

## 🔎 ¿Qué versión de Laravel tengo?
Ejecuta:
```bash
php artisan --version
```

Además, si usas **Laravel 11+**, asegúrate de que en `bootstrap/app.php` estén registradas las rutas API (ver sección *Solución de problemas*).

---

## ✅ Requerimientos del desafío y cómo se cumplen

### Endpoints
- `POST /api/empresas` → crea una empresa con `estado = "Activo"` por defecto.
- `GET /api/empresas` → lista todas las empresas.
- `GET /api/empresas/{nit}` → consulta una empresa por NIT.
- `PUT /api/empresas/{nit}` → **solo** permite actualizar `nombre`, `direccion`, `telefono`, `estado`.
- `DELETE /api/empresas/inactive` → elimina todas las empresas con estado **Inactivo** y devuelve `deleted_count`.

### Validación / reglas principales
- `nit`: **requerido**, `string`, máx. 20, **solo dígitos** (`^\d{5,20}$`), **único**.
- `nombre`: **requerido**, `string`, máx. 255.
- `direccion`: **requerido**, `string`, máx. 500.
- `telefono`: **requerido**, `string`, máx. 20, **solo dígitos** (`^\d{7,20}$`).
- `estado` en **update**: `Activo | Inactivo`.
- En **update** está **prohibido** cambiar `nit`.

### Respuestas esperadas (coherentes con pruebas)
- `POST /api/empresas` → **201** y mensaje: `"Empresa creada exitosamente"`
- `GET /api/empresas` → **200** y mensaje: `"Empresas obtenidas exitosamente"`
- `GET /api/empresas/{nit}` inexistente → **404** con mensaje: `"Empresa no encontrada con el NIT proporcionado"`
- `PUT /api/empresas/{nit}` → **200** y mensaje: `"Empresa actualizada exitosamente"`
- `DELETE /api/empresas/inactive` → **200** con `"deleted_count": <n>`

---

## 🛠️ Instalación

### 1) Clonar e instalar dependencias
```bash
git clone https://github.com/yuri210/empresas-api.git
cd empresas-api
composer install
cp .env.example .env
php artisan key:generate
```

### 2) Crear base de datos MySQL `empresas_db`

**Opción A — MySQL (CLI):**
```sql
CREATE DATABASE empresas_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

**Opción B — phpMyAdmin (XAMPP):**
1. Abre `http://localhost/phpmyadmin`.
2. Clic en **Nueva** → Nombre: `empresas_db` → **Crear**.

### 3) Configurar `.env` (MySQL)
Edita tu archivo `.env` con estos valores (ajusta usuario/contraseña si corresponde):

```
APP_NAME=EmpresasAPI
APP_ENV=local
APP_KEY=base64:GENERADO_POR_KEY_GENERATE
APP_DEBUG=true
APP_URL=http://localhost

LOG_CHANNEL=stack
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=empresas_db
DB_USERNAME=root
DB_PASSWORD=

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120
```

> **Nota:** En XAMPP por defecto `root` no tiene contraseña. Si tienes otra configuración, cámbiala en `DB_USERNAME` / `DB_PASSWORD`.

### 4) Migraciones (crea la tabla `empresas`)
```bash
php artisan migrate
```

---

## ▶️ Ejecutar el servidor

### Opción 1 — Servidor embebido de Laravel
```bash
php artisan serve
```
Verás algo como: `http://127.0.0.1:8000`

### Opción 2 — XAMPP (Apache)
 usar: `http://localhost/empresas-api/public/api/empresas`


---



 rutas que se expone:
```bash
php artisan route:list
# Windows (filtrar):
php artisan route:list | findstr /i empresas
# macOS/Linux:
php artisan route:list | grep -i empresas
```

---

## 🧪 Pruebas automatizadas


### Ejecutar las pruebas
```bash
php artisan test
```

---


**Crear**
```bash
curl -i -X POST "http://127.0.0.1:8000/api/empresas" \
  -H "Content-Type: application/json" -H "Accept: application/json" \
  -d '{"nit":"900123456","nombre":"Mi Empresa S.A.S","direccion":"Carrera 7 #32-16","telefono":"3101234567"}'
```

**Listar**
```bash
curl -i "http://127.0.0.1:8000/api/empresas"
```

**Consultar por NIT**
```bash
curl -i "http://127.0.0.1:8000/api/empresas/900123456"
```

**Actualizar (solo campos permitidos)**
```bash
curl -i -X PUT "http://127.0.0.1:8000/api/empresas/900123456" \
  -H "Content-Type: application/json" -H "Accept: application/json" \
  -d '{"direccion":"Calle 10 #5-22","estado":"Activo"}'
```

**Eliminar inactivas**
```bash
curl -i -X DELETE "http://127.0.0.1:8000/api/empresas/inactive"
```

---







## 🙌 Créditos
Desarrollado por **Alexandra Ramirez** para el **Desafío Técnico – Aicoll**.
