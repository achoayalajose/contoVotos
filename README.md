
## Sistema de Gestión Electoral

Proyecto open source desarrollado en Laravel 12 con Filament v4 para la gestión de procesos relacionados con actas, usuarios y control electoral.

## 🚀 Características principales

- Registro y administración de:
  - Departamentos
  - Recintos
  - Mesas
  - Usuarios con diferentes roles
- Asignación de actas a usuarios para su llenado.
- Control de accesos y permisos según rol.

## 📌 Pendientes y mejoras futuras

- ✅ Control de actualización de actas por un rol superior.
- ✅ Implementación de un dashboard con métricas y visualización de votos.
- 🚧 Módulos adicionales para apoyar campañas de candidatos.

## 🛠️ Tecnologías utilizadas

- **Backend**: Laravel 12

- **Panel administrativo**: Filament v4

- **Base de datos**: MySQL / MariaDB

- **Autenticación y roles**: Basado en políticas y middlewares de Laravel


### Instalación
1. Clona el repositorio:

    `> git clone https://github.com/achoayalajose/Sistema-de-Gestion-Electoral.git` 
  
2. Instala dependencias de PHP:
  
    `> composer install`  

3. Copia el archivo de entorno:
  
    `> cp .env.example .env`

4. Levanta el servidor:

    `> php artisan serve`


## 🧑‍🤝‍🧑 Contribuir
¡Las contribuciones son bienvenidas! Si deseas colaborar:

1. Haz un fork del repositorio

2. Crea una rama (git checkout -b feature/nueva-funcionalidad)

3. Haz tus cambios y haz commit (git commit -m 'Agrega nueva funcionalidad')

4. Haz push (git push origin feature/nueva-funcionalidad)

5. Abre un Pull Request
