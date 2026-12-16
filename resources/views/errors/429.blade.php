<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('imagenes/splittel.png') }}">
    <title>Límite de peticiones excedido</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Arial, sans-serif;
            /*background: linear-gradient(135deg, #eef2ff, #e0e7ff, #f5f3ff);*/
        }

        .error-container {
            height: 100vh;
            width: 100%;
            /*max-width: 950px;*/
            background: #f3f2f2;
            border-radius: 25px;
            padding: 55px 45px;
            box-shadow: 0 15px 50px rgba(46, 61, 130, 0.12);
            display: flex;
            align-items: center;
            gap: 40px;
            overflow: hidden;
        }

        .illustration {
            flex: 1;
            text-align: center;
        }

        .illustration img {
            width: 100%;
            max-width: 400px;
        }

        .content {
            flex: 1;
            text-align: center;
        }

        .icon-alert {
            width: 75px;
            height: 75px;
            background: #fff1f0;
            color: #ef5350;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 32px;
            margin: 0 auto 10px;
        }

        .content h1 {
            font-size: 29px;
            font-weight: 800;
            color: #252d48;
            margin-bottom: 15px;
        }

        .content p {
            font-size: 15px;
            color: #737b91;
            line-height: 1.7;
            margin-bottom: 15px;
        }

        .timer-title {
            color: #343d5c;
            font-weight: 600;
            font-size: 14px;
            margin-top: 25px;
            margin-bottom: 15px;
        }

        .timer-circle {
            width: 145px;
            height: 145px;
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: conic-gradient(
                #1619eb 360deg,
                #e8eaf6 0deg
            );
            position: relative;
            transition: background 0.3s;
        }

        .timer-circle::before {
            content: "";
            position: absolute;
            width: 125px;
            height: 125px;
            border-radius: 50%;
            background: white;
        }

        .timer-number {
            position: relative;
            z-index: 1;
            font-size: 37px;
            font-weight: 800;
            color: #1e12fc;
        }

        .timer-number small {
            display: block;
            font-size: 12px;
            font-weight: 500;
            color: #9299ad;
            text-align: center;
        }

        .waiting-message {
            font-size: 13px !important;
            color: #9299ad !important;
        }

        .btn-home {
            display: inline-block;
            margin-top: 15px;
            padding: 13px 30px;
            border-radius: 12px;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            color: white;
            text-decoration: none;
            font-weight: 600;
            transition: all .3s ease;
        }

        .btn-home:hover {
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(99, 102, 241, .3);
        }

        .footer-text {
            margin-top: 25px;
            font-size: 11px;
            color: #b0b5c3;
        }

        @media (max-width: 768px) {
            .error-container {
                flex-direction: column;
                padding: 35px 22px;
                gap: 15px;
            }

            .illustration img {
                max-width: 220px;
            }

            .content h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="error-container">
        <!-- Ilustración -->
        <div class="illustration">
            <img src="{{ asset('menu2/assets/img/spot-illustrations/403-illustration.png') }}" alt="Límite de peticiones excedido">
        </div>
        <!-- Contenido -->
        <div class="content">
            <div class="icon-alert">
                <i class="fas fa-clock"></i>
            </div>
            <h1>¡Un momento!</h1>
            <p>
                Has excedido el límite de peticiones permitidas
                al sistema.
            </p>
            <p>
                Por seguridad, necesitamos que esperes un momento
                antes de continuar.
            </p>
            <div class="timer-title">
                El sistema te redireccionara en :
            </div>
            <!-- Cronómetro -->
            <div class="timer-circle" id="timerCircle">
                <div class="timer-number">
                    <span id="countdown">60</span>
                    <small>SEGUNDOS</small>
                </div>
            </div>
            <p class="waiting-message" id="waitingMessage">
                Estamos esperando para habilitar nuevamente el acceso...
            </p>
            <div class="footer-text">
                <i class="fas fa-shield-alt"></i>
                Sistema protegido · Gracias por tu paciencia
            </div>
        </div>
    </div>
    <script>
        // Tiempo de espera en segundos
        // Puedes modificarlo según el tiempo configurado en Laravel.
        let tiempoEspera = {{ $retryAfter ?? 60 }};

        const tiempoInicial = tiempoEspera;

        const countdown = document.getElementById('countdown');
        const timerCircle = document.getElementById('timerCircle');
        const waitingMessage = document.getElementById('waitingMessage');

        function actualizarCronometro() {

            countdown.textContent = tiempoEspera;

            let porcentaje = tiempoInicial > 0
                ? ((tiempoInicial - tiempoEspera) / tiempoInicial) * 360
                : 360;

            timerCircle.style.background =
                `conic-gradient(#6366f1 ${porcentaje}deg, #e8eaf6 ${porcentaje}deg)`;

            if (tiempoEspera <= 0) {

                clearInterval(intervalo);

                countdown.textContent = "0";
                waitingMessage.textContent = "¡Tiempo terminado! Actualizando página...";

                setTimeout(function() {
                    window.location.reload();
                }, 1000);

                return;
            }

            tiempoEspera--;
        }

        // Iniciar cronómetro
        actualizarCronometro();

        const intervalo = setInterval(actualizarCronometro, 1000);

    </script>
</body>
</html>

