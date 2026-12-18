<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maria Gabrielli Pasqualini | Portfólio</title>
    <meta name="description" content="Portfólio de Maria Gabrielli Pasqualini, estudante de Informática para Internet.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,600;1,9..144,400&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1 class="logo">MAIA<span>.DEV</span></h1>

        <nav aria-label="Navegação principal">
            <ul>
                <li><a href="#sobre">Sobre mim</a></li>
                <li><a href="#educacao">Educação</a></li>
                <li><a href="#habilidades">Habilidades</a></li>
                <li><a href="#projetos">Projetos</a></li>
                <li><a href="#cursos">Cursos</a></li>
                <li><a href="#contato">Contato</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <!-- HERO -->
        <section class="hero">
            <div class="hero-foto">
                <!-- Troque foto.jpg pela sua foto (quadrada, de preferência) -->
                <img src="foto.jpg" alt="Foto de Maria Gabrielli">
            </div>
            <div class="hero-texto">
                <p class="hero-rotulo">Portfólio profissional</p>
                <h2 class="hero-titulo">Tecnologia é construção. <em>Conhecimento é movimento.</em></h2>
                <p>Estudante de TI em constante evolução, unindo aprendizado, criatividade e propósito.</p>
                <a class="botao" href="#projetos">Conheça meus projetos</a>
            </div>
        </section>

        <!-- SOBRE + FORMAÇÃO + HABILIDADES -->
        <div class="resumo">
            <section class="sobre" id="sobre">
                <h2>Prazer, <br>eu sou a <em>Maia.</em></h2>
                <p>Sou recém-formada na área de TI, com o objetivo de unir os conhecimentos adquiridos no curso para profissionalizar minha carreira.</p>
                <p>Gosto de transformar ideias em páginas e sistemas que funcionam, do banco de dados à interface.</p>
            </section>

            <section class="formacao" id="educacao">
                <h2>Educação</h2>
                <dl>
                    <dt>Formação</dt>
                    <dd>Técnico em Informática para Internet<br>SENAI, Rio do Sul</dd>
                    <dt>Interesses</dt>
                    <dd>Desenvolvimento web, design e back-end com PHP e MySQL.</dd>
                </dl>
            </section>

            <section class="habilidades" id="habilidades">
                <h2>O que eu <em>domino.</em></h2>
                <ul class="chips">
                    <li>HTML</li>
                    <li>CSS</li>
                    <li>JavaScript</li>
                    <li>PHP</li>
                    <li>MySQL</li>
                    <li>Git &amp; GitHub</li>
                </ul>
            </section>
        </div>

        <!-- PROJETOS -->
        <section class="projetos" id="projetos">
            <h2>Alguns dos meus <em>trabalhos.</em></h2>

            <div class="cards">
                <article class="card">
                    <div class="card-capa capa-1" aria-hidden="true"></div>
                    <h3>Cine Community</h3>
                    <p>Site para cinéfilos e críticos, com cadastro de usuários, foto de perfil e tipos de conta.</p>
                    <p class="tecnologias">PHP, MySQL, HTML, CSS</p>
                    <a href="#">Acessar projeto</a>
                </article>

                <article class="card">
                    <div class="card-capa capa-2" aria-hidden="true"></div>
                    <h3>Loja NexTech</h3>
                    <p>Loja online de informática com carrinho lateral e finalização de compra.</p>
                    <p class="tecnologias">PHP, JavaScript, MySQL</p>
                    <a href="#">Acessar projeto</a>
                </article>

                <article class="card">
                    <div class="card-capa capa-3" aria-hidden="true"></div>
                    <h3>RSociais</h3>
                    <p>Galeria de obras de arte com artistas, publicações e curtidas.</p>
                    <p class="tecnologias">PHP, MySQLi</p>
                    <a href="#">Acessar projeto</a>
                </article>
            </div>
        </section>

        <!-- CURSOS -->
        <section class="cursos" id="cursos">
            <h2>Cursos e <em>certificados.</em></h2>
            <ul class="lista-cursos">
                <li><strong>Técnico em Informática para Internet</strong> SENAI, Rio do Sul</li>
                <li><strong>Excel na Prática</strong> Fundação Bradesco, 2026</li>
            </ul>
        </section>

        <!-- CONTATO -->
        <section class="contato" id="contato">
            <div>
                <p class="contato-rotulo">Vamos conversar?</p>
                <h2>Entre em <em>contato.</em></h2>
            </div>
            <ul class="contato-links">
                <li><a href="https://mail.google.com/mail/u/3/#inbox?compose=CllgCJfqbpmSjKkPfjCWjHnVsJjKpgjNCnkXJLHBpMzvTbvnmnTwQTFxRDDxcBRrmLsqJRrMwPg">pasqualinimaria34@gmail.com</a></li>
                <li><a href="https://github.com/MariaPasqualini610" target="_blank" rel="noopener">https://github.com/MariaPasqualini610</a></li>
            </ul>
        </section>
    </main>

    <footer>
        <p class="logo">MAIA<span>.DEV</span></p>
        <p>&copy; 2026 Maria Gabrielli Pasqualini</p>
    </footer>
</body>
</html>