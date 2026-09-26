// Componentes reutilizables del sistema EMS
function renderTabla(data) {
    if (!data || !data.length) return '<tr><td colspan="4">Sin registros</td></tr>';
    return data.map(function(row) {
        return '<tr>' + Object.values(row).map(function(v){ return '<td>' + v + '</td>'; }).join('') + '</tr>';
    }).join('');
}
function mostrarAlerta(msg, tipo) {
    var d = document.createElement('div');
    d.className = 'alert alert-' + tipo;
    d.textContent = msg;
    document.body.appendChild(d);
    setTimeout(function(){ d.remove(); }, 4000);
}