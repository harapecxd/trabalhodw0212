SET NAMES utf8mb4;
USE `banco_replay`;

-- Senha de todos os usuários de teste: 123456
INSERT INTO usuario (nome, `user`, email, senha, foto) VALUES
('Maria Souza', 'maria', 'maria@teste.com', '$2y$12$jKdQe6mKYrj/L/oRYlhKgOtJPx.eyPrgwGOLsomoRJ3VlJEi7s3ze', ''),
('João Silva', 'joao', 'joao@teste.com', '$2y$12$jKdQe6mKYrj/L/oRYlhKgOtJPx.eyPrgwGOLsomoRJ3VlJEi7s3ze', '');

INSERT INTO filme (titulo, diretor, ano, dia_assistido, generos, estrelas, review, favorito, idusuario) VALUES
('Pulp Fiction', 'Quentin Tarantino', 1994, '2026-10-12', 'Suspense, Drama', 5, 'Os diálogos são incríveis e a história é contada fora de ordem.', 1, 1),
('Divertida Mente', 'Pete Docter', 2015, '2026-09-03', 'Animação, Comédia', 4, 'Emocionante e muito criativo.', 0, 1),
('Interestelar', 'Christopher Nolan', 2014, '2026-11-01', 'Ficção científica, Drama', 5, 'A trilha sonora é perfeita.', 1, 2);

INSERT INTO serie (titulo, criador, ano, dia_assistido, estrelas, review, favorito, idusuario) VALUES
('Breaking Bad', 'Vince Gilligan', 2008, '2026-08-20', 5, 'Uma das melhores séries que já assisti.', 1, 1),
('Stranger Things', 'Irmãos Duffer', 2016, '2026-07-15', 4, 'Muito boa, cheia de nostalgia.', 0, 2);

INSERT INTO musica (titulo, artista, ano, dia_ouvido, estrelas, review, favorito, idusuario) VALUES
('Bohemian Rhapsody', 'Queen', 1975, '2026-11-10', 5, 'Uma música que muda várias vezes e nunca enjoa.', 1, 1),
('Evidências', 'Chitãozinho e Xororó', 1990, '2026-10-30', 4, 'Clássico para cantar junto.', 0, 2);
