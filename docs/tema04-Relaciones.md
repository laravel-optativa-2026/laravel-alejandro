# Tema 04: Relaciones

| | |
|---|---|
| **Fecha de inicio** | 15/12/2026 |
| **Fecha de fin** | dd/mm/aaaa |
| **Tiempo dedicado** | 2 horas |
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

en la migración modelo **'create_recursos_table.php'** dentro del metodo **up()** colocamos este fragmento de codigo para crear la tabla *'recursos'*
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
Ahora migramos los cambios
```bash
php artisan migrate
```
![Migrando cambios](/docs/img/tema04/realizando-migracion-create-recursos-table.png)

Seguido introduciremos este fragmento al modelo 'Recurso.php'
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
Creamos el controlador 'RecursoController'
```bash
php artisan make:controller RecursoController
```
![Creamos controlador 'RecursoController'](/docs/img/tema04/creamos-controlador-recursos.png)

dentro del controlador de recursos introduciremos los metodos **index( )** y **createForUser($id)**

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

introducimos estas nuevas rutas en web.php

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

Ahora crearemos una vista nueva para las rutas que hemos creado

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
probamos la ruta para crear un recurso al usuario 1

![uri crear recurso](/docs/img/tema04/uri-crear-recursos-usuario-1.png)

despues nos ha aparecido esta pagina

![resultado crear recurso](/docs/img/tema04/resultado-crear-recurso-1.png)

seguido introducimos esta nueva función en el controlador de usuarios 'UserController.php'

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

Añadimos estas nuevas rutas para mostrar 'usersWithResources'

```php
// routes/web.php
...
Route::get('/usersWithResources', [
                UserController::class, 'usersWithResources'
                ])->name('users.withResources');
...
```
Creamos una nueva vista en los usuarios
para introducir 'withResources.blade.php'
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
comprobamos los resultados

![resultados /usersWithResources](/docs/img/tema04/resultado-users-with-resources.png)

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
