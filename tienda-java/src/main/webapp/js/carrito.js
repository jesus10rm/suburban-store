class ProductoCarrito {
    constructor(codigo, descripcion, imagen, cantidad, precio, existencias) {
        this.codigo = codigo;
        this.descripcion = descripcion;
        this.imagen = imagen;
        this.cantidad = cantidad;
        this.precio = precio;
        this.existencias = existencias;
    }
}

let carrito = null;

// Escapa texto antes de insertarlo con innerHTML (evita XSS).
function escapar(texto) {
    return String(texto).replace(/[&<>"']/g, c => `&#${c.charCodeAt(0)};`);
}

function cargarCarrito() {
    if (carrito === null) {
        carrito = JSON.parse(localStorage.getItem("mi-carrito-almacenado"));
        if (carrito === null) {
            carrito = [];
        }
    }
}

function guardarCarrito() {
    localStorage.setItem("mi-carrito-almacenado", JSON.stringify(carrito));
}

function anadirCarrito(codigo, descripcion, imagen, precio, existencias) {
    codigo = parseInt(codigo);
    precio = parseFloat(precio);
    existencias = parseInt(existencias);

    cargarCarrito();

    let productoExistente = carrito.find(p => p.codigo === codigo);

    if (productoExistente) {
        if (productoExistente.cantidad < productoExistente.existencias) {
            productoExistente.cantidad++;
            mostrarToast(`Cantidad aumentada: ${productoExistente.descripcion} (x${productoExistente.cantidad})`);
        } else {
            mostrarToast("No hay más existencias disponibles de este producto.");
        }
    } else {
        let nuevoProducto = new ProductoCarrito(codigo, descripcion, imagen, 1, precio, existencias);
        carrito.push(nuevoProducto);
        mostrarToast(`Producto añadido al carrito: ${descripcion}`);
    }

    guardarCarrito();
}

const toastContainer = document.createElement('div');
toastContainer.className = 'position-fixed bottom-0 end-0 p-3';
toastContainer.style.zIndex = '1100';
document.body.appendChild(toastContainer);

function mostrarToast(mensaje) {
    const toast = document.createElement('div');
    toast.className = 'toast align-items-center text-white bg-primary border-0';
    toast.role = 'alert';
    toast.ariaLive = 'assertive';
    toast.ariaAtomic = 'true';
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">
                ${escapar(mensaje)}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Cerrar"></button>
        </div>
    `;
    toastContainer.appendChild(toast);

    const bsToast = new bootstrap.Toast(toast);
    bsToast.show();

    toast.addEventListener('hidden.bs.toast', () => {
        toast.remove();
    });
}

function renderizarCarrito() {
    validarCarritoEnServidor().then(carrito => {
        const tabla = document.querySelector("#tabla-carrito tbody");
        if (!tabla) return;

        tabla.innerHTML = "";
        let total = 0;

        if (carrito.length === 0) {
            tabla.innerHTML = `
                <tr>
                    <td colspan="5" class="text-center">
                        Tu carrito está vacío.<br>
                        <a href="productos.jsp" class="btn btn-primary mt-2">Visita Productos</a>
                    </td>
                </tr>
            `;
        } else {
            let hayProductosInvalidos = false;
        
            carrito.forEach(producto => {
                const totalProducto = producto.precio * producto.cantidad;
                total += totalProducto;
        
                const claseFila = producto.valido === false ? "tachado" : "";
                if (!producto.valido) hayProductosInvalidos = true;
        
                tabla.innerHTML += `
                    <tr class="${claseFila}">
                        <td>${escapar(producto.descripcion)}</td>
                        <td>${producto.precio.toLocaleString("es-ES")} €</td>
                        <td>
                            <input type="number" min="1" max="${Number(producto.existencias)}" value="${Number(producto.cantidad)}"
                                onchange="cambiarCantidad(${Number(producto.codigo)}, parseInt(this.value))"
                                style="width:70px; text-align:center;" ${producto.valido === false ? "disabled" : ""}>
                        </td>
                        <td>${totalProducto.toLocaleString("es-ES")} €</td>
                        <td>
                            <button class="btn btn-danger btn-sm" onclick="eliminarProducto(${Number(producto.codigo)})">Eliminar</button>
                        </td>
                    </tr>
                `;
            });
        
            document.querySelectorAll(".alert.alert-warning.alert-carrito")?.forEach(a => a.remove());
        
            if (hayProductosInvalidos) {
                const alerta = document.createElement("div");
                alerta.className = "alert alert-warning alert-carrito mt-3";
                alerta.innerText = "Algunos productos ya no tienen stock suficiente y han sido deshabilitados.";
                tabla.parentElement.prepend(alerta);
            }
        }        
        

        const totalCarrito = document.getElementById("total-carrito");
        if (totalCarrito) {
            totalCarrito.innerText = `Total: ${total.toLocaleString("es-ES")} €`;
        }
    });
}

function eliminarProducto(codigo) {
    cargarCarrito();
    carrito = carrito.filter(producto => producto.codigo !== codigo);
    guardarCarrito();
    renderizarCarrito();
    mostrarToast("Producto eliminado del carrito");
}

function cambiarCantidad(codigo, nuevaCantidad) {
    cargarCarrito();
    const producto = carrito.find(p => p.codigo === codigo);
    if (producto) {
        nuevaCantidad = parseInt(nuevaCantidad);
        if (nuevaCantidad <= 0) {
            eliminarProducto(codigo);
        } else if (nuevaCantidad <= producto.existencias) {
            producto.cantidad = nuevaCantidad;
            guardarCarrito();
            renderizarCarrito();
            mostrarToast(`Cantidad modificada: ${producto.descripcion} (x${Number(producto.cantidad)})`);
        } else {
            renderizarCarrito();
        }
    }
}



function vaciarCarrito() {
    if (confirm("¿Seguro que quieres vaciar todo el carrito?")) {
        carrito = [];
        guardarCarrito();
        renderizarCarrito();
        mostrarToast("Carrito vaciado");
    }
}

function finalizarCompra() {
    validarCarritoEnServidor().then(productosValidos => {
        if (!productosValidos || productosValidos.length === 0) {
            mostrarToast("El carrito está vacío o tiene productos sin stock.");
            return;
        }

        EnviarCarrito('ProcesarPedido.html', productosValidos);
    });
}


function validarCarritoEnServidor() {
    cargarCarrito();
    if (!carrito || carrito.length === 0) return Promise.resolve([]);

    return fetch("validarCarrito", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify(carrito)
    })
    .then(res => {
        if (!res.ok) {
            console.error("Error al validar el carrito");
            return [];
        }
        return res.json();
    })
    .then(productosValidos => {
        const eliminados = carrito.length - productosValidos.length;
        if (eliminados > 0 || productosValidos.some(p => p.valido === false)) {
            // Nada.
        }        
        
        carrito = productosValidos;
        guardarCarrito(productosValidos);
        return productosValidos;
    })
    .catch(error => {
        console.error("Fallo al contactar con el servidor:", error);
        return [];
    });
    
}

