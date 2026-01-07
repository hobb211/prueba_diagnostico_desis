import * as validations from './validations.js';
import * as request from './request.js';

function addOptionsToSelect(select, value, text) {
    const option = document.createElement('option');
    option.value = value;
    option.textContent = text;
    select.appendChild(option);
}

function populateSelects(selectId, endpoint){
    const select = document.getElementById(selectId);
    request.fetchSelectOptions(endpoint, function(data) {
        data.forEach(item => {
            addOptionsToSelect(select, item.id, item.nombre? item.nombre : item.codigo);
        });
    });
}

function validateById(id, callback) {
    const value = document.getElementById(id).value.trim();
    return callback(value);
}

populateSelects('select-moneda', 'php/moneda.php');
populateSelects('select-bodega', 'php/bodega.php');

const selectBodega = document.getElementById('select-bodega');
selectBodega.addEventListener('change', function() {
    const selectSucursal = document.getElementById('select-sucursal');
    selectSucursal.innerHTML = '<option value=""></option>'
    if (this.value === "") {
        selectSucursal.disabled = true;
        return;
    }
    const bodegaId = this.value;
    populateSelects('select-sucursal', `php/sucursal.php?bodega_id=${bodegaId}`)
    selectSucursal.disabled = false;
})

const form = document.getElementById('product-form');
form.addEventListener('submit', async function(event) {
    event.preventDefault();
    const codigo = document.getElementById('codigo').value.trim();
    const codigoIsValid = await validations.validateCodigo(codigo);
    if (!codigoIsValid) return;
    const nombreIsValid = validateById('nombre', validations.validateNombre);
    if (!nombreIsValid) return;
    const precioIsValid = validateById('precio', validations.validatePrecio);
    if (!precioIsValid) return;
    const bodegaIsValid = validateById('select-bodega', validations.validateBodega);
    if (!bodegaIsValid) return;
    const sucursalIsValid = validateById('select-sucursal', validations.validateSucursal);
    if (!sucursalIsValid) return;
    const monedaIsValid = validateById('select-moneda', validations.validateMoneda);
    if (!monedaIsValid) return;
    const materiales = document.getElementsByName('material[]');
    const selectedMateriales = Array.from(materiales).filter(material => material.checked).map(material => material.value);
    const materialesIsValid = validations.validateMaterial(selectedMateriales);
    if (!materialesIsValid) return;
    const descripcionIsValid = validateById('descripcion', validations.validateDescripcion);
    if (!descripcionIsValid) return;

    request.createProduct();
});