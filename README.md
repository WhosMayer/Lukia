# Lukia

Gestor de finanzas personales desarrollado por **Mayer Gómez** y **Milton Muñoz** para la asignatura Diseño de Contenido para Interfaces de Usuario.

Lukia permite registrar ingresos y gastos, organizar movimientos por categorías y consultar el balance de un mes. Cada cuenta administra sus propios datos de forma independiente.

## Funciones implementadas

- Registro, inicio y cierre de sesión.
- Categorías personales.
- Creación, edición y eliminación de ingresos y gastos.
- Filtro y resumen financiero mensual.
- Gráficos de ingresos, gastos y distribución por categoría.
- Presupuestos mensuales por categoría.
- Metas de ahorro con registro de aportes.
- Recordatorios únicos o mensuales para registrar movimientos.
- Paginación de movimientos.
- Protección de los datos entre cuentas.
- Interfaz adaptable en español.

## Tecnologías

- Laravel 12 y PHP 8.2 o superior.
- MySQL o MariaDB mediante XAMPP.
- Blade, Bootstrap y CSS.
- PHPUnit para pruebas automatizadas.

## Arquitectura MVC

```text
app/
├── Http/Controllers/
│   ├── AuthController.php
│   ├── BudgetController.php
│   ├── CategoryController.php
│   ├── DashboardController.php
│   ├── GoalController.php
│   ├── ReminderController.php
│   └── TransactionController.php
└── Models/
    ├── User.php
    ├── Category.php
    ├── Budget.php
    ├── Goal.php
    ├── Reminder.php
    └── Transaction.php

resources/views/
├── auth.blade.php
├── budgets.blade.php
├── edit.blade.php
├── goals.blade.php
├── layout.blade.php
├── panel.blade.php
├── reminders.blade.php
└── transaction-form.blade.php
```

Los modelos utilizan relaciones de Eloquent para representar los usuarios, sus categorías, movimientos, presupuestos, metas y recordatorios. Los controladores separan la autenticación y cada módulo financiero.

## Instalación local

1. Inicia MySQL desde XAMPP.
2. Crea en phpMyAdmin una base de datos llamada `lukia`.
3. Abre una terminal en la carpeta del proyecto y ejecuta:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate
```

4. Si el proyecto está en `C:\xampp\htdocs\Lukia`, abre [http://localhost/Lukia/public](http://localhost/Lukia/public). También puedes ejecutar `php artisan serve` y abrir la dirección que muestre la terminal.

La configuración de ejemplo utiliza MySQL en `127.0.0.1:3306`, la base `lukia`, el usuario `root` y una contraseña vacía. En este computador, XAMPP usa el puerto `3307` porque otro servicio de MySQL ocupa el `3306`. Ajusta `.env` si tu instalación es diferente. Nunca publiques ese archivo.

## Pruebas

```powershell
php artisan test
```

Las pruebas cubren autenticación, separación de datos entre cuentas, validación de montos, balance mensual, movimientos, presupuestos y metas de ahorro.

## Próximas funciones

- Recuperación de contraseña.
- Asistente de inteligencia artificial.
