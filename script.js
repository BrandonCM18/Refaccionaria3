var swiper = new Swiper(".mySwiper-1", {
    slidesPerView: 1,
    spaceBetween: 30,
    loop: true,
    pagination: {
        el: ".swiper-pagination",
        clickable:true,
    },
    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: "swiper-button-prev"
    }
 });

 var swiper = new Swiper(".mySwiper-2", {
    slidesPerView: 3,
    spaceBetween: 30,
    loop: true,
    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: "swiper-button-prev"
    },
    breakpoints : {
        0: {
            slidesPerView:1
        },
        520: {
            slidesPerView:2
        },
        950: {
            slidesPerView:3
        }
    }


 });

 // Carrito

const carrito = document.getElementById('carrito');
const elementos1 = document.getElementById('lista-1');
const elementos2 = document.getElementById('lista-2');
const elementos3 = document.getElementById('lista-3');
const lista = document.querySelector('#lista-carrito tbody');
const vaciarCarritoBtn = document.getElementById('vaciar-carrito');

// Arreglo para almacenar los productos en el carrito
let productosCarrito = [];

cargarEventListeners();

function cargarEventListeners() {
    elementos1.addEventListener('click', comprarElemento);
    elementos2.addEventListener('click', comprarElemento);
    elementos3.addEventListener('click', comprarElemento);
    carrito.addEventListener('click', eliminarElemento);
    vaciarCarritoBtn.addEventListener('click', vaciarCarrito);

    document.getElementById('finalizar-compra').addEventListener('click', finalizarCompra);

}

function comprarElemento(e) {
    e.preventDefault();
    if (e.target.classList.contains('agregar-carrito')) {
        const elemento = e.target.parentElement.parentElement;
        leerDatosElemento(elemento);
    }
}

function leerDatosElemento(elemento) {
    const infoElemento = {
        imagen: elemento.querySelector('img').src,
        titulo: elemento.querySelector('h3').textContent,
        precio: elemento.querySelector('.precio').textContent, // Asegúrate de que tenga la clase "precio"
        id: elemento.querySelector('a').getAttribute('data-id')
    };

    // Verifica si el producto ya está en el carrito
    const existe = productosCarrito.some(prod => prod.id === infoElemento.id);
    if (existe) {
        productosCarrito = productosCarrito.map(prod => {
            if (prod.id === infoElemento.id) {
                prod.cantidad++;
            }
            return prod;
        });
    } else {
        infoElemento.cantidad = 1;
        productosCarrito.push(infoElemento);
    }

    insertarCarrito();
}

function insertarCarrito() {
    // Limpia el carrito antes de redibujar
    lista.innerHTML = '';

    // Itera sobre los productos del carrito
    productosCarrito.forEach(producto => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>
                <img src="${producto.imagen}" width="100">
            </td>
            <td>${producto.titulo}</td>
            <td>${producto.cantidad}</td>
            <td>$${producto.precio}</td>
            <td>
                <a href="#" class="borrar" data-id="${producto.id}">X</a>
            </td>
        `;
        lista.appendChild(row);
    });
}

function eliminarElemento(e) {
    e.preventDefault();

    if (e.target.classList.contains('borrar')) {
        const elementoId = e.target.getAttribute('data-id');

        // Filtra los productos para eliminar el seleccionado
        productosCarrito = productosCarrito.filter(producto => producto.id !== elementoId);

        insertarCarrito();
    }
}

function vaciarCarrito() {
    productosCarrito = [];
    lista.innerHTML = '';
}

async function finalizarCompra() {
    if (productosCarrito.length === 0) {
        alert('El carrito está vacío. Agrega productos antes de finalizar la compra.');
        return;
    }

    try {
        const response = await fetch('procesarCompra.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ carrito: productosCarrito })
        });

        const result = await response.json();

        if (result.success) {
            alert('Compra realizada con éxito.');
            vaciarCarrito(); // Vacía el carrito en el frontend
            actualizarFrontendPostCompra(); // Actualiza la vista del usuario
        } else {
            alert('Hubo un error al procesar la compra: ' + result.message);
        }
    } catch (error) {
        console.error('Error al procesar la compra:', error);
        alert('Hubo un problema al procesar tu compra. Inténtalo más tarde.');
    }
}
