function EnviarCarrito(url, valores) {
  fetch(url, {
      method: "POST",
      headers: {
          "Content-Type": "application/json; charset=utf-8"
      },
      body: JSON.stringify(valores)
  })
  .then(response => {
      if (!response.ok) throw new Error("Error en el servidor");
      return response.text(); 
  })
  .then(() => {
      localStorage.removeItem("mi-carrito-almacenado");
      window.location.href = "resguardo.jsp";
  })
  .catch(error => {
      console.error("Error al procesar el pedido:", error);
      mostrarToast("No se pudo procesar el pedido. Intenta más tarde.");
  });
}
