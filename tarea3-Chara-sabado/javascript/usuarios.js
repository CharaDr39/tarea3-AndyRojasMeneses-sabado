document.addEventListener('DOMContentLoaded', function() {
    const modalElement = document.getElementById('modalFormulario');
    const modal = new bootstrap.Modal(modalElement);
    const modalTitle = document.getElementById('modalFormularioLabel');
    const form = document.getElementById('formularioUsuarios');
    const passwordInput = document.getElementById('password');
    const confirmInput = document.getElementById('confirm');
    cargarUsuarios();
    $(document).on('click', '.btnEditar', function(){
        const id = $(this).data('id');
        const nombre = $(this).data('nombre');
        const usuario = $(this).data('usuario');
        const correo = $(this).data('correo');
        const rol = $(this).data('rol');
        const estado = $(this).data('estado');
        modalTitle.textContent = 'Editar Usuario';
        $('#usuario_id').val(id);
        $('#nombre').val(nombre);
        $('#usuario').val(usuario);
        $('#email').val(correo);
        $('#rol').val(rol);
        $('#estado').val(estado);
        $('#password').val('');
        $('#confirm').val('');
        passwordInput.removeAttribute('required');
        confirmInput.removeAttribute('required');
        modal.show();
    });
    $('#modalFormulario').on('hidden.bs.modal', () => {
        form.reset();
        $('#usuario_id').val('');
        modalTitle.textContent = 'Agregar Usuario';
        passwordInput.setAttribute('required','');
        confirmInput.setAttribute('required','');
    });
    function cargarUsuarios(){
        $.get('./api/obtener_usuarios.php', function(data){
            $('#tablaUsuarios tbody').html(data);
        });
    }
    $('#formularioUsuarios').on('submit', function (e) {
        e.preventDefault();
        const datos = $(this).serialize();
        $.post('./api/procesar_usuario.php', datos, function(respuesta) {
            const alerta = `<div class="alert alert-info alert-dismissible fade show" role="alert">${respuesta}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button></div>`;
            $('.modal-body').prepend(alerta);
            setTimeout(() =>{
                modal.hide();
                cargarUsuarios();
            }, 2500);
        });
    });
    $(document).on('click', '.btnEliminar', function(e){
        e.preventDefault();
        if(!confirm('¿Está seguro de eliminar este usuario?')) return;
        const id = $(this).data('id');
        $.get(`./api/procesar_usuario.php?eliminar=${id}`, function(respuesta){
            alert(respuesta);
            cargarUsuarios();
        });
    });
});