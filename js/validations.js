import { getProductById } from "./request.js";

export function validateCodigo(codigo) {
    if (codigo === "") {
        alert("El código del producto no puede estar en blanco.");
        return false;
    };
    if (!/^(?=.*[a-zA-Z])(?=.*\d)[a-zA-Z\d]+$/.test(codigo)) {
        alert("El código del producto debe contener letras y números.");
        return false;
    };
    if (codigo.length < 5 || codigo.length > 15) {
        alert("El código del producto debe tener entre 5 y 15 caracteres.");
        return false;
    };

    return new Promise((resolve) => {
        getProductById(codigo, (data)=>{
            if (data) {
                alert("El código del producto ya está registrado.");
                resolve(false);
            } else {
                resolve(true);
            };
        });
    });
};
export function validateNombre(nombre) {
    if (nombre === "") {
        alert("El nombre del producto no puede estar en blanco.");
        return false;
    };
    if (nombre.length < 2 || nombre.length > 50) {
        alert("El nombre del producto debe tener entre 2 y 50 caracteres.");
        return false;
    };
    return true;
};
export function validatePrecio(precio) {
    if (precio === "") {
        alert("El precio del producto no puede estar en blanco.");
        return false;
    };
    if (!/^\d+(\.\d{1,2})?$/.test(precio)) {
        alert("El precio del producto debe ser un número positivo con hasta dos decimales.");
        return false;
    };
    return true;
};
export function validateMaterial(materialesSeleccionados) {
    if (materialesSeleccionados.length < 2) {
        alert("Debe seleccionar al menos dos materiales para el producto.");
        return false;
    };
    return true;
};
export function validateBodega(bodega) {
    if (bodega === "") {
        alert("Debe seleccionar una bodega.");
        return false;
    };
    return true;
};
export function validateSucursal(sucursal) {
    if (sucursal === "") {
        alert("Debe seleccionar una sucursal para la bodega seleccionada.");
        return false;
    };
    return true;
};
export function validateMoneda(moneda) {
    if (moneda === "") {
        alert("Debe seleccionar una moneda para el producto.");
        return false;
    };
    return true;
}
export function validateDescripcion(descripcion) {
    if (descripcion === "") {
        alert("La descripción del producto no puede estar en blanco.");
        return false;
    }
    if (descripcion.length < 10 || descripcion.length > 10000) {
        alert("La descripción del producto debe tener entre 10 y 1000 caracteres.");
        return false;
    }
    return true;
}