<div>
    @section('title', 'Contáctanos')
    <div class="container-fluid">
        <div class="row mt-5 mb-5">
            <div class="col-md-6 mb-5">
                <h2>
                    ¡Escríbenos!
                </h2>
                <p>
                    Déjanos un mensaje y te responderemos a la brevedad
                </p>
                <img src="{{ asset('img/contactenos.jpeg') }}" alt="Imagen de contacto" class="img-fluid">
            </div>
            
            <div class="col-md-6">
                <div class="card mb-3" style="max-width: 540px;">
                    <div class="row g-0">
                        <div class="col-md-4 d-flex justify-content-center align-items-center bg-primary">
                            <i class="fas fa-exclamation-circle fa-3x text-white"></i>
                        </div>
                        <div class="col-md-8">
                            <div class="card-body">
                                <h5 class="card-title text-primary">¡Gracias por escribirnos!</h5>
                                <p class="card-text">
                                    Este es un formulario de contacto, no de preguntas y respuestas. 
                                    Cualquier duda sobre mis cursos, por favor, deja tu consulta en la sección de comentarios 
                                    o en el grupo Coders Free de Facebook.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                @livewire('contactos-formulario')
            </div>
        </div>
    </div>
</div>
