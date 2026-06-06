<?php include __DIR__ . '/../layout/html.php'; ?>
<head>
    <?php include __DIR__ . '/../layout/head-meta.php'; ?>
    <?php include __DIR__ . '/../layout/head-css.php'; ?>
    <style>
        .star-rating {
            display: inline-flex;
            flex-direction: row-reverse;
            font-size: 2.5rem;
            justify-content: center;
        }
        .star-rating input { display: none; }
        .star-rating label {
            color: #ccc;
            cursor: pointer;
            transition: color 0.2s;
        }
        .star-rating :checked ~ label { color: #ffc107; }
        .star-rating label:hover,
        .star-rating label:hover ~ label { color: #ffeb3b; }
    </style>
</head>

<body>
    <?php include __DIR__ . '/../layout/sidebar.php'; ?>
    <?php include __DIR__ . '/../layout/topbar.php'; ?>

    <div class="page-wrapper">
        <div class="page-content">
            <div class="container-fluid">
                
                <div class="row justify-content-center mt-5">
                    <div class="col-lg-6">
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-primary text-white text-center py-4">
                                <h3 class="mb-0 fw-bold">Califica nuestra atención</h3>
                                <p class="mb-0 text-white-50">Ticket #<?php echo htmlspecialchars($ticket['numero_ticket']); ?></p>
                            </div>
                            <div class="card-body p-4 text-center">
                                <?php if ($yaVoto): ?>
                                    <div class="py-5">
                                        <i class="iconoir-check-circle text-success mb-3 d-inline-block" style="font-size: 80px;"></i>
                                        <h4>¡Gracias por tu opinión!</h4>
                                        <p class="text-muted">Ya hemos registrado tu calificación para esta solicitud.</p>
                                        <a href="?c=tickets&a=ver&id=<?php echo $ticketId; ?>" class="btn btn-outline-primary mt-3">Volver al Ticket</a>
                                    </div>
                                <?php else: ?>
                                    <h5 class="mb-4">¿Cómo calificarías el servicio recibido por Soporte Técnico?</h5>
                                    
                                    <form action="?c=encuestas&a=save" method="POST">
                                        <input type="hidden" name="ticket_id" value="<?php echo $ticketId; ?>">
                                        
                                        <div class="star-rating mb-4">
                                            <input type="radio" id="star5" name="puntuacion" value="5" required />
                                            <label for="star5" title="Excelente"><i class="las la-star"></i></label>
                                            
                                            <input type="radio" id="star4" name="puntuacion" value="4" />
                                            <label for="star4" title="Bueno"><i class="las la-star"></i></label>
                                            
                                            <input type="radio" id="star3" name="puntuacion" value="3" />
                                            <label for="star3" title="Regular"><i class="las la-star"></i></label>
                                            
                                            <input type="radio" id="star2" name="puntuacion" value="2" />
                                            <label for="star2" title="Malo"><i class="las la-star"></i></label>
                                            
                                            <input type="radio" id="star1" name="puntuacion" value="1" />
                                            <label for="star1" title="Muy Malo"><i class="las la-star"></i></label>
                                        </div>

                                        <div class="mb-4 text-start">
                                            <label class="form-label text-muted">Comentarios adicionales (Opcional)</label>
                                            <textarea class="form-control" name="comentario" rows="3" placeholder="Déjanos un comentario sobre tu experiencia..."></textarea>
                                        </div>

                                        <button type="submit" class="btn btn-primary btn-lg w-100 shadow-sm">
                                            Enviar Calificación
                                        </button>
                                        <a href="?c=tickets&a=ver&id=<?php echo $ticketId; ?>" class="btn btn-light w-100 mt-2">Hacerlo más tarde</a>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
            <?php include __DIR__ . '/../layout/footer.php'; ?>
        </div>
    </div>
    <?php include __DIR__ . '/../layout/scripts.php'; ?>
</body>
</html>
