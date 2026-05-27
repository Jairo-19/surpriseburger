<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" href="{{ asset('imagenes/logo.webp') }}" type="image/xicon">
    <title>Error del servidor – SurpriseBurger</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Lobster&family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Passero+One&family=Open+Sans:wght@300..800&display=swap');
        body { font-family: "Open Sans", sans-serif; }
        h1, h2, h3 { font-family: "Passero One", cursive; }
    </style>
</head>
<body class="bg-[#e7f0f8] min-h-screen flex flex-col">

    <!-- Contenido del error -->
    <main class="flex-1 flex items-center justify-center px-4 py-16">
        <div class="bg-white rounded-2xl shadow-xl max-w-lg w-full p-10 text-center">
            <!-- Icono -->
            <div class="flex justify-center mb-6">
                <span class="text-7xl text-red-400">
                    <i class="bi bi-wifi-off"></i>
                </span>
            </div>

            <!-- Código de error -->
            <h1 class="text-6xl text-[#2d4a77] mb-2">500</h1>

            <!-- Título -->
            <h2 class="text-2xl text-[#2d4a77] mb-4">Error del servidor</h2>

            <!-- Descripción -->
            <p class="text-gray-600 mb-2 leading-relaxed">
                No hemos podido conectar con la base de datos o ha ocurrido un error interno.
            </p>
            <p class="text-gray-500 text-sm">
                Estamos trabajando para solucionarlo lo antes posible. Por favor, inténtalo de nuevo en unos minutos.
            </p>


        </div>
    </main>



</body>
</html>
