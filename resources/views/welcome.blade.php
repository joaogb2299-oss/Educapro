<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>EducaPro | Seu futuro começa nos estudos</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --green: #174D38;
            --green-dark: #122D22;
            --green-light: #DDF3A5;
            --orange: #F28B50;
            --cream: #F8F7F0;
            --dark: #182C24;
            --gray: #777F79;
            --white: #FFFFFF;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: var(--cream);
            color: var(--dark);
            font-family: 'DM Sans', sans-serif;
        }

        a {
            text-decoration: none;
        }

        /* CABEÇALHO */

        header {
            width: 100%;
            padding: 22px 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
            background: var(--cream);
        }

        .logo {
            flex-shrink: 0;
            font-family: 'Outfit', sans-serif;
            font-size: 27px;
            font-weight: 800;
            color: var(--green);
            letter-spacing: -1px;
        }

        .logo span {
            color: var(--orange);
        }

        nav {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 30px;
        }

        nav a {
            color: #56645C;
            font-size: 14px;
            font-weight: 600;
            transition: .3s;
        }

        nav a:hover {
            color: var(--orange);
        }

        .header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 18px;
            flex-shrink: 0;
        }

        .login-btn {
            color: var(--green);
            font-size: 14px;
            font-weight: 700;
            transition: .3s;
        }

        .login-btn:hover {
            color: var(--orange);
        }

        .register-btn {
            display: inline-block;
            background: var(--green);
            color: white;
            padding: 13px 23px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 700;
            transition: .3s;
        }

        .register-btn:hover {
            background: #28694D;
            transform: translateY(-2px);
        }

        /* APRESENTAÇÃO */

        .hero {
            padding: 85px 8% 100px;
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            align-items: center;
            gap: 70px;
        }

        .hero-label {
            display: inline-block;
            padding: 9px 15px;
            background: var(--green-light);
            color: var(--green);
            border-radius: 30px;
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 27px;
        }

        .hero h1 {
            font-family: 'Outfit', sans-serif;
            font-size: clamp(42px, 5vw, 67px);
            line-height: 1.08;
            letter-spacing: -3px;
            color: var(--green);
            margin-bottom: 25px;
        }

        .hero h1 span {
            color: var(--orange);
        }

        .hero-description {
            max-width: 520px;
            font-size: 16px;
            line-height: 1.9;
            color: var(--gray);
            margin-bottom: 35px;
        }

        .hero-actions {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .primary-btn {
            display: inline-block;
            background: var(--green);
            color: white;
            padding: 16px 25px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            transition: .3s;
        }

        .primary-btn:hover {
            background: #28694D;
            transform: translateY(-3px);
        }

        .secondary-btn {
            color: var(--green);
            font-size: 14px;
            font-weight: 700;
        }

        .secondary-btn:hover {
            color: var(--orange);
        }

        /* ILUSTRAÇÃO */

        .hero-visual {
            position: relative;
            min-height: 430px;
            background: var(--green);
            border-radius: 15px 100px 15px 15px;
            padding: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .visual-circle {
            position: absolute;
            width: 280px;
            height: 280px;
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 50%;
        }

        .visual-circle.second {
            width: 350px;
            height: 350px;
        }

        .study-card {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 340px;
            background: white;
            border-radius: 13px;
            padding: 25px;
            box-shadow: 0 20px 50px rgba(0,0,0,.2);
            transform: rotate(-3deg);
        }

        .study-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .study-card-header h3 {
            font-family: 'Outfit', sans-serif;
            color: var(--green);
            font-size: 19px;
        }

        .study-card-header span {
            background: var(--green-light);
            padding: 8px;
            border-radius: 8px;
        }

        .progress-label {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            margin-bottom: 10px;
            color: var(--gray);
        }

        .progress-bar {
            height: 9px;
            background: #EAEDE8;
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 25px;
        }

        .progress-fill {
            width: 75%;
            height: 100%;
            background: #83B75C;
            border-radius: 20px;
        }

        .task {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 0;
            border-bottom: 1px solid #EEF0EC;
            font-size: 13px;
            color: #48574D;
        }

        .task-icon {
            width: 30px;
            height: 30px;
            background: #EEF5E7;
            border-radius: 8px;
            display: grid;
            place-items: center;
        }

        .floating-note {
            position: absolute;
            z-index: 3;
            bottom: 35px;
            right: 20px;
            background: var(--orange);
            color: white;
            padding: 15px 20px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            transform: rotate(4deg);
        }

        /* BENEFÍCIOS */

        .benefits {
            padding: 45px 8%;
            background: var(--green);
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }

        .benefit {
            display: flex;
            align-items: center;
            gap: 15px;
            color: white;
        }

        .benefit-icon {
            font-size: 28px;
        }

        .benefit h3 {
            font-family: 'Outfit', sans-serif;
            font-size: 16px;
            margin-bottom: 5px;
        }

        .benefit p {
            color: #C0D5C8;
            font-size: 12px;
        }

        /* RECURSOS */

        .resources {
            padding: 110px 8%;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: end;
            margin-bottom: 50px;
            gap: 25px;
        }

        .section-tag {
            color: var(--orange);
            font-weight: 800;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .section-heading h2 {
            font-family: 'Outfit', sans-serif;
            font-size: 42px;
            color: var(--green);
            margin-top: 12px;
            letter-spacing: -1.5px;
        }

        .section-heading p {
            max-width: 350px;
            color: var(--gray);
            line-height: 1.8;
            font-size: 14px;
        }

        .resource-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .resource-card {
            background: white;
            padding: 32px;
            border-radius: 12px;
            border: 1px solid #EAECE5;
            transition: .3s;
        }

        .resource-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 15px 35px rgba(23,77,56,.08);
        }

        .resource-icon {
            width: 55px;
            height: 55px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            font-size: 25px;
            margin-bottom: 25px;
            background: #EAF3DC;
        }

        .resource-card:nth-child(2) .resource-icon,
        .resource-card:nth-child(5) .resource-icon {
            background: #FFF0E6;
        }

        .resource-card h3 {
            font-family: 'Outfit', sans-serif;
            font-size: 20px;
            color: var(--green);
            margin-bottom: 12px;
        }

        .resource-card p {
            color: var(--gray);
            font-size: 14px;
            line-height: 1.8;
        }

        /* SOBRE */

        .about {
            margin: 0 8% 100px;
            background: #E9F0DF;
            padding: 65px;
            border-radius: 15px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 50px;
        }

        .about h2 {
            font-family: 'Outfit', sans-serif;
            color: var(--green);
            font-size: 37px;
            margin: 15px 0;
        }

        .about p {
            color: #69776D;
            line-height: 1.9;
            font-size: 14px;
        }

        .about-quote {
            background: var(--green);
            padding: 40px;
            color: white;
            border-radius: 12px;
        }

        .about-quote span {
            font-size: 40px;
            color: var(--green-light);
        }

        .about-quote h3 {
            font-family: 'Outfit', sans-serif;
            font-size: 25px;
            margin-top: 15px;
        }

        /* RODAPÉ */

        footer {
            background: var(--green-dark);
            padding: 50px 8%;
            color: white;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        footer .logo {
            color: white;
        }

        footer p {
            color: #B4C8BA;
            font-size: 13px;
        }

        .footer-bottom {
            border-top: 1px solid #31513F;
            margin-top: 35px;
            padding-top: 25px;
            text-align: center;
            color: #A9BCAF;
            font-size: 12px;
        }

        /* TABLETS */

        @media (max-width: 1100px) {
            header {
                padding: 22px 5%;
                gap: 20px;
            }

            nav {
                gap: 18px;
            }

            .header-actions {
                gap: 12px;
            }

            .hero {
                gap: 40px;
            }
        }

        @media (max-width: 900px) {
            header {
                flex-wrap: wrap;
            }

            nav {
                order: 3;
                width: 100%;
                justify-content: center;
                padding-top: 10px;
            }

            .header-actions {
                margin-left: auto;
            }

            .hero {
                grid-template-columns: 1fr;
                gap: 45px;
            }

            .hero-visual {
                min-height: 390px;
            }

            .resource-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .about {
                grid-template-columns: 1fr;
                padding: 40px;
            }
        }

        /* CELULARES */

        @media (max-width: 650px) {
            header {
                padding: 20px 6%;
                gap: 18px;
            }

            .logo {
                font-size: 24px;
            }

            .header-actions {
                gap: 12px;
            }

            .login-btn {
                font-size: 13px;
            }

            .register-btn {
                padding: 11px 14px;
                font-size: 12px;
            }

            nav {
                display: flex;
                gap: 22px;
                overflow-x: auto;
                justify-content: flex-start;
                padding: 10px 0 5px;
            }

            nav a {
                white-space: nowrap;
                font-size: 13px;
            }

            .hero {
                padding: 65px 6%;
            }

            .hero h1 {
                font-size: 43px;
                letter-spacing: -2px;
            }

            .hero-description {
                font-size: 14px;
            }

            .hero-actions {
                flex-direction: column;
                align-items: flex-start;
            }

            .benefits {
                grid-template-columns: 1fr;
                padding: 40px 8%;
            }

            .resources {
                padding: 75px 6%;
            }

            .section-heading {
                display: block;
            }

            .section-heading h2 {
                font-size: 34px;
                margin-bottom: 15px;
            }

            .resource-grid {
                grid-template-columns: 1fr;
            }

            .about {
                margin: 0 6% 70px;
                padding: 30px;
            }

            .about h2 {
                font-size: 30px;
            }

            .footer-content {
                flex-direction: column;
                text-align: center;
            }

            .hero-visual {
                padding: 20px;
                min-height: 350px;
            }

            .study-card {
                padding: 18px;
            }

            .floating-note {
                right: 5px;
                bottom: 15px;
                font-size: 10px;
                padding: 12px;
            }
        }

        @media (max-width: 380px) {
            header {
                gap: 12px;
            }

            .logo {
                font-size: 21px;
            }

            .header-actions {
                gap: 9px;
            }

            .register-btn {
                padding: 10px;
                font-size: 11px;
            }

            .hero h1 {
                font-size: 37px;
            }
        }
    </style>
</head>

<body>

    <!-- MENU PRINCIPAL -->

    <header>

        <a href="#inicio" class="logo">
            Educa<span>Pro.</span>
        </a>

        <nav>
            <a href="#inicio">Início</a>
            <a href="#recursos">Recursos</a>
            <a href="#sobre">Sobre nós</a>
        </nav>

        <div class="header-actions">

            <a href="{{ route('login') }}" class="login-btn">
                Entrar
            </a>

            <a href="{{ route('register') }}" class="register-btn">
                Criar conta
            </a>

        </div>

    </header>

    <!-- APRESENTAÇÃO -->

    <section class="hero" id="inicio">

        <div>

            <span class="hero-label">
                ✦ ORGANIZE. APRENDA. EVOLUA.
            </span>

            <h1>
                Seu aprendizado merece um <span>plano.</span>
            </h1>

            <p class="hero-description">
                Chega de atividades perdidas e prazos esquecidos.
                Organize suas matérias, acompanhe suas tarefas e
                transforme sua rotina de estudos em uma experiência
                mais simples e produtiva.
            </p>

            <div class="hero-actions">

                <a href="{{ route('register') }}" class="primary-btn">
                    Começar agora →
                </a>

                <a href="#sobre" class="secondary-btn">
                    Descubra mais ↗
                </a>

            </div>

        </div>

        <div class="hero-visual">

            <div class="visual-circle"></div>
            <div class="visual-circle second"></div>

            <div class="study-card">

                <div class="study-card-header">
                    <h3>Minha semana 📚</h3>
                    <span>📅</span>
                </div>

                <div class="progress-label">
                    <span>Progresso ilustrativo</span>
                    <strong>75%</strong>
                </div>

                <div class="progress-bar">
                    <div class="progress-fill"></div>
                </div>

                <div class="task">
                    <div class="task-icon">📐</div>
                    <span>Estudar Matemática</span>
                </div>

                <div class="task">
                    <div class="task-icon">📝</div>
                    <span>Trabalho de Português</span>
                </div>

                <div class="task">
                    <div class="task-icon">🔬</div>
                    <span>Revisar Ciências</span>
                </div>

            </div>

            <div class="floating-note">
                ✨ Seu próximo objetivo!
            </div>

        </div>

    </section>

    <!-- BENEFÍCIOS -->

    <section class="benefits">

        <div class="benefit">
            <div class="benefit-icon">📚</div>
            <div>
                <h3>Mais organização</h3>
                <p>Suas matérias em um só lugar.</p>
            </div>
        </div>

        <div class="benefit">
            <div class="benefit-icon">⏰</div>
            <div>
                <h3>Melhor planejamento</h3>
                <p>Controle seus prazos e atividades.</p>
            </div>
        </div>

        <div class="benefit">
            <div class="benefit-icon">🎯</div>
            <div>
                <h3>Mais produtividade</h3>
                <p>Acompanhe sua evolução.</p>
            </div>
        </div>

    </section>

    <!-- RECURSOS -->

    <section class="resources" id="recursos">

        <div class="section-heading">

            <div>
                <span class="section-tag">O QUE OFERECEMOS</span>

                <h2>
                    Tudo em um só lugar.
                </h2>
            </div>

            <p>
                Ferramentas pensadas para ajudar você a manter
                o controle da sua rotina acadêmica.
            </p>

        </div>

        <div class="resource-grid">

            <div class="resource-card">
                <div class="resource-icon">📖</div>
                <h3>Minhas matérias</h3>
                <p>
                    Organize suas disciplinas e mantenha
                    seus conteúdos separados por matéria.
                </p>
            </div>

            <div class="resource-card">
                <div class="resource-icon">📝</div>
                <h3>Lista de tarefas</h3>
                <p>
                    Cadastre atividades, trabalhos e
                    exercícios de maneira simples.
                </p>
            </div>

            <div class="resource-card">
                <div class="resource-icon">📅</div>
                <h3>Controle de prazos</h3>
                <p>
                    Organize suas entregas e visualize
                    as datas importantes.
                </p>
            </div>

            <div class="resource-card">
                <div class="resource-icon">📊</div>
                <h3>Meu progresso</h3>
                <p>
                    Acompanhe suas atividades concluídas
                    e visualize sua evolução.
                </p>
            </div>

            <div class="resource-card">
                <div class="resource-icon">🔥</div>
                <h3>Prioridades</h3>
                <p>
                    Identifique as atividades mais
                    importantes da sua rotina.
                </p>
            </div>

            <div class="resource-card">
                <div class="resource-icon">👤</div>
                <h3>Perfil pessoal</h3>
                <p>
                    Tenha uma área individual para
                    administrar sua experiência.
                </p>
            </div>

        </div>

    </section>

    <!-- SOBRE -->

    <section class="about" id="sobre">

        <div>

            <span class="section-tag">
                SOBRE O EDUCAPRO
            </span>

            <h2>
                Pequenos passos constroem grandes conquistas.
            </h2>

            <p>
                O EducaPro é uma plataforma desenvolvida para
                facilitar a organização da vida escolar.
                Seu objetivo é reunir matérias, tarefas e
                prazos em um ambiente simples, intuitivo
                e acessível.
            </p>

        </div>

        <div class="about-quote">

            <span>✦</span>

            <h3>
                Estude com propósito.
                Organize seu caminho.
                Construa seu futuro.
            </h3>

        </div>

    </section>

    <!-- RODAPÉ -->

    <footer>

        <div class="footer-content">

            <a href="#inicio" class="logo">
                Educa<span>Pro.</span>
            </a>

            <p>
                Organização hoje, conquistas amanhã.
            </p>

        </div>

        <div class="footer-bottom">
            © 2026 EducaPro. Todos os direitos reservados.
        </div>

    </footer>

</body>
</html>