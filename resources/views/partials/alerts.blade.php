@if(session('success'))
    <div id="alert" class="alert alert-success alert-dismissible d-flex align-items-center fade show" >


        <i class="fa-solid fa-circle-check"></i>
        <!-- obtener mensaje desde la sesión -->
        <strong class="mx-2">¡Éxito! </strong> {{session('succes')}} 
         <button type = "button" class="btn-close" data-bs-dimiss="alert"></button>
        
    </div>

    <script>
        setTimeout(function(){
        //Obtener el elemento por el id
        let alerta = document.getElementById('alert');

        if(alert){
            //Quitar clase que permite ver la alerta
            alerta.classList.remove('show');
            //Añadir animacion fade
            alerta.clasList.add('fade');

            setTimeout(() =>alerta, 500);
        
        }
            
        }, 3000); //Desaparecer despues de 3 segundos
    </script>

@endif