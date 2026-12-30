# Tema 04: Relaciones

| | |
|---|---|
| **Fecha de inicio** | 15/12/2026 |
| **Fecha de fin** | dd/mm/aaaa |
| **Tiempo dedicado** | 14 horas |
| **Rama de Git** | `tema04` |

---

## 1. 🎯 Objetivo del tema

<!-- Explica con TUS palabras qué había que conseguir en este tema (2-4 líneas).
     No copies el enunciado. -->

---

## 2. 🛠️ Desarrollo paso a paso

<!-- Un apartado por cada paso importante. Para cada uno:
     - Qué haces y POR QUÉ.
     - El comando o el código, en un bloque de código (nunca como captura).
     - Una captura solo si aporta algo visual (navegador, resultado, estructura...). -->
### **5.2 Relaciones entre tablas**
---

### 2.1 Tabla recursos

Creamos una migración y un modelo nuevos para relacionar llamados 'recursos'.

Se crean la migración y el modelo con el mismo comando al mismo tiempo.

```bash
php artisan make:model Recurso -m
```
![Resultado migración modelo 'Recurso'](/docs/img/tema04/result-migracion-modelo.png)

En la migración modelo **'create_recursos_table.php'** dentro del metodo **up()** colocamos este fragmento de codigo para crear la tabla *'recursos'*.
```php
...
Schema::create('recursos', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->string('titulo');
    $table->text('descripcion')->nullable();
    $table->timestamps();
    });
...
```
Ahora migramos los cambios.
```bash
php artisan migrate
```
![Migrando cambios](/docs/img/tema04/realizando-migracion-create-recursos-table.png)

Seguido introduciremos este fragmento al modelo 'Recurso.php'.
```php
...
protected $fillable = ['user_id', 'titulo', 'descripcion'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
...
```
Realizamos la relación inversa con los usuarios.

Modelo Users.php
---
```php
...
public function recursos()
    {
        return $this->hasMany(Recurso::class);
    }
...
```
Creamos el controlador 'RecursoController'.
```bash
php artisan make:controller RecursoController
```
![Creamos controlador 'RecursoController'](/docs/img/tema04/creamos-controlador-recursos.png)

Dentro del controlador de recursos introduciremos los metodos **index( )** y **createForUser($id)**.

```php
...
    public function index()
{
    $recursos = Recurso::with('user')->get();

    return view('recursos.index', compact('recursos'));
}
...
public function createForUser($id)
{
    $user = User::findOrFail($id);

    Recurso::create([
        'user_id' => $user->id,
        'titulo' => 'Recurso de ejemplo',
        'descripcion' => 'Texto demostrativo para el alumno'
    ]);

    return redirect()->route('recursos.index');
}
...
```

### 2.2 Rutas nuevas

Introducimos estas nuevas rutas en web.php .

```php
// routes/web.php
...
use App\Http\Controllers\RecursoController;

Route::get('/recursos', [RecursoController::class, 'index'])->name('recursos.index');
Route::get('/recursos/create/{id}', [
        RecursoController::class, 'createForUser'
        ])->name('recursos.createForUser');
...
```

Ahora crearemos una vista nueva para las rutas que hemos creado.

```php
// resources/views/index.blade.php

<h1>Listado de Recursos</h1>

<ul>
@foreach ($recursos as $recurso)
    <li>
        <strong>{{ $recurso->titulo }}</strong><br>
        Usuario: {{ $recurso->user->name }}<br>
        Descripción: {{ $recurso->descripcion }}
    </li>
@endforeach
</ul>
```
Probamos la ruta para crear un recurso al usuario 1.

![uri crear recurso](/docs/img/tema04/uri-crear-recursos-usuario-1.png)

Despues nos ha aparecido esta página.

![resultado crear recurso](/docs/img/tema04/resultado-crear-recurso-1.png)

Seguido introducimos esta nueva función en el controlador de usuarios 'UserController.php'.

```php
// app/Http/Controllers/UserController
...
public function usersWithResources()
{
    $usuarios = User::with('recursos')
                    ->has('recursos')
                    ->get();

    return view('users.withResources', compact('usuarios'));
}
...
```

Añadimos estas nuevas rutas para mostrar 'usersWithResources'.

```php
// routes/web.php
...
Route::get('/usersWithResources', [
                UserController::class, 'usersWithResources'
                ])->name('users.withResources');
...
```
Creamos una nueva vista en los usuarios
para introducir 'withResources.blade.php'.
```php
// resources/views/users/withResources.blade.php

<h1>Usuarios con recursos</h1>

<ul>
@foreach ($usuarios as $usuario)
    <li>
        <strong>{{ $usuario->name }}</strong> ({{ $usuario->email }})

        <ul>
            @foreach ($usuario->recursos as $recurso)
                <li>
                    {{ $recurso->titulo }}
                    @if($recurso->descripcion)
                        – {{ $recurso->descripcion }}
                    @endif
                </li>
            @endforeach
        </ul>
    </li>
@endforeach
</ul>
```
Comprobamos los resultados.

![resultados /usersWithResources](/docs/img/tema04/resultado-users-with-resources.png)

---

### **5.3 ACTIVIDAD**
---

### 2.3 Crear modelo y migración 'Employee'

Accedemos al contenedor php 'proyecto-php-1'.
```bash
docker exec -it proyecto-php-1 bash
```

Para crear un modelo y una migración en un mismo comando utilizaremos el comando de creación de modelos con el *-m* al final.
```bash
php artisan make:model employees -m
```
![resultado migración/modelo 'employee'](img/tema04/act-result-mig-modl.png)

Ahora segun la siguiente tabla vamos a rellenarla.

|    Campo     |    Tipo   |Restricciones|
|--------------|-----------|-------------|
|emp_id        |integer    |	Clave primaria, no autoincremental, no nulo
|emp_firstname |string(100)|	No nulo
|emp_lastname  |string(100)|	No nulo
|emp_birth_date|date       |	No nulo
|emp_hire_date |date       |	No nulo
|salary	       |float      |	Puede ser nulo
|created_at    |timestamp  |	Automático
|updated_at    |timestamp  |	Automático

En la migración **create_employees_table**.
```php
// database/migrations/2026_12_17_104242_create_employees_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->integer('emp_id')->primary();
            $table->string('emp_firstname', 100);
            $table->string('emp_lastname', 100);
            $table->date('emp_birth_date');
            $table->date('emp_hire_date');
            $table->float('salary')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
```
En el modelo **'employee.php'**.
```php
// app/Models/employee.php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class employee extends Model
{
    protected $table = 'employees';

    protected $primaryKey = 'emp_id';

    protected $fillable = ['emp_firstname',
    'emp_lastname','emp_birth_date','emp_hire_date',
    'salary'];
}
```
### 2.4 Migrar tabla 'Employee'

Migranmos los cabios de 'create_employees_table.php'.

```bash
php artisan migrate
```
![resultado migración](img/tema04/act-result-mig-tabla-employee.png)

Ahora añadimos estos **100 empleados**: [employees.sql](https://jbeteta-ies.github.io/2025_Laravel_32/content/T05/resources/employees.sql).

![empleados de la tabla](img/tema04/act-cont-tabla-employees.png)


### 2.5 Controlador 'EmployeeController'

Creamos el controlado 'EmployeeController'.
```bash
php artisan make:controller EmployeeController
```
![resultado crear controlador 'employee'](img/tema04/act-result-crear-controlador-employee.png)

### 2.6 Vista 'Employee'

Creamos la vista de Employee

```php
<!DOCTYPE html>
<html lang="es">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Empleados</title>
</head>
<body>
 <h1>Listado de Empleados</h1>
 <p>No hay empleados que cumplan el criterio</p>
 <p>Número de registros: </p>
 <table>
 <thead>
 <tr>
 <th>ID</th>
 <th>Apellidos</th>
 <th>Nombre</th>
 <th>Edad</th>
 <th>Salario</th>
 </tr>
 </thead>
 <tbody>
    @foreach ($employees as $employee)
 <tr>
    
 <td>{{ $employee->emp_id }}</td>
 

 <td>{{ $employee->emp_lastname }}</td>

<td>{{ $employee->emp_firstname }}</td>
 
 <td>{{ \Carbon\Carbon::parse($employee->emp_birth_date)->age }}</td>
 <td>{{ number_format($employee->salary, 2, ',', '.') }}€</td>
 </tr>
 @endforeach
 </tbody>
 </table>
</body>
</html>
```

### 2.7 Rutas 'Employee'

Siguiendo la siguiente tabla

|Ruta|	Método del controlador|	Descripción|
|----|------------------------|------------|
|/employees/by-id|	byId|	Listado ordenado por `emp_id`| ascendente.
|/employees/by-lastname|	byLastName|	Listado ordenado por apellidos y nombre.
|/employees/filter-letter|	lastNameStartsWith|	Subconjunto: apellidos que empiezan por “A”.
|/employees/filter-year|	bornIn|	Subconjunto: nacidos en el año 1990.

Colocamos estas lineas de codigo en **'web.php'**

```php
// routes/web.php
...
Route::prefix('employees')->group(function () {
 // TODO
 Route::get('/by-id', [EmployeeController::class,'byId'])->name('employees.by-id');
 Route::get('/by-lastname', [EmployeeController::class,'byLastName'])->name('employees.by-lastname');
 Route::get('/filter-letter', [EmployeeController::class,'lastNameStartsWith'])->name('employees.filter-letter');
 Route::get('/filter-year', [EmployeeController::class,'bornIn'])->name('employees.filter-year');
});
...
```

por gusto le he puesto un estilo a la tabla con css

```css
/* public/assets/css/style.css */
body {
    display: flex;
    flex-direction: column;
    ...
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
}
...
table {
    border-collapse:collapse;
}

th{
    border-radius: 12px 12px 0px 0px;
    background-color: #e2e2e2;
}

td, th {
    border-bottom:2px solid #333;
    text-align: center;
    padding: 1em;
}

td.emp_id{
    font-weight: bold;
}

```

volviendo al controladór seguimos con las funciones que le darían vida a las rutas
`byId()` - `byLastName()` - `lastNameStartsWith()` - `bornIn`.


```php
// app/Http/Controllers/EmployeeController.php
```

## 3. 📋 Resumen de comandos utilizados

| Comando | Para qué sirve |
|---------|----------------|
| `php artisan make:model nombreModelo -m` | Este comando sirve para crear un modelo y al mismo tiempo una migración nuevas para laravel. |
| `php artisan make:controller NombreControlador` | Sirve para crear un controladór nuevo para laravel |
| `php artisan migrate` | Para ejecutar las migraciones pendientes. |

---


## 4. 🐞 Problemas encontrados y soluciones

<!-- Documenta TODOS los problemas, aunque te parezcan tontos.
     Copia el error como texto, no como captura.
     Si no has tenido ningún problema, documenta al menos algo que hayas tenido que investigar. -->

### Problema 1: [Descripción corta]

**Qué estaba haciendo:** ...

**Error:**

```
Pega aquí el mensaje de error completo
```

**Causa:** por qué ocurría (lo que has entendido, no solo lo que has hecho).

**Solución:**

```bash
comando o cambio que lo resolvió
```

**Fuente:** [enlace a la documentación, foro, vídeo...](https://)

### Problema 2: [Descripción corta]

...

---

## 5. ✅ Resultado final

<!-- Captura(s) de la aplicación funcionando al terminar el tema. -->
5.2 Relaciones entre tablas
--
![Resultado final del tema](img/tema04/resultado-crear-recurso-1.png)

![Resultado final del tema](img/tema04/resultado-users-with-resources.png)

---


## 6. 💭 Conclusiones

- **Qué he aprendido:** ...
- **Qué me ha costado más:** ...
- **Qué haría diferente / dudas pendientes:** ...
