<?php
// 1. REQUER a conexão.
// Se o arquivo não for encontrado, a execução para imediatamente (erro fatal).
require_once 'config/conexao.php';

// 2. INCLUI o cabeçalho.
// Se não encontrar, exibe aviso mas continua a execução.
include 'templates/cabecalho.php';
?>

<h2>Últimas Notícias</h2>
<p>Veja o que há de novo em nossa plataforma e no mundo da tecnologia.</p>

<div class="noticias-container">
    <?php
    // 3. Consulta SQL para buscar as notícias mais recentes
    $sql = "SELECT titulo, conteudo, data_publicacao 
            FROM noticias 
            ORDER BY data_publicacao DESC 
            LIMIT 6";

    $resultado = $conexao->query($sql);

    if ($resultado && $resultado->num_rows > 0) {

        // 4. Loop para criar cada card
        while ($noticia = $resultado->fetch_assoc()) {

            // 5. Formatação da data para o padrão BR
            $data = new DateTime($noticia['data_publicacao']);
            $data_formatada = $data->format('d/m/Y H:i');

            // 6. Limita o tamanho do conteúdo para o card
            $conteudo_curto = mb_substr($noticia['conteudo'], 0, 150);
            if (mb_strlen($noticia['conteudo']) > 150) {
                $conteudo_curto .= "...";
            }

            // 7. Exibe o HTML do Card
            echo '<article class="card">';
            echo '  <div class="card-conteudo">';
            echo '      <h3>' . htmlspecialchars($noticia['titulo']) . '</h3>';
            echo '      <p>' . htmlspecialchars($conteudo_curto) . '</p>';
            echo '  </div>';
            echo '  <div class="card-meta">';
            echo '      Publicado em: ' . $data_formatada;
            echo '  </div>';
            echo '</article>';
        }

    } else {
        echo "<p>Nenhuma notícia encontrada no banco de dados.</p>";
    }

    // 8. Fecha a conexão
    $conexao->close();
    ?>
</div>

<?php
// 9. INCLUI o rodapé
include 'templates/rodape.php';
?>
