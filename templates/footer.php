<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BIKE STORE - UPDS</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        html, body {
            height: 100%;
            margin: 0;
        }
        
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        main {
            flex: 1;
        }
        
        footer {
            background-color: #f8f9fa;
            padding: 2rem 0;
            margin-top: auto;
            border-top: 1px solid #dee2e6;
            width: 100%;
        }
    </style>
</head>
<body>
    <!-- TU CONTENIDO PRINCIPAL AQUÍ -->
    <main>
        <!-- Tu contenido existente -->
    </main>

    <!-- FOOTER FIJO -->
    <footer>
        <div class="container text-center">
            <br>
            <h2>UPDS</h2>
            <h4>Universidad Privada Domingo Savio</h4>

            <a href="https://wa.me/59169073636?text=Hola,%20necesito%20una%20cuenta%20para%20el%20sistema%20Bike%20Store" 
                 class="whatsapp-link" target="_blank">
                   <br> 
                    <i class="fab fa-whatsapp"></i>                                
                    Contactanos
            </a>
            
        </div>
    </footer>

    <!-- Bootstrap JavaScript Libraries -->
    <script
        src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"
    ></script>

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
        integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
        crossorigin="anonymous"
    ></script>
        <br>
    <!--paginacion con tablas -->
        <script> 
            $(document).ready( function (){
                $("#tabla_id").DataTable({
                    "pageLength":3,
                    lengthMenu:[
                        [3,10,25,50],
                        [3,10,25,50]
                    ],
                    "language":{
                        "url":"https://cdn.datatables.net/plug-ins/2.3.4/i18n/es-ES.json"
                    }
                });
            });
        </script>
        <script>
            function borrar(id){
                Swal.fire({
                title: "Desea borrar el registo?",
                text: "No podras revertir esto!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Si, borrar!"
                }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                    title: "Borrado!",
                    text: "El registro ha sido borrado.",
                    icon: "success"
                    });
                 window.location="index.php?txtID= "+ id;
                }
                });
            }
        </script>

</body>
</html>