function cargarContenido(seccion) {
    const rutas = {
        'inicio': '../inicio.php',
        'usuarios': 'usuarios.php',
        'tareas': '../tareas/tareas.php',
        'proyectos': 'proyecto_gestion.php',
        'clientes': 'clientes.php'
    };

    const ruta = rutas[seccion];
    if (!ruta) return;

    fetch(ruta)
        .then(response => {
            if (!response.ok) throw new Error("Error en la carga");
            return response.text();
        })
        .then(html => {
            document.getElementById("contenido").innerHTML = html;
        })
        .catch(error => {
            document.getElementById("contenido").innerHTML = "<div class='alert alert-danger'>No se pudo cargar el contenido.</div>";
            console.error(error);
        });
}
