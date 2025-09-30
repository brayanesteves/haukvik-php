document.addEventListener('DOMContentLoaded', function() {
    /*document.querySelectorAll('.pagina').forEach(function(el) {
        el.addEventListener('click', function() {
            paginacion(this.getAttribute('pagina'));
        });
    });*/

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('pagina')) {
            paginacion(e.target.getAttribute('pagina'));
        }
    });

    var paginacion = function(pagina) {
        var pagina = 'pagina=' + pagina;
        var nombre = '&nombre=' + document.getElementById('nombre').value;
        var pais = '&pais=' + document.getElementById('pais').value;
        var ciudad = '&ciudad=' + document.getElementById('ciudad').value;
        var registros = '&registros' + document.getElementById('registros').value;

        fetch(_root_ + 'post/pruebaAjax', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: pagina + nombre + pais + ciudad + registros
        })
        .then(response => response.text())
        .then(data => {
            document.getElementById('lista_registros').innerHTML = '';
            document.getElementById('lista_registros').innerHTML = data;
        })
        .catch(error => console.error('Error:', error));
    };

    document.getElementById('pais').addEventListener('change', function() {
        fetch(_root_ + 'ajax/getCiudades', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'pais=' + document.getElementById('pais').value
        })
        .then(response => response.json())
        .then(datos => {
            document.getElementById('ciudad').innerHTML = '<option value=""> - Seleccione ciudad - </option>';
            for(var i = 0; i < datos.length; i++) {
                var option = document.createElement('option');
                option.value = datos[i].id;
                option.textContent = datos[i].ciudad;
                document.getElementById('ciudad').appendChild(option);
            }
        })
        .catch(error => console.error('Error:', error));

        document.getElementById('ciudad').value = '';

        paginacion();
    });

    document.getElementById('btnEnviar').addEventListener('click', function() {
        paginacion();
    });

    document.getElementById('ciudad').addEventListener('change', function() {
        if(document.getElementById('pais').value) {
            paginacion();
        }
    });

    document.addEventListener('change', function(e) {
        if (e.target.id === 'registros') {
            paginacion();
        }
    });

});