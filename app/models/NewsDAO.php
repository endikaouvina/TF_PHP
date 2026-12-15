<?php

// Se desactiva la conversión automática de tipos de variables
declare(strict_types=1);

// Se incorporan las clases necesarias
require_once dirname(__DIR__) . '/core/Database.php';
require_once __DIR__ . '/News.php';

// Se define la clase 'NewsDAO'
class NewsDAO {

    // Se define la propiedad '$pdo', que almacenará la conexión a la BBDD
    private ?PDO $pdo;

    // Se define el método constructor de la clase, que establecerá la conexión a la BBDD y la asignará a '$pdo'
    public function __construct() {
        $this->pdo = Database::dbConnect();
    }

    // Se define el método 'newsConstruct()', que construirá un objeto de la entidad 'News' con los datos de una fila de una consulta
    private function newsConstruct(array $row): News {
        return new News(
            $row['id_noticia'],
            $row['titulo'],
            $row['imagen'],
            $row['texto'],
            $row['fecha'],
            $row['id_user'],
            $row['usuario']
        );
    }

    // Se define el método 'list()', que listará todas las noticias
    public function list(): ?array {

        // Si la conexión PDO es correcta, se realiza la consulta
        if ($this->pdo) {

            $result = null;

            try {
                $result = $this->pdo->query(
                    'SELECT news.id_noticia, news.titulo, news.imagen, news.texto, news.fecha, news.id_user, user.nombre AS usuario
                    FROM noticias news
                    INNER JOIN users_data user
                        ON news.id_user = user.id_user'
                );
            } catch (PDOException $e) {
                return null;
            }

            // Si la consulta es correcta, se devuelve un array con las noticias
            if ($result) {
                $news = [];

                // Se convierte cada fila en un objeto de la entidad 'News'
                foreach ($result as $row) {
                    $news[] = $this->newsConstruct($row);
                }

                return $news;
            }

        }

        // Si la conexión PDO es incorrecta o falla la consulta a la BBDD, se retorna null
        return null;

    }

    // Se define el método 'lastNews()', que retornará la noticia más reciente si existe, o null si no existe o ha habido algún error
    public function lastNews(): ?News {

        // Si la conexión PDO es correcta, se realiza la consulta
        if ($this->pdo) {

            $row = null;

            try {
                $sentence = $this->pdo->query(
                    'SELECT news.id_noticia, news.titulo, news.imagen, news.texto, news.fecha, news.id_user, user.nombre AS usuario
                    FROM noticias news
                    INNER JOIN users_data user
                        ON news.id_user = user.id_user
                    ORDER BY news.fecha DESC
                    LIMIT 1'
                );

                $row = $sentence->fetch();
            } catch (PDOException $e) {
                return null;
            }

            if ($row !== null && $row !== false) {
                return $this->NewsConstruct($row);
            }

        }

        return null;

    }

    // Se define el método 'searchById()', que retornará la noticia asociada al id si existe, o null si no existe o ha habido algún error
    public function searchById(int $idNews): ?News {

        // Si la conexión PDO es correcta, se realiza la consulta
        if ($this->pdo) {

            $row = null;

            try {
                $sentence = $this->pdo->prepare(
                    'SELECT news.id_noticia, news.titulo, news.imagen, news.texto, news.fecha, news.id_user, user.nombre AS usuario
                    FROM noticias news
                    INNER JOIN users_data user
                        ON news.id_user = user.id_user
                    WHERE news.id_noticia = :idNews'
                );

                $sentence->execute([
                    ':idNews' => $idNews
                ]);

                $row = $sentence->fetch();
            } catch (PDOException $e) {
                return null;
            }

            if ($row !== null && $row !== false) {
                return $this->NewsConstruct($row);
            }

        }

        return null;

    }

    // Se define el método 'registerNews()', que permite registrar una noticia
    public function registerNews(News $news): ?bool {

        if ($this->pdo) {

            try {

                $sentence = $this->pdo->prepare(
                    'INSERT INTO noticias
                        (titulo, imagen, texto, fecha, id_user)
                    VALUES
                        (:title, :img, :newsText, :newsDateTime, :idUser)'
                );

                $sentence->execute([
                    ':title' => $news->getTitle(),
                    ':img' => $news->getImage(),
                    ':newsText' => $news->getText(),
                    ':newsDateTime' => $news->getDate() . ' ' . $news->getTime(),
                    ':idUser' => $_SESSION['user_id']
                ]);

                return true;

            } catch (PDOException $e) {
                return null;
            }

        }

        return null;

    }

    // Se define el método 'modifyNews()', que permite modificar una noticia de la BBDD a partir de su id
    public function modifyNews(News $news): ?bool {

        if ($this->pdo) {

            try {

                $sentence = $this->pdo->prepare(
                    'UPDATE noticias SET
                        titulo = :title,
                        imagen = :img,
                        texto = :newsText
                    WHERE id_noticia = :idNews'
                );

                $sentence->execute([
                    ':title' => $news->getTitle(),
                    ':img' => $news->getImage(),
                    ':newsText' => $news->getText(),
                    ':idNews' => $news->getIdNews()
                ]);

                return true;

            } catch (PDOException $e) {
                return null;
            }

        }

        return null;

    }

    // Se define el método 'deleteNews()', que permite eliminar una noticia de la BBDD a partir de su id
    public function deleteNews(News $news): ?bool {

        if ($this->pdo) {

            try {

                // Se elimina la noticia de la BBDD
                $sentence = $this->pdo->prepare(
                    'DELETE FROM noticias
                    WHERE id_noticia = :idNews'
                );

                $sentence->execute([
                    ':idNews' => $news->getIdNews()
                ]);

                return true;

            } catch (Exception $e) {
                return null;
            }

        }

        return null;

    }

}
