# 🏥 Sistema de Gestión de Consultorio Médico — Grupo 7-8

## Descripción
Aplicación web desarrollada en **Laravel 10** y **Tailwind CSS**, que permite gestionar pacientes, doctores y citas médicas con control de horarios, historial clínico y generación de reportes PDF.

## Módulos
- **Pacientes** (CRUD completo + foto + historial médico + contactos)
- **Doctores** (CRUD completo + especialidad + horarios + foto)
- **Citas** (CRUD completo + fecha, hora, estado, diagnóstico y receta)

## Funcionalidades únicas
- ✅ Agenda de citas por doctor (filtro por doctor en citas)
- ✅ Historial médico de pacientes
- ✅ Recetas médicas
- ✅ Control de horarios de doctores
- ✅ Búsqueda y filtros avanzados en todos los módulos
- ✅ Reportes PDF para doctores, pacientes y citas
- ✅ Interfaz responsive y moderna con Tailwind CSS
- ✅ Validaciones completas en formularios
- ✅ Gestión de fotos para pacientes y doctores

## Tecnologías utilizadas
- **Backend**: Laravel 10
- **Frontend**: Tailwind CSS, Blade templates
- **Base de datos**: MySQL
- **PDF**: DomPDF
- **Autenticación**: Laravel Breeze

## Instalación
```bash
git clone https://github.com/<tu_usuario>/sistema-consultasMedicas-fesc.git
cd sistema-consultasMedicas-fesc
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

## Capturas de pantalla
*(Agregar capturas del sistema funcionando)*

## Equipo
Grupo 7-8 - Gestión de Consultorio Médico
