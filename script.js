function confirmarEliminacion(event) {
  event.preventDefault();
  const url = event.currentTarget.getAttribute("href");

  Swal.fire({
    title: "¿Estás seguro?",
    text: "Esta acción eliminará el activo permanentemente.",
    icon: "warning",
    showCancelButton: true,
    confirmButtonText: "Sí, eliminar",
    cancelButtonText: "Cancelar",
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = url;
    }
  });
}

function cerrarSesion() {
  Swal.fire({
    title: "¿Deseas cerrar sesión?",
    text: "Tu sesión actual se cerrará.",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#d33",
    cancelButtonColor: "#3085d6",
    confirmButtonText: "Sí, cerrar sesión",
    cancelButtonText: "Cancelar",
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = "logout.php";
    }
  });
}
