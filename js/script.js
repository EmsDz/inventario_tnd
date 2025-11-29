function mostrarClave() {
    var input = document.getElementById("clave");
    if (input.type === "password") {
        input.type = "text";
    } else {
        input.type = "password";
    }
}
