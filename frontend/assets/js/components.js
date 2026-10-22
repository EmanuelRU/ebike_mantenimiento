// Componentes reutilizables del sistema EMS v2
function renderTabla(data) {
    if (!data || !data.length) return '<tr><td colspan="4">Sin registros disponibles</td></tr>';
    return data.map(function(row) {
        return '<tr>' + Object.values(row).map(function(v){ return '<td>' + String(v).replace(/&/g,"&amp;").replace(/</g,"&lt;"); + '</td>'; }).join('') + '</tr>';
    }).join('');
}
function mostrarAlerta(msg, tipo) {
    var d = document.createElement('div');
    d.className = 'alert alert-' + tipo;
    d.textContent = msg;
    document.body.appendChild(d);
    setTimeout(function(){ d.remove(); }, 4000);
}
function inicializarNav() {
    document.querySelectorAll('nav a').forEach(function(a){
        a.addEventListener('click', function(e){ e.preventDefault(); location.href = a.href; });
    });
}