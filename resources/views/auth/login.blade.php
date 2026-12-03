<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido a Equidata • Suite Clínica Equina</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --primary: #C2622B;
            --primary-hover: #A54F1E;
            --primary-light: #FDF6F0;
            --text-dark: #202428;
            --text-muted: #6C757D;
            --border: #E8E2DC;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Plus Jakarta Sans', sans-serif; }

        body {
            display: flex;
            min-height: 100vh;
            background: #FFFFFF;
        }

        .login-sidebar {
            flex: 1;
            padding: 50px 70px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            max-width: 580px;
        }

        .brand-header {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-logo-img {
            width: 58px;
            height: 58px;
            object-fit: contain;
            border-radius: 14px;
        }

        .brand-title {
            font-size: 24px;
            font-weight: 800;
            color: #4A2B15;
            line-height: 1.1;
        }

        .brand-title span {
            color: var(--primary);
        }

        .brand-sub {
            font-size: 11px;
            font-weight: 700;
            color: var(--text-muted);
            letter-spacing: 0.6px;
            text-transform: uppercase;
        }

        .cert-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--primary-light);
            color: var(--primary);
            border: 1px solid rgba(194, 98, 43, 0.25);
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .welcome-title {
            font-size: 30px;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 10px;
            line-height: 1.2;
        }

        .welcome-desc {
            font-size: 13.5px;
            color: var(--text-muted);
            line-height: 1.6;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 8px;
        }

        .input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-wrap i.prefix-icon {
            position: absolute;
            left: 16px;
            color: #9E9E9E;
            font-size: 15px;
        }

        .input-wrap input {
            width: 100%;
            padding: 12px 16px 12px 44px;
            border: 1px solid var(--border);
            border-radius: 12px;
            font-size: 14px;
            background: #FAFAFA;
            color: var(--text-dark);
            outline: none;
            transition: all 0.2s;
        }

        .input-wrap input:focus {
            border-color: var(--primary);
            background: #FFFFFF;
            box-shadow: 0 0 0 3px rgba(194, 98, 43, 0.12);
        }

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
            font-size: 13px;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            color: var(--text-dark);
            font-weight: 600;
        }

        .btn-submit {
            width: 100%;
            background: var(--primary);
            color: #FFFFFF;
            border: none;
            padding: 13px;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: background 0.2s;
            box-shadow: 0 4px 12px rgba(194, 98, 43, 0.25);
        }

        .btn-submit:hover {
            background: var(--primary-hover);
        }

        .hero-banner {
            flex: 1.2;
            background: linear-gradient(rgba(0,0,0,0.35), rgba(0,0,0,0.55)), url('https://images.unsplash.com/photo-1553284965-83fd3e82fa5a?auto=format&fit=crop&w=1400&q=80') center/cover no-repeat;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 60px;
            color: #FFFFFF;
        }

        .hero-tag {
            background: rgba(194, 98, 43, 0.9);
            display: inline-block;
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-bottom: 16px;
            width: fit-content;
        }

        .hero-heading {
            font-size: 34px;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 14px;
        }

        .hero-caption {
            font-size: 14.5px;
            color: rgba(255, 255, 255, 0.85);
            line-height: 1.6;
            max-width: 500px;
        }

        .role-hint-card {
            margin-top: 20px;
            background: #FDF9F6;
            border: 1px dashed var(--primary);
            border-radius: 12px;
            padding: 12px;
            font-size: 12px;
        }

        .error-msg {
            color: #C62828;
            font-size: 12px;
            font-weight: 600;
            margin-top: 5px;
        }

        @media (max-width: 960px) {
            body {
                flex-direction: column;
            }

            .login-sidebar {
                max-width: 100%;
                padding: 36px 28px;
                flex: none;
                gap: 28px;
            }

            .hero-banner {
                flex: none;
                padding: 36px 28px;
                min-height: 260px;
            }

            .hero-heading {
                font-size: 26px;
            }
        }

        @media (max-width: 540px) {
            .login-sidebar {
                padding: 24px 18px;
            }

            .welcome-title {
                font-size: 24px;
            }

            .form-options {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .hero-banner {
                padding: 28px 18px;
                min-height: 220px;
            }

            .hero-heading {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>

    <div class="login-sidebar">
        <div class="brand-header">
            <img src="{{ asset('images/logo_equidata.png') }}" class="brand-logo-img" alt="Equidata">
            <div>
                <div class="brand-title">Equi<span>data</span></div>
                <div class="brand-sub">Software y Clínica Equina</div>
            </div>
        </div>

        <div>
            <div class="cert-badge">
                <i class="fa-solid fa-certificate"></i> Portal Clínico Certificado SSL
            </div>

            <h1 class="welcome-title">Bienvenido a Equidata</h1>
            <p class="welcome-desc">
                Plataforma integral para gestión de pacientes equinos con fotografías, expedientes digitales, farmacología y control de roles.
            </p>

            <form action="{{ route('login.post') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label class="form-label">Correo institucional o de propietario</label>
                    <div class="input-wrap">
                        <i class="fa-regular fa-envelope prefix-icon"></i>
                        <input type="email" name="email" value="{{ old('email', 'admin@veterinariaceli.com') }}" placeholder="ejemplo@equidata.com" required autofocus>
                    </div>
                    @error('email')
                        <div class="error-msg"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Contraseña de acceso</label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-lock prefix-icon"></i>
                        <input type="password" name="password" value="Admin123*" placeholder="••••••••••••" required>
                    </div>
                    @error('password')
                        <div class="error-msg"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="form-options">
                    <label class="checkbox-label">
                        <input type="checkbox" name="remember" checked>
                        <span>Mantener sesión activa</span>
                    </label>
                    <a href="#" style="color: var(--primary); text-decoration: none; font-weight: 600;">¿Olvidaste tu contraseña?</a>
                </div>

                <button type="submit" class="btn-submit">
                    Ingresar a Equidata <i class="fa-solid fa-arrow-right"></i>
                </button>
            </form>

            <div class="role-hint-card">
                <strong style="color: var(--primary);"><i class="fa-solid fa-users-gear"></i> Credenciales Demo:</strong>
                <div style="margin-top: 5px; display: grid; gap: 3px; font-size: 11.5px; color: #555;">
                    <div>• <b>Admin (Asigna roles y modifica todo):</b> <code>admin@veterinariaceli.com</code> / <code>Admin123*</code></div>
                    <div>• <b>Médico (Consultas, precio, caballos, fotos):</b> <code>dra.celina@veterinariaceli.com</code> / <code>Medico123*</code></div>
                    <div>• <b>Propietario (Privacidad estricta):</b> <code>maria@ranchosanjose.mx</code> / <code>Cliente123*</code></div>
                </div>
            </div>
        </div>

        <div style="display: flex; justify-content: space-between; font-size: 11px; color: #9E9E9E; border-top: 1px solid var(--border); padding-top: 14px;">
            <span>Equidata • Suite Clínica v3.0</span>
            <span>Uso Médico Veterinario & Clientes</span>
        </div>
    </div>

    <div class="hero-banner">
        <div class="hero-tag">Tecnología Equina Integral</div>
        <h2 class="hero-heading">Excelencia médica, expedientes y control clínico para equinos de alto rendimiento.</h2>
        <p class="hero-caption">
            Centraliza consultas, odontología, farmacia, imágenes de caballos y perfiles de usuario en un entorno seguro y responsive.
        </p>
    </div>

</body>
</html>