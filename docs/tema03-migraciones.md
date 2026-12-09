# Tema 03: Migraciones

| | |
|---|---|
| **Fecha de inicio** | 09/12/2026 |
| **Fecha de fin** | dd/mm/aaaa |
| **Tiempo dedicado** | 3 horas |
| **Rama de Git** | `tema03` |

---

## 1. 🎯 Objetivo del tema

<!-- Explica con TUS palabras qué había que conseguir en este tema (2-4 líneas).
     No copies el enunciado. -->

Aprender a utilizar las bases de datos de la mano de laravel.

---

## 2. Migraciones🛠️ Desarrollo paso a paso

<!-- Un apartado por cada paso importante. Para cada uno:
     - Qué haces y POR QUÉ.
     - El comando o el código, en un bloque de código (nunca como captura).
     - Una captura solo si aporta algo visual (navegador, resultado, estructura...). -->

### 2.1 Configuración BD Laravel
```env
 DB_CONNECTION=mysql
 DB_HOST=mysql
 DB_PORT=3306
 DB_DATABASE=laravel
 DB_USERNAME=alumno
 DB_PASSWORD=alumno
```

### 2.2 Crear tabla notas en laravel

Dentro del root del contenedor pegamos esto para crear la tabla

```bash
php artisan make:migration create_notes_table
```
Creando el archivo ` 2026_12_09_153215_create_notes_table`
---
![migración create_notes_table](img/tema03/migrated_successfully.png)

Anadimos esta linea dentro de `2026_12_09_153215_create_notes_table.php`
en el **up( )**

```php
 Schema::create('notes', function (Blueprint $table) {
        $table->id();
        $table->string('title', 255)->notNullable();
        $table->text('description', 255)->notNullable();
        $table->boolean('done')->default(false);
        $table->timestamps();
    });
```

2026_12_09_153215_create_notes_table.php
---
```php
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
         Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255)->notNullable()->unique();
            $table->text('description', 255)->notNullable();
            $table->boolean('done')->default(false);
            $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notes');
    }
};
```
Migrando la tabla de `2026_12_09_153215_create_notes_table.php`
---
![Migración tabla notas](img/tema03/running_migrate_notes.png)

Tabla `notes`
---
![tabla notas](img/tema03/tabla_notes.png)

Hacemos un Rollback de la tabla `notes`

```bash
php artisan migrate:rollback
```
![tabla notas](img/tema03/rollback_table_notes.png)

### 2.3 Modificar una tabla existente

Agregamos esta lines al php `2026_12_09_153215_create_notes_table.php`

```php
$table->date('deadline')->nullable();
```
ejecutamos la siguiente linea para migrar el nuevo contenido
```bash
php artisan migrate
```
Visualizamos que se ha creado con exito

![tabla con deadline](img/tema03/table_deadline.png)

Ejecutamos esta linea para crear la nueva migración `update_notes_table`
```bash
php artisan make:migration update_notes_table
```
...

---

### 2.4 Carpeta app/Models

Esto crea `app/Models/Note.php`
```bash
php artisan make:model Note
```
ahora en routes/web.php añadimos
```php
use App\Models\Note;
Route::get('/crear-nota', function () {
    $note = new Note();
    $note->title = 'Mi primer nota';
    $note->description = 'Descripción de la nota';
    $note->done = false;
    $note->save();
    return 'Nota creada';
});
```
Al acceder a la ruta pasa esto

![laravel nota creada](img/tema03/laravel_nota_crada.png)
![tabla nota creada](img/tema03/tabla_nota_creada.png)

Funcion para eliminar nota en `routes/web.php`
```php
Route::get('/eliminar-nota', function () {
    $note = Note::first(); // Suponiendo que es la primera nota creada
    /** $note = Note::find(3); Si queremos acceder a un ID concreto */
    if ($note) {
        $note->delete();
        return 'Nota eliminada con éxito';
    }
    return 'No hay notas para eliminar';
});
```
`app/Models/Note.php`
---
```php
    protected $fillable = ['title', 'description', 'done', 'deadline'];
    protected $hidden = ['created_at', 'updated_at'];
    protected $casts = ['done' => 'boolean','deadline' => 'date'];
    protected $guarded = ['id'];
```



### Problema 1: [Descripción corta]

**Qué estaba haciendo:** Creando un modulo laravel para poder crear tablas e introducir contenido dinamicamente.





**Fuente:** [enlace a la documentación, foro, vídeo...](https://)


## 5. ✅ Resultado final

<!-- Captura(s) de la aplicación funcionando al terminar el tema. -->

![laravel nota creada](img/tema03/laravel_nota_crada.png)
![tabla nota creada](img/tema03/tabla_nota_creada.png)
![laravel nota eliminada](img/tema03/nota_eliminada_laravel.png)
![tabla nota eliminada](img/tema03/tabla_vacia.png)
tabla_vacia


---

## 6. 💭 Conclusiones

- **Qué he aprendido:** He aprendido a utilizar las bases de datos con Laravel
- **Qué me ha costado más:** El modulo para eliminar las notas
- **Qué haría diferente / dudas pendientes:** Nada.
