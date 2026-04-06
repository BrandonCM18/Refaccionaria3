<?php
session_start();  // Inicia la sesión

// Verifica si el usuario está logueado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: regis.html"); // Redirige a la página de login si no está logueado
    exit();
}

// Aquí iría el código para manejar la compra (actualizar el stock, registrar la compra, etc.)
// Lógica para manejar el carrito de compras
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['producto_id'])) {
    // Obtener el ID del producto y la cantidad
    $producto_id = $_POST['producto_id'];
    $cantidad = $_POST['cantidad'];
    $usuario_id = $_SESSION['usuario_id'];

    // Verificar si hay stock suficiente
    $stmt = $conexion->prepare("SELECT stock, precio FROM productos WHERE id = :producto_id");
    $stmt->bindParam(':producto_id', $producto_id);
    $stmt->execute();
    $producto = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($producto['stock'] >= $cantidad) {
        // Registrar la compra (pedidos y detalles de pedidos)
        try {
            $conexion->beginTransaction();
            
            // Insertar pedido
            $stmt = $conexion->prepare("INSERT INTO pedidos (id_usuario, fecha_pedido, total) VALUES (?, NOW(), ?)");
            $total = $producto['precio'] * $cantidad;  // Calcular el total
            $stmt->execute([$usuario_id, $total]);
            $pedido_id = $conexion->lastInsertId(); // Obtener el ID del pedido

            // Insertar detalles del pedido
            $stmt = $conexion->prepare("INSERT INTO detalle_pedidos (id_pedido, id_producto, cantidad, precio_unitario) VALUES (?, ?, ?, ?)");
            $stmt->execute([$pedido_id, $producto_id, $cantidad, $producto['precio']]);

            // Actualizar stock
            $stmt = $conexion->prepare("UPDATE productos SET stock = stock - ? WHERE id = ?");
            $stmt->execute([$cantidad, $producto_id]);

            $conexion->commit();
            echo "Compra realizada con éxito. Gracias por tu compra.";
        } catch (Exception $e) {
            $conexion->rollBack();
            echo "Error al realizar la compra: " . $e->getMessage();
        }
    } else {
        echo "No hay suficiente stock para realizar la compra.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css" />
    <link rel="stylesheet" href="style.css">
</head>



<body>

    <header class="header">

        <div class="menu container">

            <a href="#" class="logo">Refaccionaria</a>

            <input type="checkbox" id="menu"/>
            <label for="menu"><img src="images/menu.png" class="menu-icono" alt=""></label>
            <nav class="navbar">
                <ul>
                    <li><a href="#">Inicio</a></li>
                    <li><a href="#">Servicios</a></li>
                    <li><a href="#">Productos</a></li>
                    <li><a href="#">Contacto</a></li>
                </ul>
            </nav>

            <div>
                <ul>
                    <li class="submenu">
                        <img src="imagenesRefa/add-to-basket.png" id="img-carrito" alt="">
                        <div id="carrito">
                            <table id="lista-carrito">
                                <thead>
                                    <tr>
                                        <th>Imagen</th>
                                        <th>Nombre</th>
                                        <th>Precio</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                            <a href="#" id="vaciar-carrito" class="btn-3">Vaciar Carrito</a>
                            <a href="#" id="finalizar-compra" class="btn-3">Finalizar Compra</a>

                        </div>
                    </li>
                </ul>
            </div>
        </div>

        <div class="header-content container">

            <div class="swiper mySwiper-1">
                <div class="swiper-wrapper">

                    <div class="swiper-slide">

                        <div class="header-info">
                            <div class="header-txt">
                                <h1></h1>
                                <div class="prices">
                                    <p class="price-1">$350</p>
                                    <p class="price-2">$500</p>
                                </div>
                                <a href="#" class="agregar-carrito btn-3" data-id="149">Agregar al carrito</a>
                            </div>
                            <div class="header-img">
                                <img src="imagenesRefa/receptor.jpg" alt="">
                            </div>
                        </div>
                        
                    </div>

                    <div class="swiper-slide">

                        <div class="header-info">
                            <div class="header-txt">
                                <h1>UGREEN Soporte Celular Auto</h1>
                                <div class="prices">
                                    <p class="price-1">$500</p>
                                    <p class="price-2">$300</p>
                                </div>
                                <a href="#" class="agregar-carrito btn-3" data-id="150">Agregar al carrito</a>
                            </div>
                            <div class="header-img">
                                <img src="ImagenesRefa/Soporte1.jpg" alt="">
                            </div>
                        </div>
                        
                    </div>
                    
                    <div class="swiper-slide">
                        <div class="header-info">
                            <div class="header-txt">
                                <h1>HYIEAR Autoestéreo para Carro de 7 Pulgadas</h1>
                                <div class="prices">
                                    <p class="price-1">$580</p>
                                    <p class="price-2">$400</p>
                                </div>
                                <a href="#" class="agregar-carrito btn-3" data-id="151">Agregar al carrito</a>
                            </div>
                        </div>
                        <div class="header-img">
                            <img src="ImagenesRefa/estereo1.jpg" alt="">
                        </div>
                    </div>
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        
    </header>

    <hr>

    <section class="promos container" id="lista-1">

        <h2>Promociones</h2>

        <div class="categories">

            <div class="categorie">

                <div class="categorie-1">
                    <h3>MIRAGE 4 Llantas 205/55R16 91V MR-166</h3>
                    <div class="prices">
                        <p class="price-1">$4200</p>
                        <p class="precio">$3700</p>
                    </div>
                    <a href="#" class="agregar-carrito btn-3" data-id="1">Agregar al carrito</a>
                </div>
                <div class="categorie-img">
                    <img src="ImagenesRefa/Llantas1.jpg" alt="">
                </div>
            </div>

            <div class="categorie">

                <div class="categorie-1">
                    <h3>Meguiar's Oficial Ultimate Cera Rapida G200916 473ml</h3>
                    <div class="prices">
                        <p class="price-1">$320</p>
                        <p class="precio">$220</p>
                    </div>
                    <a href="#" class="agregar-carrito btn-3" data-id="2">Agregar al carrito</a>
                </div>
                <div class="categorie-img">
                    <img src="ImagenesRefa/Limpiador1.jpg" alt="">
                </div>
            </div>

            <div class="categorie">

                <div class="categorie-1">
                    <h3>AUTOFAST Faro LED para Moto</h3>
                    <div class="prices">
                        <p class="price-1">$350</p>
                        <p class="precio">$300</p>
                    </div>
                    <a href="#" class="agregar-carrito btn-3" data-id="3">Agregar al carrito</a>
                </div>
                <div class="categorie-img">
                    <img src="ImagenesRefa/Faros1.jpg" alt="">
                </div>
            </div>

            <div class="categorie">

                <div class="categorie-1">
                    <h3>Raganet, Gato Hidraulico con Capacidad de 2 Toneladas</h3>
                    <div class="prices">
                        <p class="price-1">$670</p>
                        <p class="precio">$550</p>
                    </div>
                    <a href="#" class="agregar-carrito btn-3" data-id="4">Agregar al carrito</a>
                </div>
                <div class="categorie-img">
                    <img src="ImagenesRefa/61MN55Y8urL._AC_SX679_.jpg" alt="">
                </div>
            </div>
        </div>
    </section>

    <hr>

    <section class="products container" id="lista-2">
        <h2>Nuevos productos</h2>
        <div class="swiper mySwiper-2">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Compresor1.jpg" alt="">
                        <div class="product-txt">
                            <h3>AstroAI Compresor de Aire Portatil para Auto 12V</h3>
                            <p>Compresor</p>
                            <p class="precio">$530</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="5">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Reorador1.jpg" alt="">
                        <div class="product-txt">
                            <h3>Líquido Reparador de Grietas en el Parabrisas del Coche</h3>
                            <p>Herramienta de Parabrisas Automotriz Multifuncional</p>
                            <p class="precio">$200</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="6">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Protector1.jpg" alt="">
                        <div class="product-txt">
                            <h3>Cubierta Protectora de Manija del Freno de Mano</h3>
                            <p>Para Civic Coupe Sedan 2006‑2011</p>
                            <p class="precio">$250</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="7">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Protector2.jpg" alt="">
                        <div class="product-txt">
                            <h3>Borde de la puerta Protector de visualización Guardia arañazos</h3>
                            <p>cotchgard 3 m precortada con Clear Invisible Universal coche camión, 5 Doors</p>
                            <p class="precio">$530</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="8">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </section>

    <hr>

    <section class="products container" id="lista-3">
        <h2>Filtros</h2>
        <div class="swiper mySwiper-2">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Filtros/Filtro de aire/Filtroaire1.jpg" alt="">
                        <div class="product-txt">
                            <h3>FRAM Extra Guard CA9997</h3>
                            <p>Filtro de aire</p>
                            <p class="precio">$275</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="9">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Filtros/Filtro de aire/Filtroaire2.jpg" alt="">
                        <div class="product-txt">
                            <h3>Mann C 27007</h3>
                            <p>Filtro de aire</p>
                            <p class="precio">$300</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="10">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Filtros/Filtro de aire/Filtroaire3.jpg" alt="">
                        <div class="product-txt">
                            <h3>K&N 33-2304 High-Flow Air Filter</h3>
                            <p>Filtro de aire</p>
                            <p class="precio">$95</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="11">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Filtros/Filtros de aceite/Filtroaceite1.jpg" alt="">
                        <div class="product-txt">
                            <h3>FRAM Tough Guard TG7317</h3>
                            <p>Calidad premium</p>
                            <p class="precio">$200</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="12">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Filtros/Filtros de aceite/Filtroaceite2.jpg" alt="">
                        <div class="product-txt">
                            <h3>Mann HU 816 X</h3>
                            <p>Calidad premium</p>
                            <p class="precio">$340</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="13">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Filtros/Filtros de aceite/Filtroaceite3.jpg" alt="">
                        <div class="product-txt">
                            <h3>K&N HP-1003 Premium Oil Filter</h3>
                            <p>Calidad premium</p>
                            <p class="precio">$430</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="14">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Filtros/Filtro de combustible/Filtrocombustible1.jpg" alt="">
                        <div class="product-txt">
                            <h3>FRAM G3 Universal Fuel Filter</h3>
                            <p>Calidad premium</p>
                            <p class="precio">$270</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="15">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Filtros/Filtro de combustible/Filtrocombustible2.jpg" alt="">
                        <div class="product-txt">
                            <h3>Mann WK 512/3</h3>
                            <p>Calidad premium</p>
                            <p class="precio">$300</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="16">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Filtros/Filtro de combustible/Filtrocombustible3.jpg" alt="">
                        <div class="product-txt">
                            <h3>K&N PF-1200 Performance Fuel Filter</h3>
                            <p>Calidad premium</p>
                            <p class="precio">$590</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="17">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Filtros/Filtro de cabina/Filtrocabina1.jpg" alt="">
                        <div class="product-txt">
                            <h3>FRAM Fresh Breeze CF10134</h3>
                            <p>Calidad premium</p>
                            <p class="precio">$330</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="18">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Filtros/Filtro de cabina/Filtrocabina2.jpg" alt="">
                        <div class="product-txt">
                            <h3>Mann CUK 2939</h3>
                            <p>Calidad premium</p>
                            <p class="precio">$600</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="19">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Filtros/Filtro de cabina/Filtrocabina3.jpg" alt="">
                        <div class="product-txt">
                            <h3>K&N VF2000 Cabin Air Filter</h3>
                            <p>Calidad premium</p>
                            <p class="precio">$840</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="20">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </section>

    <section class="products container" id="lista-4">
        <h2>Lubricantes y aceites</h2>
        <div class="swiper mySwiper-2">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Lubricantes y aceites/Aceite para motor/Aceitemotor1.jpg" alt="">
                        <div class="product-txt">
                            <h3>Mobil 1 Extended Performance 5W-30</h3>
                            <p>Aceite para motor</p>
                            <p class="precio">$1180</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="21">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Lubricantes y aceites/Aceite para motor/Aceitemotor2.jpg" alt="">
                        <div class="product-txt">
                            <h3>Castrol Edge 5W-40 Full Synthetic</h3>
                            <p>Aceite para motor</p>
                            <p class="precio">$1280</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="22">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Lubricantes y aceites/Aceite para motor/Aceitemotor3.jpg" alt="">
                        <div class="product-txt">
                            <h3>Valvoline Advanced Full Synthetic 5W-20</h3>
                            <p>Aceite para motor</p>
                            <p class="precio">$1100</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="23">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Lubricantes y aceites/Aceite para transmisiones/Aceitetransmision1.jpg" alt="">
                        <div class="product-txt">
                            <h3>Mobil 1 Synthetic ATF</h3>
                            <p>Aceite para transmision</p>
                            <p class="precio">$720</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="24">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Lubricantes y aceites/Aceite para transmisiones/Aceitetransmision2.jpg" alt="">
                        <div class="product-txt">
                            <h3>Castrol Transmax ATF Dex/Merc</h3>
                            <p>Aceite para transmision</p>
                            <p class="precio">$330</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="25">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Lubricantes y aceites/Aceite para transmisiones/Aceitetransmision3.jpg" alt="">
                        <div class="product-txt">
                            <h3>Valvoline Multi-Vehicle ATF</h3>
                            <p>Aceite para transmision</p>
                            <p class="precio">$2080</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="26">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Lubricantes y aceites/Grasa para rodamientos/Grasa1.jpg" alt="">
                        <div class="product-txt">
                            <h3>Mobil Grease XHP 222</h3>
                            <p>Grasa multiusos</p>
                            <p class="precio">$2780</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="27">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Lubricantes y aceites/Grasa para rodamientos/Grsa2.jpg" alt="">
                        <div class="product-txt">
                            <h3>Castrol LMX Lithium Complex Grease</h3>
                            <p>Grasa multiusos</p>
                            <p class="precio">$300</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="28">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Lubricantes y aceites/Grasa para rodamientos/Grasa3.jpg" alt="">
                        <div class="product-txt">
                            <h3>Valvoline SynPower Synthetic Grease</h3>
                            <p>Grasa multiusos</p>
                            <p class="precio">$720</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="29">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Lubricantes y aceites/Liquido para frenos/Liquido1.png" alt="">
                        <div class="product-txt">usti
                            <h3>Mobil Brake Fluid DOT 4</h3>
                            <p>Liquido para frenos</p>
                            <p class="precio">$250</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="30">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Lubricantes y aceites/Liquido para frenos/Liquido2.jpg" alt="">
                        <div class="product-txt">
                            <h3>Castrol React DOT 4</h3>
                            <p>Liquido para frenos</p>
                            <p class="precio">$1600</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="31">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Lubricantes y aceites/Liquido para frenos/Liquido3.jpg" alt="">
                        <div class="product-txt">
                            <h3>Valvoline Brake Fluid DOT 3/4</h3>
                            <p>Liquido para frenos</p>
                            <p class="precio">$420</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="32">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </section>

   <section class="products container" id="lista-5">
        <h2>Baterias</h2>
        <div class="swiper mySwiper-2">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Baterias/Bateria1.jpg" alt="">
                        <div class="product-txt">
                            <h3>LTH L-34-600</h3>
                            <p>Bateria automotriz</p>
                            <p class="precio">$3600</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="33">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Baterias/Bateria2.jpg" alt="">
                        <div class="product-txt">
                            <h3>LTH Deep Cycle DC31DT</h3>
                            <p>Bateria de ciclo profundo</p>
                            <p class="precio">$5300</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="34">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Baterias/Bateria3.jpg" alt="">
                        <div class="product-txt">
                            <h3>Optima RedTop 34/78</h3>
                            <p>Bateria automotriz</p>
                            <p class="precio">$8750</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="35">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Baterias/Bateria4.jpg" alt="">
                        <div class="product-txt">
                            <h3>Optima YellowTop D34</h3>
                            <p>Bateria de ciclo profundo</p>
                            <p class="precio">$6900</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="36">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Baterias/Bateria5.jpg" alt="">
                        <div class="product-txt">
                            <h3>Bosch S5 A13 AGM</h3>
                            <p>Bateria automotriz</p>
                            <p class="precio">$7000</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="37">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Baterias/Bateria6.jpg" alt="">
                        <div class="product-txt">
                            <h3>Bosch BLP5S Batería deportiva de iones de litio</h3>
                            <p>Bateria de ciclo profundo</p>
                            <p class="precio">$2200</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="38">Agregar al carrito</a>
                        </div>
                    </div>
                </div>                
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </section>

    <section class="products container" id="lista-6">
        <h2>Frenos</h2>
        <div class="swiper mySwiper-2">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Frenos/Pastillas de frenos/Pastillasfreno1.jpg" alt="">
                        <div class="product-txt">
                            <h3>Brembo P83024N</h3>
                            <p>Pastillas de frenos</p>
                            <p class="precio">$1080</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="39">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Frenos/Pastillas de frenos/Pastillasfreno2.jpg" alt="">
                        <div class="product-txt">
                            <h3>Akebono ProACT ACT787</h3>
                            <p>Pastillas de frenos</p>
                            <p class="precio">$1300</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="40">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Frenos/Pastillas de frenos/Pastillasfreno3.jpg" alt="">
                        <div class="product-txt">
                            <h3>Wagner ThermoQuiet QC465A</h3>
                            <p>Pastillas de frenos</p>
                            <p class="precio">$850</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="41">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Frenos/Discos de freno/Discosfreno.jpg" alt="">
                        <div class="product-txt">
                            <h3>Brembo UV Coated 09.A758.11.</h3>
                            <p>Discos de freno</p>
                            <p class="precio">$2800</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="42">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Frenos/Discos de freno/Discosfreno2.jpg" alt="">
                        <div class="product-txt">
                            <h3>Akebono ASP869A</h3>
                            <p>Discos de freno</p>
                            <p class="precio">$1600</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="43">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Frenos/Discos de freno/Discosfrenos3.jpg" alt="">
                        <div class="product-txt">
                            <h3>Wagner Freno BD125307</h3>
                            <p>Discos de freno</p>
                            <p class="precio">$1100</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="44">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Frenos/Cilindros de freno/Cilindrosfreno1.jpg" alt="">
                        <div class="product-txt">
                            <h3>Brembo M 10 031</h3>
                            <p>Cilindros de freno</p>
                            <p class="precio">$900</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="45">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </section>

    <section class="products container" id="lista-7">
        <h2>Suspension</h2>
        <div class="swiper mySwiper-2">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Suspension/Amortiguadores/Amortiguadores.jpg" alt="">
                        <div class="product-txt">
                            <h3>Monroe OESpectrum 37277</h3>
                            <p>Amortiguadores</p>
                            <p class="precio">$2440</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="46">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Suspension/Amortiguadores/Amortiguadores2.jpg" alt="">
                        <div class="product-txt">
                            <h3>KYB Excel-G 341448</h3>
                            <p>Amortiguadores</p>
                            <p class="precio">$3350</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="47">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Suspension/Amortiguadores/Amortiguadores3.jpg" alt="">
                        <div class="product-txt">
                            <h3>Bilstein 5100 Series 24-186742</h3>
                            <p>Amortiguadores</p>
                            <p class="precio">$4700</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="48">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Suspension/Resortes/Resortes1.jpg" alt="">
                        <div class="product-txt">
                            <h3>Monroe Quick-Strut Assembly 171661</h3>
                            <p>Resortes</p>
                            <p class="precio">$1850</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="49">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Suspension/Resortes/Resortes2.jpg" alt="">
                        <div class="product-txt">
                            <h3>KYB Shock & Spring Assembly SR4076</h3>
                            <p>Resortes</p>
                            <p class="precio">$630</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="50">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Suspension/Resortes/Resortes3.jpg" alt="">
                        <div class="product-txt">
                            <h3>Bilstein B6 Performance Spring Kit</h3>
                            <p>Resortes</p>
                            <p class="precio">$20000</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="51">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Suspension/Brazos de control/Brazoscontrol1.jpg" alt="">
                        <div class="product-txt">
                            <h3>Monroe Shocks & Struts Strut-Mate 902137 Soporte de suspensión</h3>
                            <p>Brazos de control</p>
                            <p class="precio">$740</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="52">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Suspension/Brazos de control/Brazoscontrol2.jpg" alt="">
                        <div class="product-txt">
                            <h3>KYB SM5180</h3>
                            <p>Brazos de control</p>
                            <p class="precio">$1480</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="53">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Suspension/Brazos de control/Brazoscontrol3.jpg" alt="">
                        <div class="product-txt">
                            <h3>Bilstein Control Arm Kit 47-263252</h3>
                            <p>Brazos de control</p>
                            <p class="precio">$16500</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="54">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Suspension/Rotulas/Rotulas1.jpg" alt="">
                        <div class="product-txt">
                            <h3>KYB JLB45</h3>
                            <p>Rotulas</p>
                            <p class="precio">$1250</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="55">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Suspension/Rotulas/Rotulas2.jpg" alt="">
                        <div class="product-txt">
                            <h3>febi bilstein 28356 rótula con tuerca de seguridad </h3>
                            <p>Rotulas</p>
                            <p class="precio">$1400</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="56">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </section>

    <section class="products container" id="lista-8">
        <h2>Sistemas de enfriamiento</h2>
        <div class="swiper mySwiper-2">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistemas de enfriamiento/Radiadores/Radiador1.jpg" alt="">
                        <div class="product-txt">
                            <h3>Denso 221-0507</h3>
                            <p>Radiador</p>
                            <p class="precio">$2400</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="57">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistemas de enfriamiento/Radiadores/Radiador2.jpg" alt="">
                        <div class="product-txt">
                            <h3>Mishimoto MMRAD-F2D-03</h3>
                            <p>Radiador de aluminio</p>
                            <p class="precio">$7300</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="58">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistemas de enfriamiento/Radiadores/Radiador3.jpg" alt="">
                        <div class="product-txt">
                            <h3> Spectra CU1193</h3>
                            <p>Radiador</p>
                            <p class="precio">$2800</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="59">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistemas de enfriamiento/Ventiladores electricos/Ventilador1.jpg" alt="">
                        <div class="product-txt">
                            <h3>Denso 471-5003</h3>
                            <p>Ventilador electrico</p>
                            <p class="precio">$9350</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="60">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistemas de enfriamiento/Ventiladores electricos/Ventilador2.jpg" alt="">
                        <div class="product-txt">
                            <h3>Mishimoto MMFAN-12</h3>
                            <p>Ventilador electrico</p>
                            <p class="precio">$2170</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="61">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistemas de enfriamiento/Termostatos/Termostato1.jpg" alt="">
                        <div class="product-txt">
                            <h3>Denso 150-2000</h3>
                            <p>Filtro de aceite</p>
                            <p class="precio">$250</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="62">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistemas de enfriamiento/Termostatos/Termostato2.jpg" alt="">
                        <div class="product-txt">
                            <h3>Mishimoto MMTS-F2D-03CL</h3>
                            <p>Termostato</p>
                            <p class="precio">$1550</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="63">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistemas de enfriamiento/Bomba de agua/Bomba1.webp" alt="">
                        <div class="product-txt">
                            <h3>Bomba De Agua Toyota Avanza Rush 1.5 Motor 3sz-ve 16v 07/15</h3>
                            <p>Bomba de agua</p>
                            <p class="precio">$550</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="64">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistemas de enfriamiento/Bomba de agua/Bomba2.webp" alt="">
                        <div class="product-txt">
                            <h3>Bomba De Agua Ford Mazda L4 2.0 L 2.3 L 2.5 L Dohc 16v 01/13</h3>
                            <p>Bomba de agua</p>
                            <p class="precio">$720</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="65">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistemas de enfriamiento/Bomba de agua/Bomba3.webp" alt="">
                        <div class="product-txt">
                            <h3>Bomba De Agua Vw Polo Lupo Cross Fox Saveiro Sport Van 1.6 L</h3>
                            <p>Bomba de agua</p>
                            <p class="precio">$585</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="66">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </section>

    <section class="products container" id="lista-9">
        <h2>Sistemas de encendido</h2>
        <div class="swiper mySwiper-2">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistemas de encendido/Bujias/Bujias1.jpg" alt="">
                        <div class="product-txt">
                            <h3>NGK (3764) bkr6eix-11 iridio IX Bujía, Laser Iridium IX (4 Pack)</h3>
                            <p>Bujias</p>
                            <p class="precio">$590</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="67">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistemas de encendido/Bujias/Bujias2.jpg" alt="">
                        <div class="product-txt">
                            <h3>Bosch 4417 Platinum Plus</h3>
                            <p>Bujia de platino</p>
                            <p class="precio">$250</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="68">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistemas de encendido/Bujias/Bujias3.jpg" alt="">
                        <div class="product-txt">
                            <h3>Denso Iridium TT 4504 (6 unidades)</h3>
                            <p>Bujias</p>
                            <p class="precio">$500</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="69">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistemas de encendido/Bobinas de encendido/Bobina1.jpg" alt="">
                        <div class="product-txt">   
                            <h3>NGK U6015</h3>
                            <p>Bobina de encendido</p>
                            <p class="precio">$2500</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="70">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistemas de encendido/Bobinas de encendido/Bobina2.jpg" alt="">
                        <div class="product-txt">
                            <h3>Bosch 0221504470</h3>
                            <p>Bobina de encendido</p>
                            <p class="precio">$1100</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="71">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistemas de encendido/Bobinas de encendido/Bobina3.jpg" alt="">
                        <div class="product-txt">
                            <h3>Denso 673-1309</h3>
                            <p>Bobina de encendido</p>
                            <p class="precio">$1650</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="72">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistemas de encendido/Cables de bujias/Cables1.jpg" alt="">
                        <div class="product-txt">
                            <h3>NGK RC-TE58</h3>
                            <p>Cables de bujias</p>
                            <p class="precio">$1910</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="73">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistemas de encendido/Cables de bujias/Cables2.jpg" alt="">
                        <div class="product-txt">
                            <h3>Bosch 09824</h3>
                            <p>Cables de bujias</p>
                            <p class="precio">$1850</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="74">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistemas de encendido/Cables de bujias/Cables3.jpg" alt="">
                        <div class="product-txt">
                            <h3>Denso 671-6258</h3>
                            <p>Cables de bujias</p>
                            <p class="precio">$950</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="75">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistemas de encendido/Distribuidores/Distribuidores1.jpg" alt="">
                        <div class="product-txt">
                            <h3>Tapa del distribuidor DR323 DR460 para Chevrolet Astro Blazer S10 G30 G20 G10 GMC Jimmy</h3>
                            <p>Distribuidor</p>
                            <p class="precio">$250</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="76">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistemas de encendido/Distribuidores/Distribuidores2.jpg" alt="">
                        <div class="product-txt">
                            <h3>Bosch 04170</h3>
                            <p>Distribuidor</p>
                            <p class="precio">$310</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="77">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </section>

    <section class="products container" id="lista-10">
        <h2>Sistemas de escape</h2>
        <div class="swiper mySwiper-2">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistemas de escape/Silenciadores/Silenciador1.jpg" alt="">
                        <div class="product-txt">
                            <h3>Walker Quiet-Flow 21577</h3>
                            <p>Silenciador</p>  
                            <p class="precio">$2500</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="78">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistemas de escape/Silenciadores/Silenciador2.jpg" alt="">
                        <div class="product-txt">
                            <h3>MagnaFlow Performance 10416</h3>
                            <p>Silenciador</p>
                            <p class="precio">$2200</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="79">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistemas de escape/Silenciadores/Silenciador3.jpg" alt="">
                        <div class="product-txt">
                            <h3>Borla XR-1 40085</h3>
                            <p>Silenciador</p>
                            <p class="precio">$2990</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="80">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistemas de escape/Catalizadores/Catalizador1.jpg" alt="">
                        <div class="product-txt">
                            <h3>Walker 81767 CalCat Convertidor catalítico</h3>
                            <p>Catalizador</p>
                            <p class="precio">$15350</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="81">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistemas de escape/Catalizadores/Catalizador2.jpg" alt="">
                        <div class="product-txt">
                            <h3>MagnaFlow Exhaust Products MagnaFlow - Convertidor catalítico universal de grado HM federal/EPA 99306HM</h3>
                            <p>Catalizador</p>
                            <p class="precio">$4800</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="82">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistemas de escape/Catalizadores/Catalizador3.jpg" alt="">
                        <div class="product-txt">
                            <h3>Borla 140085 Cat-Back Sistema de escape (40085)</h3>
                            <p>Catalizador</p>
                            <p class="precio">$4270</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="83">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistemas de escape/Tubos de escape/Escape1.jpg" alt="">
                        <div class="product-txt">
                            <h3>Walker 52251 Tubo de escape para Nissan Sentra</h3>
                            <p>Tubo de escape</p>
                            <p class="precio">$1650</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="84">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistemas de escape/Tubos de escape/Escape2.jpg" alt="">
                        <div class="product-txt">
                            <h3>MagnaFlow Performance Exhaust Tru-X Crossover X-Pipe 10791: 2.5"/2.5" entrada/salida, acero inoxidable</h3>
                            <p>Tubo de escape</p>
                            <p class="precio">$3630</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="85">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistemas de escape/Tubos de escape/Escape3.jpg" alt="">
                        <div class="product-txt">
                            <h3>Borla 140616</h3>
                            <p>Tubo de escape</p>
                            <p class="precio">$1430</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="86">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistemas de escape/Soporte de escape/Soporte1.jpg" alt="">
                        <div class="product-txt">
                            <h3>Walker 36272</h3>
                            <p>Soporte de escape</p>
                            <p class="precio">$230</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="87">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </section>

    <section class="products container" id="lista-11">
        <h2>Sistema electrico</h2>
        <div class="swiper mySwiper-2">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistema electrico/Alternadores/Alternador1.webp" alt="">
                        <div class="product-txt">
                            <h3>ALTERNADOR VW SEDAN ORIGINAL BOSCH</h3>
                            <p>Alternador</p>
                            <p class="precio">$4000</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="88">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistema electrico/Alternadores/Alternador2.jpg" alt="">
                        <div class="product-txt">
                            <h3>Denso (210-0766) Alternador</h3>
                            <p>Alternador</p>
                            <p class="precio">$6500</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="89">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistema electrico/Alternadores/Alternador3.jpg" alt="">
                        <div class="product-txt">
                            <h3>Valeo 849133</h3>
                            <p>Alternador</p>
                            <p class="precio">$4430</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="90">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistema electrico/Motores de arranque/Arranque1.jpg" alt="">
                        <div class="product-txt">
                            <h3>Motor de arranque para Bosch Perkins 103-15 404-C22 403D 404-15 12V 2.0kw 9 dientes</h3>
                            <p>Motor de arranque</p>
                            <p class="precio">$3280</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="91">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistema electrico/Motores de arranque/Arranque2.webp" alt="">
                        <div class="product-txt">
                            <h3>Denso 280-0154</h3>
                            <p>Motor de arranque</p>
                            <p class="precio">$4200</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="92">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistema electrico/Fusibles y reles/Rele1.jpg" alt="">
                        <div class="product-txt">
                            <h3>BOSCH 0332019801 Mini Relé Abierto Normal - 5 Pines, 12 V, 30 A - Individual</h3>
                            <p>Rele de arranque</p>
                            <p class="precio">$700</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="93">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistema electrico/Fusibles y reles/Rele2.jpg" alt="">
                        <div class="product-txt">
                            <h3>Denso Relé - 567-0004</h3>
                            <p>Rele de arranque</p>
                            <p class="precio">$285</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="94">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistema electrico/Regulador de voltaje/Regulador1.jpg" alt="">
                        <div class="product-txt">
                            <h3>CHICIRIS F00M145225, Regulador de alternador Negro para vehículo</h3>
                            <p>Regulador de alternador</p>
                            <p class="precio">$560</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="95">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistema electrico/Fusibles y reles/Rele3.jpg" alt="">
                        <div class="product-txt">
                            <h3>Relé de múltiples usos 90987-02027 A/C compresor ventilador relé para Toyota OEM 90080-87026, 90987-02028 Denso 156700-2870, 156700-2840 relés CA 4 pines azul</h3>
                            <p>Rele multiusos</p>
                            <p class="precio">$300</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="96">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Sistema electrico/Regulador de voltaje/Regulador2.jpg" alt="">
                        <div class="product-txt">
                            <h3>Valeo 439602 Alternador OEM compatible con BMW X5 4.8L 2007-2010</h3>
                            <p>Alternador</p>
                            <p class="precio">$9800</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="97">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </section>

    <section class="products container" id="lista-12">
        <h2>Accesorios</h2>
        <div class="swiper mySwiper-2">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Accesorios/Tapetes1.webp" alt="">
                        <div class="product-txt">
                            <h3>Tapetes Weathertech Seat Ateca 2017-2020 - 1ra+2da Filas</h3>
                            <p>Tapetes</p>
                            <p class="precio">$5800</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="98">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Accesorios/Protectorasiento1.jpg" alt="">
                        <div class="product-txt">
                            <h3>WeatherTech Protector de asiento de coche infantil, color marrón</h3>
                            <p>Protector de asiento</p>
                            <p class="precio">$2500</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="99">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Accesorios/Deflectores1.jpg" alt="">
                        <div class="product-txt">
                            <h3>WeatherTech Deflectores de ventana lateral para recogida/recogida/recogida - par delantero</h3>
                            <p>Deflectores de ventana</p>
                            <p class="precio">$1630</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="100">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Accesorios/Cubreasientos1.jpg" alt="">
                        <div class="product-txt">
                            <h3>WeatherTech 40827 Cargo Liner</h3>
                            <p>Cubreasiento trasero</p>
                            <p class="precio">$2999</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="101">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Accesorios/Limpiador1.jpg" alt="">
                        <div class="product-txt">
                            <h3>Armor All Cleaning Wipes</h3>
                            <p>Limpiador para interiores</p>
                            <p class="precio">$320</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="102">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Accesorios/Limpiador2.jpg" alt="">
                        <div class="product-txt">
                            <h3>Armor All, Protector Original en Spray, 473 ml, Blanco</h3>
                            <p>Protector para plasticos</p>
                            <p class="precio">$145</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="103">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Accesorios/Tapetes2.jpg" alt="">
                        <div class="product-txt">
                            <h3>Armor All, 3 Piezas, Negro</h3>
                            <p>Tapetes para carro</p>
                            <p class="precio">$910</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="104">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Accesorios/Desodorizante1.jpg" alt="">
                        <div class="product-txt">
                            <h3>Armor All Air Freshener 6 pack</h3>
                            <p>Desodoriznate</p>
                            <p class="precio">$1115</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="105">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Accesorios/Espejo1.jpg" alt="">
                        <div class="product-txt">
                            <h3>Kool Vue - Espejo Lateral compatible con Ford Expedition 2007-2011 con luz de señal de vidrio plegable manual con textura de memoria, color negro con luz de charco</h3>
                            <p>Espejo retrovisor</p>
                            <p class="precio">$1500</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="106">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Accesorios/Espejo2.jpg" alt="">
                        <div class="product-txt">
                            <h3>Kool-Vue Espejo compatible con Acura TL 2009-2014 lado del pasajero con calefacción, plegado manual, luz de señal en la carcasa</h3>
                            <p>Espejo retrovisor</p>
                            <p class="precio">$6525</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="107">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </section>

    <section class="products container" id="lista-13">
        <h2>Neumaticos y rines</h2>
        <div class="swiper mySwiper-2">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Neumaticos y rines/Neumaticos/Llantas1.webp" alt="">
                        <div class="product-txt">
                            <h3>Llanta Michelin Pilot Sport 4 S 245/30R20 90 Y</h3>
                            <p>Neumatico de verano</p>
                            <p class="precio">$9999</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="108">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Neumaticos y rines/Neumaticos/Llanras2.webp" alt="">
                        <div class="product-txt">
                            <h3>Michelin X-Ice Snow</h3>
                            <p>Neumatico para invierno</p>
                            <p class="precio">$11920</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="109">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Neumaticos y rines/Neumaticos/Llantas3.webp" alt="">
                        <div class="product-txt">
                            <h3>Llanta 265/65 R17 MICHELIN DEFENDER LTX M/S 2 116T</h3>
                            <p>Neumatico todoterreno</p>
                            <p class="precio">$6320</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="110">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Neumaticos y rines/Neumaticos/Llantas4.png" alt="">
                        <div class="product-txt">
                            <h3>Paquete De 4 Llantas 205/55 R16 Michelin Energy Xm2+ 91V</h3>
                            <p>Neumatico para ciudad</p>
                            <p class="precio">$11950</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="111">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Neumaticos y rines/Neumaticos/Llantas5.webp" alt="">
                        <div class="product-txt">
                            <h3>BRIDGESTONE DUELER A/T REVO 3 265/65R17 110T</h3>
                            <p>Neumatico todoterreno</p>
                            <p class="precio">$8000</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="112">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Neumaticos y rines/Neumaticos/Llantas6.webp" alt="">
                        <div class="product-txt">
                            <h3>Kit de 4 llantas Bridgestone Turanza T005 P 205/60R16 92 H</h3>
                            <p>Neumatico para turismo</p>
                            <p class="precio">$10400</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="113">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Neumaticos y rines/Neumaticos/Llantas7.webp" alt="">
                        <div class="product-txt">
                            <h3>Llanta 225/40 R18 BRIDGESTONE POTENZA RE97AS 92H</h3>
                            <p>Neumaticos de verano</p>
                            <p class="precio">$3650</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="114">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Neumaticos y rines/Rines/Rin1.webp" alt="">
                        <div class="product-txt">
                            <h3>Rueda de plata Enkei RPF1 17x8 5x112 45 mm - 3797804445SP-</h3>
                            <p>Rin deportivo</p>
                            <p class="precio">$5560</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="115">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Neumaticos y rines/Rines/Rin2.webp" alt="">
                        <div class="product-txt">
                            <h3>Ruedas de pintura negra 18x8 +45 Enkei RAIJIN 5x112 (juego de 4)</h3>
                            <p>Rin de lujo</p>
                            <p class="precio">$20100</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="116">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Neumaticos y rines/Rines/Rin3.webp" alt="">
                        <div class="product-txt">
                            <h3>Juego de 4 ENKEI Genuinos RS05RR 19x9.5 +45 5x114.3 MDG de Japón</h3>
                            <p>Rin todoterreno</p>
                            <p class="precio">$43000</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="117">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Neumaticos y rines/Rines/Rin4.webp" alt="">
                        <div class="product-txt">
                            <h3>Ruedas de pintura Enkei COMPE 4x100 15x7 +38 Gunmetal (Juego de 4)</h3>
                            <p>Rin clasico</p>
                            <p class="precio">$15000</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="118">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </section>

    <section class="products container" id="lista-14">
        <h2>Transmisiones</h2>
        <div class="swiper mySwiper-2">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Transmisiones/Transmision1.webp" alt="">
                        <div class="product-txt">
                            <h3>Caja De Transmision Automatica Original Para Nissan Sentra</h3>
                            <p>Transmision automatica</p>
                            <p class="precio">$2580</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="119">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Transmisiones/Transmision2.webp" alt="">
                        <div class="product-txt">
                            <h3>Caja De Velocidades Cvt Automática Original Nissan</h3>
                            <p>Transmision automatica</p>
                            <p class="precio">$31800</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="120">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Transmisiones/Transmision3.webp" alt="">
                        <div class="product-txt">
                            <h3>Transmisión Automatica Cvt Original Para Nissan Versa</h3>
                            <p>Transmision automatica</p>
                            <p class="precio">$25800</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="121">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Transmisiones/Transmision4.webp" alt="">
                        <div class="product-txt">
                            <h3>Caja De Transmision Cvt Original Para Nissan Versa Note</h3>
                            <p>Transmision manual</p>
                            <p class="precio">$45000</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="122">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Transmisiones/Transmision5.webp" alt="">
                        <div class="product-txt">
                            <h3>Caja Transmision Automatica Suburban 4wd 2015</h3>
                            <p>Transmision automatica</p>
                            <p class="precio">$136000</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="123">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Transmisiones/Transmision6.webp" alt="">
                        <div class="product-txt">
                            <h3>Transmision Automatica Ford Mustang 2.3 2016 2017 2018 2019</h3>
                            <p>Transmision automatica</p>
                            <p class="precio">$62700</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="124">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Transmisiones/Transmision7.webp" alt="">
                        <div class="product-txt">
                            <h3>Transmisión Estándar Original Tsuru 2004-2017 Nissan</h3>
                            <p>Transmision estandar</p>
                            <p class="precio">$17800</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="125">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </section>

    <section class="products container" id="lista-15">
        <h2>Repuestos de motor</h2>
        <div class="swiper mySwiper-2">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Repuestos de motor/Pistones1.webp" alt="">
                        <div class="product-txt">
                            <h3>Juego de pistones Mahle Pistons 930221625 Ls7 Powerpak F/T 4.125 orificio</h3>
                            <p>Pistones</p>
                            <p class="precio">$15600</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="126">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Repuestos de motor/Banda1.webp" alt="">
                        <div class="product-txt">
                            <h3>Banda Distribucion Gates Vw Crafter 2.0l Tdi 2015 2016 2017</h3>
                            <p>Banda de distribucion</p>
                            <p class="precio">$1350</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="127">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Repuestos de motor/Varilla1.webp" alt="">
                        <div class="product-txt">
                            <h3>Varilla de conexión MAHLE Clevite + kit de rodamientos principales para Chevy SB 400 CB663P MS1038P</h3>
                            <p>Varilla de conexion</p>
                            <p class="precio">$3000</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="128">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Repuestos de motor/Cojinetes1.jpg" alt="">
                        <div class="product-txt">
                            <h3>Clevite 77 CB-743P-30 Par de cojinetes de biela del motor</h3>
                            <p>Biela del motor</p>
                            <p class="precio">$250</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="129">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Repuestos de motor/Cojinetes2.jpg" alt="">
                        <div class="product-txt">
                            <h3>Clevite 77 MS-909HX Engine Crankshaft Main Bearing Set</h3>
                            <p>Juego de rodamientos</p>
                            <p class="precio">$1880</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="130">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Repuestos de motor/Pistones2.jpg" alt="">
                        <div class="product-txt">
                            <h3>Mahle/Clevite Rod y Kit de rodamiento principal para motores 4.8 5.3 6.0 LS</h3>
                            <p>Rodamientos de rodillos</p>
                            <p class="precio">$1600</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="131">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Repuestos de motor/Juntasmontaje1.jpg" alt="">
                        <div class="product-txt">
                            <h3>MAHLE Juego de juntas de montaje del turbocompresor GS33656 original</h3>
                            <p>Juntas de montaje</p>
                            <p class="precio">$300</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="132">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Repuestos de motor/Empaques1.jpg" alt="">
                        <div class="product-txt">
                            <h3>Fel-Pro HS 26192 PT-3 juego de juntas de culata</h3>
                            <p>Empaques de culata</p>
                            <p class="precio">$4800</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="133">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Repuestos de motor/Empaques2.jpg" alt="">
                        <div class="product-txt">
                            <h3>FEL-PRO OS 30693 R Juego de juntas de aceite para motor</h3>
                            <p>Empaques para carter</p>
                            <p class="precio">$1100</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="134">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Repuestos de motor/Juntas1.jpg" alt="">
                        <div class="product-txt">
                            <h3>FEL-PRO MS 98003 T Juego de juntas de colector de admisión</h3>
                            <p>Juego de juntas</p>
                            <p class="precio">$2080</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="135">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Repuestos de motor/Juntas2.jpg" alt="">
                        <div class="product-txt">
                            <h3>FEL-PRO 260-1558 Kit de juntas</h3>
                            <p>Juego de juntas</p>
                            <p class="precio">$2000</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="136">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </section>

    <section class="products container" id="lista-16">
        <h2>Quimicos y aditivos</h2>
        <div class="swiper mySwiper-2">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Quimicos y aditivos/Limpiador1.jpg" alt="">
                        <div class="product-txt">
                            <h3>Chevron Techron Concentrate Plus Fuel System Cleaner - 20 oz</h3>
                            <p>Limpiador de inyectores</p>
                            <p class="precio">$870</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="137">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Quimicos y aditivos/Aditivo1.jpg" alt="">
                        <div class="product-txt">
                            <h3>TECHRON 266711163 Limpiador de Sistema de Combustible de Alto kilometraje, 1 Paquete</h3>
                            <p>Aditivo para motor</p>
                            <p class="precio">$780</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="138">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Quimicos y aditivos/Limpiador2.jpg" alt="">
                        <div class="product-txt">
                            <h3>Chevron Techron Concentrate Plus Fuel System Cleaner - 20 oz</h3>
                            <p>Limpiador del sistema completo</p>
                            <p class="precio">$870</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="139">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Quimicos y aditivos/Aditivo2.jpg" alt="">
                        <div class="product-txt">
                            <h3>Chevron Techron Concentrate Plus Fuel System Cleaner - 20 oz</h3>
                            <p>Aditivo para diesel</p>
                            <p class="precio">$870</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="140">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Quimicos y aditivos/Limpiador3.jpg" alt="">
                        <div class="product-txt">
                            <h3>Lucas Oil 30020 Tratamiento de Combustible y Limpiador de Inyectores</h3>
                            <p>Limpiador de inyectores</p>
                            <p class="precio">$200</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="141">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Quimicos y aditivos/Estabilizador1.jpg" alt="">
                        <div class="product-txt">
                            <h3>Lucas 10001 Heavy Duty Oil Stabilizer - 32 oz</h3>
                            <p>Estabilizador de aceite</p>
                            <p class="precio">$420</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="142">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Quimicos y aditivos/Aditivo3.jpg" alt="">
                        <div class="product-txt">
                            <h3>Lucas 10009 Transmission Fix 24 oz</h3>
                            <p>Aditivo para transmision</p>
                            <p class="precio">$950</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="143">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Quimicos y aditivos/Aditivo4.jpg" alt="">
                        <div class="product-txt">
                            <h3>Lucas 10001 Heavy Duty Oil Stabilizer - 32 oz</h3>
                            <p>Estabilizador de aceite</p>
                            <p class="precio">$420</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="144">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Quimicos y aditivos/Sellador1.jpg" alt="">
                        <div class="product-txt">
                            <h3>Rislone, Aluminio Liquido Sellador de Fugas del Radiador Cont. Neto 375mL</h3>
                            <p>Sellador de radiadores</p>
                            <p class="precio">$300</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="145">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Quimicos y aditivos/Sellador2.jpg" alt="">
                        <div class="product-txt">
                            <h3>Bar's Leaks Junta de Cabeza de Sello de Bloque</h3>
                            <p>Sello de bloque</p>
                            <p class="precio">$570</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="146">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Quimicos y aditivos/Sellador3.jpg" alt="">
                        <div class="product-txt">
                            <h3>Rislone, Sellador de Fugas Triple, Motor, Transmision, Direccion Hidraulica Cont. Neto 325ml</h3>
                            <p>Sellador de fugas</p>
                            <p class="precio">$200</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="147">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="product">
                        <img src="ImagenesRefa/Quimicos y aditivos/Aditivo5.jpg" alt="">
                        <div class="product-txt">
                            <h3>Aceite de Motor Stop Leak, Gris, Paquete de 1</h3>
                            <p>Aditivo para motor</p>
                            <p class="precio">$210</p>
                            <a href="#" class="agregar-carrito btn-3" data-id="148">Agregar al carrito</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </section>

    <footer class="footer container">

        <div class="link">

            <h3>Lorem</h3>

            <ul>
                <li><a href="#">Lorem</a></li>
                <li><a href="#">Lorem</a></li>
                <li><a href="#">Lorem</a></li>
                <li><a href="#">Lorem</a></li>
            </ul>
        </div>

        div class="link">

            <h3>Lorem</h3>

            <ul>
                <li><a href="#">Lorem</a></li>
                <li><a href="#">Lorem</a></li>
                <li><a href="#">Lorem</a></li>
                <li><a href="#">Lorem</a></li>
            </ul>
        </div>

        div class="link">

            <h3>Lorem</h3>

            <ul>
                <li><a href="#">Lorem</a></li>
                <li><a href="#">Lorem</a></li>
                <li><a href="#">Lorem</a></li>
                <li><a href="#">Lorem</a></li>
            </ul>
        </div>

        div class="link">

            <h3>Lorem</h3>

            <ul>
                <li><a href="#">Lorem</a></li>
                <li><a href="#">Lorem</a></li>
                <li><a href="#">Lorem</a></li>
                <li><a href="#">Lorem</a></li>
            </ul>
        </div>

        div class="link">

            <h3>Lorem</h3>

            <p>
                Lorem ipsum dolor sit, amet consectetur adipisicing elit. 
                Accusantium nostrum earum quasi 
            </p>
        </div>

    </footer>


    <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>

    <script src="script.js"></script>
</body>

</html> 