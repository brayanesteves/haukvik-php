window.addEventListener('DOMContentLoaded', function() {
    var getCiudades = function() {
        fetch('/mvc/ajax/getCiudades', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: 'pais=' + document.getElementById('pais').value
        })
        .then(response => response.json())
        .then(datos => {
            var ciudadSelect = document.getElementById('ciudad');
            ciudadSelect.innerHTML = '';
            for(var i = 0; i < datos.length; i++) {
                var option = document.createElement('option');
                option.value = datos[i].id;
                option.textContent = datos[i].ciudad;
                ciudadSelect.appendChild(option);
            }
        })
        .catch(error => {
            console.error('Error fetching cities:', error);
            alert('Failed to load cities. Please try again.');
        });
    }
    document.getElementById('pais').addEventListener('change', function() {
        if(!document.getElementById('pais').value) {
            document.getElementById('ciudad').innerHTML = '';
        } else {
            getCiudades();
        }
    });

    document.getElementById('btn_insertar').addEventListener('click', function() {
        fetch('/mvc/ajax/insertarCiudad', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: 'pais=' + document.getElementById('pais').value + '&ciudad=' + document.getElementById('ins_ciudad').value
        })
        .catch(error => {
            console.error('Error inserting city:', error);
            alert('Failed to insert city. Please try again.');
        });
        document.getElementById('ins_ciudad').value = '';
        getCiudades();
    });
});