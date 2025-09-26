<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Renovación Tarjeta Fidelización - Asotrauma</title>
    <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                line-height: 1.6;
                color: #333;
                background-color: #f8f9fa;
                margin: 0;
                padding: 20px 0;
            }

            .email-container {
                max-width: 600px;
                margin: 0 auto;
                background-color: white;
                border-radius: 12px;
                overflow: hidden;
                box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            }

            .header {
                background-color: #077E9D;
                padding: 30px 20px;
                text-align: center;
                color: white;
            }

            .header h1 {
                font-size: 24px;
                font-weight: 600;
                margin-bottom: 10px;
            }

            .wave-emoji {
                font-size: 28px;
                margin-left: 5px;
            }

            .content {
                padding: 30px 25px;
            }

            .expired-notice {
                background-color: #fff3cd;
                border-left: 4px solid #FCBB1C;
                padding: 20px;
                margin-bottom: 25px;
                border-radius: 0 8px 8px 0;
            }

            .expired-notice p {
                color: #856404;
                font-weight: 500;
                margin: 0;
            }

            .benefits {
                margin: 25px 0;
            }

            .benefits h3 {
                color: #077E9D;
                font-size: 18px;
                margin-bottom: 20px;
                text-align: center;
            }

            .benefit-item {
                display: flex;
                align-items: flex-start;
                margin-bottom: 15px;
                padding: 12px;
                background-color: #f8f9fa;
                border-radius: 8px;
                transition: transform 0.2s ease;
            }

            .benefit-item:hover {
                transform: translateX(5px);
                background-color: #e9ecef;
            }

            .check-icon {
                color: #28a745;
                font-size: 18px;
                margin-right: 12px;
                margin-top: 2px;
            }

            .experience-section {
                background-color: #f8f9fa;
                border: 2px solid #e9ecef;
                padding: 25px;
                border-radius: 10px;
                margin: 25px 0;
                text-align: center;
            }

            .experience-section p {
                color: #025B7D;
                font-weight: 500;
                font-size: 16px;
            }

            .cards-section {
                margin: 25px 0;
            }

            .card-option {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 20px;
                margin-bottom: 15px;
                border-radius: 10px;
                font-weight: 500;
                color: white;
            }

            .card-yellow {
                background-color: #FCBB1C;
            }

            .card-blue {
                background-color: #077E9D;
            }

            .card-icon {
                font-size: 24px;
                margin-right: 15px;
            }

            .card-info {
                flex-grow: 1;
            }

            .card-price {
                font-size: 20px;
                font-weight: 700;
            }

            .renewal-section {
                background-color: #f8f9fa;
                padding: 25px;
                border-radius: 10px;
                margin: 25px 0;
            }

            .renewal-section h3 {
                color: var(--bs-primary);
                margin-bottom: 15px;
                text-align: center;
            }

            .renewal-option {
                display: flex;
                align-items: center;
                margin-bottom: 12px;
                padding: 10px 0;
            }

            .location-icon {
                color: var(--bs-primary);
                margin-right: 10px;
                font-size: 16px;
            }

            .cta-button {
                display: block;
                width: fit-content;
                margin: 25px auto;
                padding: 15px 30px;
                background-color: #077E9D;
                color: white;
                text-decoration: none;
                border-radius: 50px;
                font-weight: 600;
                text-align: center;
                transition: transform 0.3s ease, box-shadow 0.3s ease;
            }

            .cta-button:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(7, 126, 157, 0.3);
                color: white;
                text-decoration: none;
            }

            .contact-info {
                background-color: #025B7D;
                color: white;
                padding: 25px;
                text-align: center;
            }

            .contact-item {
                display: inline-flex;
                align-items: center;
                margin: 8px 15px;
                font-size: 14px;
            }

            .contact-icon {
                margin-right: 8px;
                font-size: 16px;
            }

            .footer {
                background-color: #f8f9fa;
                padding: 20px;
                text-align: center;
                font-size: 12px;
                color: #6c757d;
            }

            /* Responsive Design */
            @media only screen and (max-width: 600px) {
                body {
                    padding: 10px 0;
                }

                .email-container {
                    margin: 0 10px;
                    border-radius: 8px;
                }

                .header {
                    padding: 25px 15px;
                }

                .header h1 {
                    font-size: 20px;
                }

                .content {
                    padding: 20px 15px;
                }

                .expired-notice, .experience-section, .renewal-section {
                    padding: 20px 15px;
                }

                .card-option {
                    padding: 15px;
                    flex-direction: column;
                    text-align: center;
                }

                .card-info {
                    margin: 10px 0;
                }

                .contact-item {
                    display: block;
                    margin: 10px 0;
                }

                .cta-button {
                    width: calc(100% - 30px);
                    margin: 20px 15px;
                }
            }

            @media only screen and (max-width: 480px) {
                .benefit-item {
                    padding: 10px;
                }

                .header h1 {
                    font-size: 18px;
                }

                .wave-emoji {
                    font-size: 24px;
                }
            }
        </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="header">
        	<img
        		src="https://asotrauma.com.co/wp-content/uploads/2024/11/logo-blanco.png"
        		style="max-width: 280px; display: block; margin: auto"
        	/>
        </div>
		<div class="contact-info">
			<h1 style="margin: 0">¡Hola <?=  $usuario_nombre
                ? ucfirst(mb_strtolower($usuario_nombre))
                : ''
            ?><span class="wave-emoji">👋</span>!</h1>
		</div>

        <!-- Content -->
        <div class="content">
            <!-- Expired Notice -->
            <div class="expired-notice">
                <p>Tu tarjeta de fidelización Asotrauma ya venció.</p>
            </div>

            <!-- Benefits Section -->
            <div class="benefits">
                <h3>Te invitamos a renovarla y seguir disfrutando de:</h3>

                <div class="benefit-item">
                    <span class="check-icon">✅</span>
                    <span>Atención preferencial en urgencias</span>
                </div>

                <div class="benefit-item">
                    <span class="check-icon">✅</span>
                    <span>Descuentos en exámenes, imágenes y consultas</span>
                </div>

                <div class="benefit-item">
                    <span class="check-icon">✅</span>
                    <span>Cobertura para ti y hasta 8 beneficiarios</span>
                </div>

                <div class="benefit-item">
                    <span class="check-icon">✅</span>
                    <span>Servicio de cirugía con tarifa especial</span>
                </div>

                <div class="benefit-item">
                    <span><strong>¡Y mucho más!</strong></span>
                </div>
            </div>


            <!-- Experience Section -->
            <div class="experience-section">
                <p>Con más de 30 años de experiencia, en <strong>Clínica Asotrauma</strong> seguimos cuidando tu salud con calidad, seguridad y trato humano.</p>
            </div>

            <!-- Cards Options -->
            <div class="cards-section">
                <div class="card-option card-yellow">
                    <span class="card-icon">💛</span>
                    <div class="card-info">
                        <strong>Tarjeta Amarilla</strong><br>
                        10% de descuento
                    </div>
                    <div class="card-price">$50.000</div>
                </div>

                <div class="card-option card-blue">
                    <span class="card-icon">💙</span>
                    <div class="card-info">
                        <strong>Tarjeta Celeste</strong><br>
                        15% de descuento
                    </div>
                    <div class="card-price">$80.000</div>
                </div>
            </div>

            <!-- Renewal Section -->
            <div class="renewal-section">
                <h3>🔄 Formas de renovar:</h3>
                <div class="renewal-option">
                    <span class="location-icon">📍</span>
                    <span>Tesorería</span>
                </div>
                <div class="renewal-option">
                    <span class="location-icon">💳</span>
                    <span>Transferencia bancaria</span>
                </div>
                <div class="renewal-option">
                    <span class="location-icon">🌐</span>
                    <a href="https//lk.asotrauma.com.co/fidelizacion">Nuestra Página Web</a>
                    <span></span>
                </div>
            </div>

            <!-- CTA Button -->
            <a href="https://lk.asotrauma.com.co/fidelizacion" style="color: white" class="cta-button" target="_blank" rel="noopener noreferrer">
                🚀 Renovar mi tarjeta ahora
            </a>
        </div>

        <!-- Contact Info -->
        <div class="contact-info">
            <div class="contact-item">
                <span class="contact-icon">📞</span>
                <span>5153000 ext. 137</span>
            </div>
            <div class="contact-item">
                <span class="contact-icon">✉️</span>
                <a href="mailto:programadefidelizacion@asotrauma.com.co" style="color: #e9ecef;">programadefidelizacion@asotrauma.com.co</a>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>© <?= date('Y') ?> Clínica Asotrauma. Todos los derechos reservados.</p>
            <p>Este es un correo automático, por favor no responder directamente.</p>
        </div>
    </div>
</body>
</html>
