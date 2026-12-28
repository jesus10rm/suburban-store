class Cabecera extends HTMLElement {
    constructor() {
        super();
        this.innerHTML = `
        <div class="p-5 bg-primary text-white text-center bg-primary">
            <img class="logo" src="../img/logo_white.png" alt="Logo">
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
        this.innerHTML = `
            <nav class="navbar navbar-expand-sm bg-dark navbar-dark">
            <div class="container-fluid">
                <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link active" href="../control/Panel.php">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../control/ListarPedidos.php">Pedidos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../control/ListarProductos.php">Productos</a>
                </li>  
                <li class="nav-item">
                    <a class="nav-link" href="../control/ListarUsuarios.php">Usuarios</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../control/Logout.php">Cerrar Sesión</a>
                </li>
                </ul>
            </div>
            </nav>
        `;
    }
}
window.customElements.define('mi-menu', Menu);
