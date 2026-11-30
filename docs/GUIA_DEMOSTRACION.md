# Guía de demostración de Lukia

## Antes de presentar

1. Iniciar Apache y MySQL desde XAMPP.
2. Abrir `http://localhost/Lukia/public`.
3. Iniciar sesión con una cuenta de demostración.
4. Tener preparados al menos un ingreso, un gasto, un presupuesto, una meta y un recordatorio.

## Recorrido recomendado

### 1. Resumen

Mostrar el balance, los ingresos, los gastos y la gráfica mensual. Explicar que la pantalla utiliza únicamente los movimientos de la cuenta que inició sesión.

### 2. Movimientos

Registrar un gasto desde **Nuevo movimiento**. Luego abrir **Movimientos** y demostrar la búsqueda, los filtros, la edición y la exportación en CSV.

### 3. Presupuestos

Crear un límite para una categoría y enseñar cómo el progreso cambia según los gastos registrados durante el mes.

### 4. Metas

Crear una meta, agregar un aporte y mostrar el porcentaje de avance. También se puede editar el nombre, el valor objetivo y la fecha.

### 5. Recordatorios

Crear un recordatorio mensual y utilizar **Registrar movimiento**. Al registrar un recordatorio mensual, Lukia completa el actual y prepara el siguiente mes.

### 6. Reportes

Seleccionar un año, explicar la comparación mensual y usar **Guardar como PDF**. En la ventana de impresión se elige **Guardar como PDF** como destino.

### 7. Perfil y categorías

Mostrar que el usuario puede cambiar sus datos, actualizar su contraseña y administrar categorías. Las categorías en uso no se pueden eliminar para evitar pérdida de información.

### 8. Asistente financiero

Explicar que la interfaz y la conexión están preparadas. La función se activa agregando la clave privada de OpenAI al archivo `.env`; la clave nunca se envía al navegador.

## Explicación técnica breve

Lukia utiliza Laravel con arquitectura MVC. Los modelos representan usuarios, categorías, movimientos, presupuestos, metas y recordatorios. Los controladores validan las solicitudes y consultan MySQL. Las vistas Blade presentan la información y cada consulta se limita al usuario autenticado.

## Cierre

Lukia centraliza el registro, la planificación y el análisis de las finanzas personales en una interfaz sencilla, adaptable y protegida por cuenta.
