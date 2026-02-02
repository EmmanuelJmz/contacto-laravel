<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h3>Formulario de contacto</h3>

<form id="formulario">
    @csrf

    <div class="mb-3">
        <label>Nombre</label>
        <input type="text" id="nombre" class="form-control">
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" id="email" class="form-control">
    </div>

    <div class="mb-3">
        <label>Mensaje</label>
        <textarea id="mensaje" class="form-control"></textarea>
    </div>

    <button class="btn btn-primary">Enviar</button>
</form>

<div id="respuesta" class="mt-3"></div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$('#formulario').submit(function(e){
    e.preventDefault();

    let nombre = $('#nombre').val();
    let email = $('#email').val();
    let mensaje = $('#mensaje').val();

    if(nombre === '' || email === '' || mensaje === ''){
        $('#respuesta').html('<div class="alert alert-danger">Todos los campos son obligatorios</div>');
        return;
    }

    $.ajax({
        url: '/guardar-mensaje',
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            nombre,
            email,
            mensaje
        },
        success: function(){
            $('#respuesta').html('<div class="alert alert-success">Mensaje guardado</div>');
            $('#formulario')[0].reset();
        }
    });
});
</script>

</body>
</html>
