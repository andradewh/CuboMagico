CREATE DATABASE cubomagico;

USE cubomagico;

CREATE TABLE `sexo` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `nome` varchar(10),
    PRIMARY KEY (`id`),
    UNIQUE KEY `nome` (`nome`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

insert into sexo (nome) values('Masculino'); 
insert into sexo (nome) values('Feminino');

CREATE TABLE `escolas` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `nome` varchar(255) NOT NULL,
    `cidade` varchar(255) NOT NULL,
    PRIMARY KEY (`id`)
 ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

insert into escolas (nome, cidade) values ('Anjos Custodios, C-Ei Ef M','MARIALVA/PR');
insert into escolas (nome, cidade) values ('Arco-Iris, C E I','MARIALVA/PR');
insert into escolas (nome, cidade) values ('Aurea Mathias Franco, C M E I','MARIALVA/PR');
insert into escolas (nome, cidade) values ('Benedito R de Souza, E E C -Ef','MARIALVA/PR');
insert into escolas (nome, cidade) values ('Cantinho Feliz, C E I','MARIALVA/PR');
insert into escolas (nome, cidade) values ('Conjunto Joao de Barro, C E-Ef M','MARIALVA/PR');
insert into escolas (nome, cidade) values ('Criativo, E-Ei Ef','MARIALVA/PR');
insert into escolas (nome, cidade) values ('Dolores C Villa Verde, C M E I','MARIALVA/PR');
insert into escolas (nome, cidade) values ('Eurico J D de Barros, E M Dr-Ei Ef','MARIALVA/PR');
insert into escolas (nome, cidade) values ('Felipe S Bittencourt, C E Dr-Ef M','MARIALVA/PR');
insert into escolas (nome, cidade) values ('Guiti Sato, E M-Ei Ef','MARIALVA/PR');
insert into escolas (nome, cidade) values ('Gumercindo Lopes, E M C Prof-Ei Ef','MARIALVA/PR');
insert into escolas (nome, cidade) values ('Izabel Maria Artero Parra, C M E I','MARIALVA/PR');
insert into escolas (nome, cidade) values ('Jose Garbugio, E M-Ei Ef','MARIALVA/PR');
insert into escolas (nome, cidade) values ('Juracy R S Rocha, C E-Ef M Profis','MARIALVA/PR');
insert into escolas (nome, cidade) values ('Leonardo H Alves de Souza, C M E I','MARIALVA/PR');
insert into escolas (nome, cidade) values ('Lucas M de Paula, E M-Ei Ef','MARIALVA/PR');
insert into escolas (nome, cidade) values ('Marcia R Zucoli Colombari, C M E I Profa','MARIALVA/PR');
insert into escolas (nome, cidade) values ('Maria dos S Severino, E M-Ei Ef','MARIALVA/PR');
insert into escolas (nome, cidade) values ('Milton T Paes, E M Dr-Ei Ef','MARIALVA/PR');
insert into escolas (nome, cidade) values ('New Life, E-Ei Ef','MARIALVA/PR');
insert into escolas (nome, cidade) values ('Nilo Pecanha, E M-Ei Ef','MARIALVA/PR');
insert into escolas (nome, cidade) values ('Pedro V Parigot Souza, C E C-M-Ef M P','MARIALVA/PR');
insert into escolas (nome, cidade) values ('Pedro V P de Souza, E-Ei Ef Mod Ed Esp','MARIALVA/PR');
insert into escolas (nome, cidade) values ('Romario Martins, C E-Ef M	Estadual','MARIALVA/PR');
insert into escolas (nome, cidade) values ('Sao Miguel do Cambui, E M-Ei Ef','MARIALVA/PR');

INSERT IGNORE INTO escolas (nome, cidade) VALUES 
('COL.E. MARIA GORETTI', 'MARINGÁ/PR'),
('COL.SALDANHA ROCHA', 'MARIALVA/PR'),
('COL. SANTOS SEVERINO', 'MARIALVA/PR'),
('COL. OBJETIVO', 'MARINGÁ/PR'),
('COL. SANTA ANA', 'SARANDI/PR'),
('CCIM', 'MARINGÁ/PR'),
('COL. MAGNUS DOMINI', 'MARINGÁ/PR'),
('COL. MARISTA', 'MARINGÁ/PR'),
('COL PASSIONISTA', 'JANDAIA DO SUL/PR'),
('COL. PARIGOT', 'MARIALVA/PR'),
('COL. GASTÃO VIDIGAL', 'MARINGÁ/PR'),
('COL. POL MILITAR', 'MARINGÁ/PR'),
('COL. DUQUE DE CAIXAS', 'MARINGÁ/PR'),
('COL. SANTA CRUZ', 'MARINGÁ/PR');

CREATE TABLE `alunos` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `nome` varchar(255) NOT NULL,
    `idade` int(11) NOT NULL,
    `sexo` int(11) NOT NULL,
    `escola` int(11) NOT NULL,
    PRIMARY KEY (`id`),
    FOREIGN KEY(`SEXO`) REFERENCES `sexo`(`id`),
    FOREIGN KEY(`escola`) REFERENCES `escolas`(`id`)
 ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `modalidades` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `nome` varchar(100),
    `ativa` TINYINT(1) NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `nome` (`nome`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

insert into modalidades (nome) values ('Cubo 2x2');
insert into modalidades (nome) values ('Cubo 3x3');
insert into modalidades (nome) values ('Cubo 3x3 OH');
insert into modalidades (nome) values ('Cubo 4x4');
insert into modalidades (nome) values ('Cubo 5x5');
insert into modalidades (nome) values ('Cubo Pyraminx');
insert into modalidades (nome) values ('Cubo Megaminx');
insert into modalidades (nome) values ('Cubo Skewb');

CREATE TABLE `alunomodalidade` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `aluno` int(11) NOT NULL,
    `modalidade` int(11) NOT NULL,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`aluno`) REFERENCES `alunos` (`id`),
    FOREIGN KEY (`modalidade`) REFERENCES `modalidades` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `alunomodalidadesolver` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `aluno` int(11) NOT NULL,
    `modalidade` int(11) NOT NULL,
    `solver1` varchar(255) NOT NULL,
    `solver2` varchar(255) NOT NULL,
    `solver3` varchar(255) NOT NULL,
    `solver4` varchar(255) NOT NULL,
    `solver5` varchar(255) NOT NULL,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`aluno`) REFERENCES `alunos` (`id`),
    FOREIGN KEY (`modalidade`) REFERENCES `modalidades` (`id`),
    CONSTRAINT `uk_aluno_modalidade` UNIQUE (`aluno`, `modalidade`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `usuarios` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `nome` varchar(255) NOT NULL,
    `email` varchar(255) NOT NULL,
    `senha` varchar(255) NOT NULL,
    `superuser` TINYINT DEFAULT 0 NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `email` (`email`)
 ) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4;


 DELIMITER //

CREATE FUNCTION converterSegundosParaTempo(segundos DECIMAL(10,2))
RETURNS VARCHAR(20)
BEGIN
    DECLARE minutos INT;
    DECLARE segundosInt INT;
    DECLARE centesimos INT;
    DECLARE tempo VARCHAR(20);

    SET minutos = FLOOR(segundos / 60);
    SET segundosInt = FLOOR(segundos - minutos * 60);
    SET centesimos = FLOOR((segundos - minutos * 60 - segundosInt) * 100);
    SET tempo = CONCAT(
        LPAD(minutos, 2, '0'), ':',
        LPAD(segundosInt, 2, '0'), '.',
        LPAD(centesimos, 2, '0')
    );

    RETURN tempo;
END;
//
DELIMITER ;

delimiter //
CREATE FUNCTION `CONVERTERTEMPOPARASEGUNDOS`(tempo VARCHAR(20)) RETURNS decimal(10,2)
BEGIN
    DECLARE minutos INT;
    DECLARE segundos INT;
    DECLARE centesimos DECIMAL(10,2);
    DECLARE totalSegundos DECIMAL(10,2);
    
    -- TRATAMENTO CRÍTICO PARA TEMPO VAZIO OU INVÁLIDO (Ex: '0', 'DNF')
    IF tempo = '' OR tempo = '0' OR UPPER(tempo) = 'DNF' THEN
        -- Retorna 0 neste ponto, mas o SQL principal deve usar NULLIF(..., 0) para tratá-lo.
        -- Poderíamos retornar NULL aqui, mas manteremos o 0 e faremos o tratamento no SQL principal para consistência.
        RETURN 0.00; 
    END IF;
    
    -- Checa se o formato é MM:SS.ms ou apenas SS.ms
    IF INSTR(tempo, ':') > 0 THEN
        -- Formato MM:SS.ms
        SET minutos = SUBSTRING_INDEX(tempo, ':', 1);
        SET tempo = SUBSTRING_INDEX(tempo, ':', -1);
        SET segundos = SUBSTRING_INDEX(tempo, '.', 1);
        SET centesimos = SUBSTRING_INDEX(tempo, '.', -1);
    ELSE
        -- Formato SS.ms (minutos = 0)
        SET minutos = 0;
        SET segundos = SUBSTRING_INDEX(tempo, '.', 1);
        SET centesimos = SUBSTRING_INDEX(tempo, '.', -1);
    END IF;

    SET totalSegundos = minutos * 60 + segundos + centesimos / 100;
    
    RETURN totalSegundos;
END;
//
DELIMITER ;


/*view criada para análises exploratórias pós competição*/
CREATE view unpivot_solvers AS (
SELECT  aluno
       ,modalidade
       ,solver
       ,tempo
       ,situacao_solver
FROM
(
	SELECT  aluno
	       ,modalidade
	       ,1 AS solver
	       ,solver1 AS tempo
	       ,if(solver1 = '',0,1) situacao_solver
	FROM alunomodalidadesolver
	UNION ALL
	SELECT  aluno
	       ,modalidade
	       ,2 AS solver
	       ,solver2 AS tempo
	       ,if(solver2 = '',0,1) situacao_solver
	FROM alunomodalidadesolver
	UNION ALL
	SELECT  aluno
	       ,modalidade
	       ,3 AS solver
	       ,solver3 AS tempo
	       ,if(solver3 = '',0,1) situacao_solver
	FROM alunomodalidadesolver
	UNION ALL
	SELECT  aluno
	       ,modalidade
	       ,4 AS solver
	       ,solver4 AS tempo
	       ,if(solver4 = '',0,1) situacao_solver
	FROM alunomodalidadesolver
	UNION ALL
	SELECT  aluno
	       ,modalidade
	       ,5 AS solver
	       ,solver5 AS tempo
	       ,if(solver5 = '',0,1) situacao_solver
	FROM alunomodalidadesolver
) resolucoes
ORDER BY 2, 1, 3)

CREATE TABLE eventos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    data DATE NOT NULL,
    local VARCHAR(255) NOT NULL,
    organizador VARCHAR(150) NOT NULL,
    status TINYINT(1) NOT NULL DEFAULT 0,

    CONSTRAINT chk_eventos_status
        CHECK (status IN (0, 1))
);

alter table alunos add column id_evento bigint;


ALTER TABLE usuarios
ADD COLUMN id_evento INT NULL,
ADD CONSTRAINT fk_usuarios_eventos
    FOREIGN KEY (id_evento)
    REFERENCES eventos(id);

-- Adiciona a coluna de banner na tabela eventos (se ainda não existir)
ALTER TABLE eventos ADD COLUMN IF NOT EXISTS banner VARCHAR(255) NULL;

-- Adiciona a coluna de auditoria de usuário na tabela de tempos (se ainda não existir)
ALTER TABLE alunomodalidadesolver ADD COLUMN IF NOT EXISTS usuario_id INT(11) NULL;
