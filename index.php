<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compresor de Imágenes</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(to right, #4A90E2, #50C9C3);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            flex-direction: column;
            text-align: center;
        }

        h2 {
            color: #fff;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            width: 400px;
        }

        input[type="file"] {
            display: none;
        }

        .custom-file-upload {
            display: block;
            background: #007BFF;
            color: white;
            padding: 12px;
            border-radius: 5px;
            cursor: pointer;
            text-align: center;
            margin-bottom: 15px;
            transition: 0.3s;
        }

        .custom-file-upload:hover {
            background: #0056b3;
        }

        button {
            border: none;
            padding: 12px;
            width: 100%;
            color: white;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        #btnIniciar {
            background: #28a745;
        }

        #btnIniciar:hover {
            background: #218838;
        }

        #btnCancelar {
            background: #dc3545;
            display: none;
        }

        #btnCancelar:hover {
            background: #c82333;
        }

        #estado {
            margin-top: 15px;
            color: #333;
            font-weight: bold;
        }

        #progresoContainer {
            width: 100%;
            background-color: #ddd;
            border-radius: 5px;
            margin-top: 15px;
            display: none;
        }

        #progresoBarra {
            width: 0%;
            height: 30px;
            background: linear-gradient(to right, #FFC107, #FF5722);
            text-align: center;
            line-height: 30px;
            color: white;
            font-weight: bold;
            border-radius: 5px;
            transition: 0.4s ease-in-out;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Compresor de Imágenes</h2>

        <label for="imagenes" class="custom-file-upload">📂 Seleccionar Imágenes</label>
        <input type="file" id="imagenes" name="imagenes[]" multiple required>

        <button id="btnIniciar" onclick="procesarImagenes()">🚀 Comprimir Imágenes</button>

        <div id="progresoContainer">
            <div id="progresoBarra">0%</div>
        </div>

        <p id="estado">0 imágenes comprimidas de 0</p>

        <button id="btnCancelar" onclick="cancelarProceso()">❌ Cancelar</button>
        
    </div>


    <script>
        let imagenes = [];
        let indice = 0;
        const bloque = 10; // Procesar de 10 en 10
        let totalImagenes = 0;
        let comprimidas = 0;
        let procesoCancelado = false;

        function procesarImagenes() {
            let input = document.getElementById("imagenes");
            if (input.files.length === 0) {
                alert("Selecciona imágenes primero.");
                return;
            }

            imagenes = [...input.files];
            totalImagenes = imagenes.length;
            comprimidas = 0;
            indice = 0;
            procesoCancelado = false;

            document.getElementById("estado").innerText = `0 imágenes comprimidas de ${totalImagenes}`;
            document.getElementById("progresoContainer").style.display = "block";
            document.getElementById("btnCancelar").style.display = "inline-block";
            actualizarProgreso();

            enviarLote();
        }

        function cancelarProceso() {
            procesoCancelado = true;
            document.getElementById("estado").innerText = `🚫 Proceso cancelado.`;
            document.getElementById("btnCancelar").style.display = "none";
            document.getElementById("progresoBarra").style.width = "0%";
            document.getElementById("progresoBarra").innerText = "0%";
        }

        function enviarLote() {
            if (procesoCancelado || indice >= imagenes.length) {
                document.getElementById("btnCancelar").style.display = "none";
                if (!procesoCancelado) {
                    document.getElementById("estado").innerText = `✅ Todas las imágenes han sido comprimidas.`;
                }
                return;
            }

            let formData = new FormData();
            for (let i = 0; i < bloque && (indice + i) < imagenes.length; i++) {
                formData.append("imagenes[]", imagenes[indice + i]);
            }

            fetch("procesar.php", {
                    method: "POST",
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (procesoCancelado) return;

                    comprimidas += bloque;
                    if (comprimidas > totalImagenes) comprimidas = totalImagenes;

                    document.getElementById("estado").innerText = `${comprimidas} imágenes comprimidas de ${totalImagenes}`;
                    actualizarProgreso();

                    indice += bloque;
                    enviarLote();
                })
                .catch(error => {
                    console.error("Error:", error);
                });
        }

        function actualizarProgreso() {
            let porcentaje = Math.round((comprimidas / totalImagenes) * 100);
            if (isNaN(porcentaje)) porcentaje = 0;
            document.getElementById("progresoBarra").style.width = porcentaje + "%";
            document.getElementById("progresoBarra").innerText = porcentaje + "%";
        }
    </script>
</body>

</html>