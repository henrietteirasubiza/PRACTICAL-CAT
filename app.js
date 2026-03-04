// NAME: manirakoze philbert| REG NO:32820 | ROLE: 5

function calcTotal() {
    var qty   = document.getElementById('qty').value;
    var price = document.getElementById('price').value;
    var total = qty * price;
    document.getElementById('total').innerText = total + ' RWF';
}