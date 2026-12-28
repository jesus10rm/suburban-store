class Cabecera extends HTMLElement {
    constructor() {
        super();
        this.innerHTML = `
        <div class="p-5 bg-primary text-white text-center bg-primary">
            <img class="logo" src="img/logo_white.png" alt="Logo">
            <h1>SubUrban</h1> 
        </div>
        `;
    }
}
window.customElements.define('mi-cabecera', Cabecera);

class Pie extends HTMLElement {
    constructor() {
        super();
        this.innerHTML = `
            <div class="mt-5 p-4 bg-dark text-white text-center">
                                &copy; 2025 - Jesús Rivera - 
                <a target="_blank" rel="noopener" class="text-white" href="https://github.com/jesus10rm">GitHub</a>
            </div>
        `;
    }
}
window.customElements.define('mi-pie', Pie);

class Menu extends HTMLElement {
    constructor() {
        super();

        fetch('comprobarSesion')
            .then(res => res.json())
            .then(data => {
                const logueado = data.logueado;
                const nombre = (data.nombre || 'amigo').replace(/[&<>"']/g, c => `&#${c.charCodeAt(0)};`);

                this.innerHTML = `
                    <nav class="navbar navbar-expand-sm bg-dark navbar-dark">
                        <div class="container-fluid">
                            <ul class="navbar-nav">
                                <li class="nav-item"><a class="nav-link" href="index.jsp">Inicio</a></li>
                                <li class="nav-item"><a class="nav-link" href="productos.jsp">Productos</a></li>
                                <li class="nav-item"><a class="nav-link" href="contacto.html">Contacto</a></li>
                                <li class="nav-item"><a class="nav-link" href="empresa.html">Empresa</a></li>
                                <li class="nav-item"><a class="nav-link" href="carrito.html">Carrito</a></li>
                                ${logueado ? `
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                            ${nombre}
                                        </a>
                                        <ul class="dropdown-menu dropdown-menu-dark">
                                            <li><a class="dropdown-item" href="opcionesUsuario.jsp">Tu perfil</a></li>
                                            <li>
                                                <form id="logoutForm" method="post" action="logout.html" class="oculto">
                                                    <input type="hidden" name="url" value="index.jsp">
                                                </form>
                                                <a class="dropdown-item" href="#" onclick="sessionStorage.removeItem('usuarioLogueado'); document.getElementById('logoutForm').submit(); return false;">Cerrar sesión</a>
                                            </li>
                                        </ul>
                                    </li>
                                ` : `
                                    <li class="nav-item"><a class="nav-link" href="loginUsuario.jsp">Iniciar Sesión</a></li>
                                `}
                            </ul>
                        </div>
                    </nav>
                `;
            })
            .catch(error => {
                console.error('Error al comprobar sesión:', error);
                this.innerHTML = `
                    <nav class="navbar navbar-expand-sm bg-dark navbar-dark">
                        <div class="container-fluid">
                            <ul class="navbar-nav">
                                <li class="nav-item"><a class="nav-link" href="index.jsp">Inicio</a></li>
                                <li class="nav-item"><a class="nav-link" href="productos.jsp">Productos</a></li>
                                <li class="nav-item"><a class="nav-link" href="contacto.html">Contacto</a></li>
                                <li class="nav-item"><a class="nav-link" href="empresa.html">Empresa</a></li>
                                <li class="nav-item"><a class="nav-link" href="carrito.html">Carrito</a></li>
                                <li class="nav-item"><a class="nav-link" href="loginUsuario.jsp">Iniciar Sesión</a></li>
                            </ul>
                        </div>
                    </nav>
                `;
            });
    }
}

window.customElements.define('mi-menu', Menu);


