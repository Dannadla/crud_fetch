// Cuando el documento haya cargado completamente
document.addEventListener('DOMContentLoaded', () => {
    // Apenas cargue la página, listamos los productos
    listarProductos();

    // Referencias a elementos del DOM
    const form          = document.getElementById('formProducto');
    const btnGuardar    = document.getElementById('btnGuardar');
    const btnActualizar = document.getElementById('btnActualizar');
    const btnCancelar   = document.getElementById('btnCancelar');

    // Evento para guardar (submit del formulario)
    form.addEventListener('submit', (e) => {
        // Evitamos que se recargue la página
        e.preventDefault();
        // Llamamos a la función que envía el formulario indicando la acción
        enviarFormulario("Guardar");
    });

    // Evento para actualizar (botón Actualizar)
    btnActualizar.addEventListener('click', () => {
        enviarFormulario("Modificar");
    });

    // Evento para cancelar la edición
    btnCancelar.addEventListener('click', () => {
        limpiarFormulario();
    });
});

// Función que envía los datos del formulario usando Fetch
function enviarFormulario(accion) {
    const form = document.getElementById('formProducto');

    // Creamos un objeto FormData con los valores del formulario
    const formData = new FormData(form);
    // Agregamos el campo 'Accion' que el PHP usará en el switch
    formData.append('Accion', accion);

    // Enviamos la petición a registrar.php
    fetch('registrar.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json()) // Convertimos la respuesta a JSON
    .then(data => {
        // Usamos switch en JS según la acción que devuelve el backend
        switch (data.accion) {
            case "Guardar":
            case "Modificar":
                if (data.success) {
                    // Si todo fue bien, mostramos mensaje de éxito
                    Swal.fire("Éxito", data.message, "success");
                    // Limpiamos el formulario y volvemos a listar
                    limpiarFormulario();
                    listarProductos();
                } else {
                    // Si no fue exitoso, puede haber errores de validación
                    mostrarErrores(data);
                }
                break;
            default:
                // Acciones no contempladas o cuando no hay success
                if (!data.success) {
                    Swal.fire("Error", data.message, "error");
                }
        }
    })
    .catch(err => {
        // Si hubo un error en la petición Fetch
        Swal.fire("Error", "Ocurrió un error en la petición", "error");
        console.error(err);
    });
}

// Función para mostrar errores de validación que envía el backend
function mostrarErrores(data) {
    if (data.errors) {
        let mensaje = "";
        // Recorremos el objeto de errores y concatenamos los mensajes
        for (let campo in data.errors) {
            mensaje += `${data.errors[campo]}<br>`;
        }
        // Mostramos los errores en un SweetAlert con HTML
        Swal.fire({
            title: "Errores de validación",
            html: mensaje,
            icon: "warning"
        });
    } else {
        // Si no vienen errores específicos, mostramos un error genérico
        Swal.fire("Error", data.message || "Error desconocido", "error");
    }
}

// Función para listar todos los productos y mostrarlos en la tabla
function listarProductos() {
    // Creamos un FormData solo con la acción 'Listar'
    const formData = new FormData();
    formData.append('Accion', 'Listar');

    fetch('registrar.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        const tbody = document.getElementById('tbodyProductos');
        // Limpiamos el cuerpo de la tabla
        tbody.innerHTML = "";

        // Si la respuesta fue exitosa y hay datos
        if (data.success && data.data) {
            // Recorremos la lista de productos
            data.data.forEach(p => {
                // Creamos una nueva fila
                const tr = document.createElement('tr');
                // Insertamos las celdas con los datos del producto
                tr.innerHTML = `
                    <td>${p.id}</td>
                    <td>${p.codigo}</td>
                    <td>${p.producto}</td>
                    <td>${p.precio}</td>
                    <td>${p.cantidad}</td>
                    <td>
                        <!-- Botón para cargar los datos en el formulario y editar -->
                        <button class="btn btn-sm btn-warning" onclick='cargarProducto(
                            ${JSON.stringify(p.id)},
                            ${JSON.stringify(p.codigo)},
                            ${JSON.stringify(p.producto)},
                            ${JSON.stringify(p.precio)},
                            ${JSON.stringify(p.cantidad)}
                        )'>Editar</button>
                    </td>
                `;
                // Agregamos la fila al tbody
                tbody.appendChild(tr);
            });
        }
    })
    .catch(err => console.error(err));
}

// Función para cargar los datos de un producto en el formulario para editar
function cargarProducto(id, codigo, producto, precio, cantidad) {
    // Asignamos los valores a los inputs
    document.getElementById('id').value       = id;
    document.getElementById('codigo').value   = codigo;
    document.getElementById('producto').value = producto;
    document.getElementById('precio').value   = precio;
    document.getElementById('cantidad').value = cantidad;

    // Ocultamos el botón Guardar y mostramos Actualizar y Cancelar
    document.getElementById('btnGuardar').classList.add('d-none');
    document.getElementById('btnActualizar').classList.remove('d-none');
    document.getElementById('btnCancelar').classList.remove('d-none');
}

// Función para limpiar el formulario y volver al modo "nuevo registro"
function limpiarFormulario() {
    const form = document.getElementById('formProducto');
    // Resetear todos los campos del formulario
    form.reset();
    // Limpiar el hidden id
    document.getElementById('id').value = "";

    // Mostrar el botón Guardar y ocultar Actualizar y Cancelar
    document.getElementById('btnGuardar').classList.remove('d-none');
    document.getElementById('btnActualizar').classList.add('d-none');
    document.getElementById('btnCancelar').classList.add('d-none');
}
