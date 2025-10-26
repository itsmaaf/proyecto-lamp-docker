document.getElementById("userForm").addEventListener("submit", function(event) {
    const nombre = document.getElementById("nombre").value.trim();

    if (nombre === "") {
        alert("Por favor, ingresa un nombre válido.");
        event.preventDefault();
    } else {
        alert("Usuario agregado correctamente.");
    }
});

