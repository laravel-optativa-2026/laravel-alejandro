<!DOCTYPE html>
<html lang="es">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

 <title>Empleados</title>
</head>
<body>
 <h1>Listado de Empleados</h1>
 @if ($employees->isEmpty())
 <p>No hay empleados que cumplan el criterio</p>
 @else
 <p>Número de registros: {{ $employees->count() }}</p>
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
    
 <td class="emp_id">{{ $employee->emp_id }}</td>
 

 <td>{{ $employee->emp_lastname }}</td>

<td>{{ $employee->emp_firstname }}</td>
 
 <td>{{ \Carbon\Carbon::parse($employee->emp_birth_date)->age }}</td>
 <td>{{ number_format($employee->salary, 2, ',', '.') }} €</td>
 </tr>
 @endforeach
 </tbody>
 </table>
 @endif
</body>
</html>