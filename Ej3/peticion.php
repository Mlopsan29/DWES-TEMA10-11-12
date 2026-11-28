<?php

$url = "http://localhost/Ej3/servicioProductos.php";

if (isset($_REQUEST['consultarGet'])) {
    if (isset($_REQUEST['nombre']) && $_REQUEST['nombre'] !== "") {
        $parametros = "?nombre=" . urlencode($_REQUEST['nombre']);
    } else {
        $parametros = "";
    }
    mostrarDatos($url, $parametros);
} else if (isset($_REQUEST['urlGet'])) {
    mostrarDatos($url, "");
} else if (isset($_REQUEST['insertarPost'])) {
    $datos = [
        "nombre" => $_REQUEST['nombre'],
        "precio" => $_REQUEST['precio'],
        "stock"  => $_REQUEST['stock']
    ];
    pideServicio($url, $datos, "POST");
} else if (isset($_REQUEST['actualizarPut'])) {
    $datos = [
        "nombre" => $_REQUEST['nombre'],
        "precio" => $_REQUEST['precio'],
        "stock"  => $_REQUEST['stock']
    ];
    pideServicio($url, $datos, "PUT");
} else if (isset($_REQUEST['urlPut'])) {
    $datos = [
        "nombre" => $_REQUEST['nombre'],
        "precio" => $_REQUEST['precio'],
        "stock"  => $_REQUEST['stock']
    ];
    pideServicio($url, $datos, "PUT");
} else if (isset($_REQUEST['borrarDelete'])) {
    $datos = [
        "nombre" => $_REQUEST['nombre']
    ];
    pideServicio($url, $datos, "DELETE");
}

function mostrarEstado($mensaje) {
    echo "<br>" . $mensaje;
}

function mostrarDatos($url, $parametros) {
    $opciones = [
        "http" => [
            "method"        => "GET",
            "ignore_errors" => true
        ]
    ];
    $contexto = stream_context_create($opciones);
    $data = file_get_contents($url . $parametros, false, $contexto);
    $respuesta = json_decode($data);

    if (is_array($respuesta) && count($respuesta) > 0) {
        echo "<table border='1'><tr><th>Nombre</th><th>Precio</th><th>Stock</th></tr>";
        foreach ($respuesta as $producto) {
            echo "<tr><td>" . $producto->nombre . "</td>";
            echo "<td>" . $producto->precio . "</td>";
            echo "<td>" . $producto->stock . "</td></tr>";
        }
        echo "</table>";
    } else {
        mostrarEstado("No se encontraron productos o hubo un error.");
    }

    echo "<a href='index.php'><h3>VOLVER A LA PÁGINA DE CONSULTAS</h3></a>";
}

function pideServicio($url, $datos, $metodo) {
    $opciones = [
        "http" => [
            "method"        => $metodo,
            "content"       => http_build_query($datos),
            "ignore_errors" => true
        ]
    ];

    $contexto = stream_context_create($opciones);
    $respuesta = file_get_contents($url, false, $contexto);

    if ($respuesta !== false) {
        mostrarEstado($respuesta);
    } else {
        mostrarEstado("Error al conectar con el servicio.");
    }

    echo "<a href='index.php'><h3>VOLVER A LA PÁGINA DE CONSULTAS</h3></a>";
}