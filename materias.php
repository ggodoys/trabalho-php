<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Intelectus | Matérias e Exercícios</title>
    <link rel="stylesheet" href="css/style.css">

<link id="theme-link" rel="stylesheet" href="theme-light.css"></head>
<body>
    <header class="cabecalho">
        <h1> Intelectus</h1>
        <p class="subtitulo">Aprenda no seu ritmo</p>
    </header>
   <?php include 'nav.php'; ?>
    <main id="conteudo-principal">
        <button id="toggle-tema" type="button" aria-label="Alternar tema">Tema Escuro</button>
        <section id="catalogo">
            <h2>Catálogo de Matérias</h2>
            <p class="destaque">Veja alguns exemplos de sites que facilitarão seus estudos:</p>

            <table>
                <thead>
                    <tr>
                        <th>Imagem</th>
                        <th>Matéria</th>
                        <th>Nível</th>
                        <th>Carga Horária</th>
                        <th>Link Externo</th>
                    </tr>
                </thead>
                <tbody id="catalogo-body">
                </tbody>
            </table>
        </section>
    </main>
    <?php include 'footer.php'; ?>
<script src="js/tema.js" defer></script>
<script src="js/carrega_dados.js" defer></script>
</body>
</html>
