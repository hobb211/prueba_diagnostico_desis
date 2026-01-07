export function fetchSelectOptions(endpoint,callback) {
    const xhr = new XMLHttpRequest();
    xhr.open('GET', endpoint, true);
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4) {
            if (xhr.status === 200) {
                const data = JSON.parse(xhr.responseText);
                callback(data);
            } else {
                console.error('Error al acceder al endpoint ' + endpoint);
            };
        };
    };
    xhr.send();
};

export function getProductById(codigoProducto, callback){
    const xhr = new XMLHttpRequest();
    xhr.open('GET', `php/producto.php?codigo_producto=${codigoProducto}`, true);
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4) {
            if (xhr.status === 200) {
                const data = JSON.parse(xhr.responseText);
                callback(data);
            } else {
                console.error('Error, al solicitar el producto '+ codigoProducto + ' al endpoint producto.php');
            }
        }
    }
    xhr.send();
}

export function createProduct(){
    const form = document.getElementById('product-form');
    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'php/producto.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4) {
            const res = JSON.parse(xhr.responseText);
            if (xhr.status === 201) {
                alert('Producto guardado correctamente');
                form.reset();
            } else {
                if (res && res.errores) {
                    alert('Errores al guardar el producto:\n' + JSON.stringify(res.errores));
                } else {
                    alert(res.error);
                }
            }
        }
    };
    xhr.send(new URLSearchParams(new FormData(form)).toString());
}