
USE sigaa;

INSERT IGNORE INTO papeis (nome) VALUES ('ADMIN'),('COORDENADOR'),('PROFESSOR'),('ALUNO'),('RESPONSAVEL');

-- Usuarios
INSERT IGNORE INTO usuarios (id,nome,email,senha_hash) VALUES
(1,'Admin Geral','admin@sigaa.local', NULL),
(2,'Coordenação','coordenacao@sigaa.local', NULL),
(3,'Prof. Marcos Oliveira','marcos@sigaa.local', NULL),
(4,'Prof. Ana Paula','ana@sigaa.local', NULL),
(5,'Prof. Carlos Roberto','carlos@sigaa.local', NULL),
(6,'Prof. Juliana Santos','juliana@sigaa.local', NULL),
(100,'Aluno Exemplo','aluno@sigaa.local', NULL),
(200,'Responsável Exemplo','responsavel@sigaa.local', NULL);

-- Papéis
INSERT IGNORE INTO usuarios_papeis (usuario_id, papel_id)
SELECT 1, id FROM papeis WHERE nome='ADMIN';
INSERT IGNORE INTO usuarios_papeis (usuario_id, papel_id)
SELECT 2, id FROM papeis WHERE nome='COORDENADOR';
INSERT IGNORE INTO usuarios_papeis (usuario_id, papel_id)
SELECT 3, id FROM papeis WHERE nome='PROFESSOR';
INSERT IGNORE INTO usuarios_papeis (usuario_id, papel_id)
SELECT 4, id FROM papeis WHERE nome='PROFESSOR';
INSERT IGNORE INTO usuarios_papeis (usuario_id, papel_id)
SELECT 5, id FROM papeis WHERE nome='PROFESSOR';
INSERT IGNORE INTO usuarios_papeis (usuario_id, papel_id)
SELECT 6, id FROM papeis WHERE nome='PROFESSOR';
INSERT IGNORE INTO usuarios_papeis (usuario_id, papel_id)
SELECT 100, id FROM papeis WHERE nome='ALUNO';
INSERT IGNORE INTO usuarios_papeis (usuario_id, papel_id)
SELECT 200, id FROM papeis WHERE nome='RESPONSAVEL';

-- Entidades
INSERT IGNORE INTO alunos (usuario_id, ra) VALUES (100,'RA0001');
INSERT IGNORE INTO responsaveis (usuario_id, telefone, endereco) VALUES (200,'(41) 99999-9999','Rua Exemplo, 123');
INSERT IGNORE INTO responsaveis_alunos (responsavel_id, aluno_id)
SELECT r.id, a.id FROM responsaveis r, alunos a WHERE r.usuario_id=200 AND a.usuario_id=100;

INSERT IGNORE INTO professores (usuario_id) VALUES (3),(4),(5),(6);

INSERT IGNORE INTO disciplinas (id, nome, codigo) VALUES
(1,'Algoritmos e Lógica de Programação','ALG001'),
(2,'Engenharia de Software I','ES001'),
(3,'Banco de Dados I','BD001'),
(4,'Programação Web I','PW001');

INSERT IGNORE INTO turmas (id, disciplina_id, codigo, periodo) VALUES
(10,1,'A','2025/2'),
(11,2,'A','2025/2'),
(12,3,'A','2025/2'),
(13,4,'A','2025/2');

INSERT IGNORE INTO turmas_professores (turma_id, professor_id, papel_na_turma)
SELECT 10, p.id, 'PRINCIPAL' FROM professores p JOIN usuarios u ON u.id=p.usuario_id AND u.email='marcos@sigaa.local';
INSERT IGNORE INTO turmas_professores (turma_id, professor_id, papel_na_turma)
SELECT 11, p.id, 'PRINCIPAL' FROM professores p JOIN usuarios u ON u.id=p.usuario_id AND u.email='ana@sigaa.local';
INSERT IGNORE INTO turmas_professores (turma_id, professor_id, papel_na_turma)
SELECT 12, p.id, 'PRINCIPAL' FROM professores p JOIN usuarios u ON u.id=p.usuario_id AND u.email='carlos@sigaa.local';
INSERT IGNORE INTO turmas_professores (turma_id, professor_id, papel_na_turma)
SELECT 13, p.id, 'PRINCIPAL' FROM professores p JOIN usuarios u ON u.id=p.usuario_id AND u.email='juliana@sigaa.local';

INSERT IGNORE INTO matriculas (aluno_id, turma_id)
SELECT a.id, 10 FROM alunos a WHERE a.usuario_id=100;
INSERT IGNORE INTO matriculas (aluno_id, turma_id)
SELECT a.id, 11 FROM alunos a WHERE a.usuario_id=100;
INSERT IGNORE INTO matriculas (aluno_id, turma_id)
SELECT a.id, 12 FROM alunos a WHERE a.usuario_id=100;
INSERT IGNORE INTO matriculas (aluno_id, turma_id)
SELECT a.id, 13 FROM alunos a WHERE a.usuario_id=100;

INSERT IGNORE INTO materiais_estudo (turma_id, titulo, arquivo_url, publicado_em) VALUES
(10,'Apostila Introdução','/materiais/Apostila_Introducao.pdf','2025-11-02'),
(10,'Exercícios Lista 1','/materiais/Exercicios_Lista_1.pdf','2025-11-05'),
(10,'Slides Aulas','/materiais/Slides_Aulas.pptx','2025-11-07');

INSERT IGNORE INTO atividades (turma_id, titulo, descricao, entrega_em, pontuacao_max) VALUES
(10,'Lista 1 - Algoritmos Básicos','Resolver os exercícios 1 a 10.','2025-11-10 23:59:00',10.00),
(10,'Relatório de Pesquisa','Pesquisar sobre lógica booleana.','2025-11-14 23:59:00',10.00),
(11,'Mini-prova Prática','Aplicada em aula presencial.','2025-11-18 14:00:00',10.00);

INSERT IGNORE INTO comunicados (escopo, turma_id, titulo, conteudo, publicado_em) VALUES
('INSTITUICAO', NULL, 'Recesso Escolar', 'Sem aulas nos dias 14 e 15.', '2025-11-05'),
('INSTITUICAO', NULL, 'Manutenção no Portal', 'Domingo, 01h a 06h.', '2025-11-01'),
('TURMA', 10, 'Entrega de Atividades', 'Prazo final sexta 23:59.', '2025-11-03');
